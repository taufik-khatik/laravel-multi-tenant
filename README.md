# Laravel – Single DB Multi-Tenancy

Complete production-grade setup with Middleware, Global Scope, Eloquent Traits, and API examples.

> Developed by [Taufik Khatik](https://taufikkhatik.netlify.app)  
> 🔗 [View on GitHub](https://github.com/taufik-khatik/laravel-multi-tenant)

---

## Table of Contents

1. [Concept: What is Single DB Multi-Tenancy?](#concept-what-is-single-db-multi-tenancy)
2. [Step 1 – Create Laravel Project](#step-1--create-laravel-project)
3. [Step 2 – Database Migrations](#step-2--database-migrations)
4. [Step 3 – Tenant Model](#step-3--tenant-model)
5. [Step 4 – TenantScope (Global Scope)](#step-4--tenantscope--the-heart-of-isolation)
6. [Step 5 – BelongsToTenant Trait](#step-5--belongstotenant-trait)
7. [Step 6 – TenantMiddleware](#step-6--tenantmiddleware)
8. [Step 7 – Register Middleware](#step-7--register-middleware-in-bootstrapappphp)
9. [Step 8 – User & Order Models](#step-8--update-models-to-use-the-trait)
10. [Step 9 – API Controllers](#step-9--api-controllers)
11. [Step 10 – Routes](#step-10--routes)
12. [Step 11 – Seeder](#step-11--database-seeder)
13. [Step 12 – Testing](#step-12--testing-with-curl)
14. [How It All Works Together](#-how-it-all-works-together)

---

## 🧠 Concept: What is Single DB Multi-Tenancy?

In **Single DB Multi-Tenancy**, ALL tenants (companies/organizations) share the same database. Data is isolated at the **row level** using a `tenant_id` column on every table.

| Pattern | Isolation | Cost | Complexity |
|---|---|---|---|
| Separate Database per tenant | Maximum | High | High |
| Separate Schema per tenant | High | Medium | Medium |
| **Single DB (this guide)** | Row-level | Low | Low-Medium |

**Request Flow:**

```
Request (subdomain) → TenantMiddleware → Resolve Tenant → Set app('tenant') → TenantScope auto-injects WHERE → Isolated Query Result
```

---

## Step 1 – Create Laravel Project

```bash
# Install Laravel via Composer
composer create-project laravel/laravel laravel-multi-tenant
cd laravel-multi-tenant

# Set up .env (copy the example)
cp .env.example .env
php artisan key:generate
```

**📄 .env — configure your database**

```env
APP_NAME="Multi-Tenant App"
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_multi_tenant
DB_USERNAME=root
DB_PASSWORD=your_password
```

---

## Step 2 – Database Migrations

Create three migrations: `tenants`, then update `users` to add `tenant_id`, then create `orders`.

```bash
php artisan make:migration create_tenants_table
php artisan make:migration add_tenant_id_to_users_table
php artisan make:migration create_orders_table
```

**📄 database/migrations/xxxx_create_tenants_table.php**

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');            // e.g. "Acme Corp"
            $table->string('domain')->unique(); // e.g. "acme" (subdomain)
            $table->string('plan')->default('basic');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
```

**📄 database/migrations/xxxx_add_tenant_id_to_users_table.php**

```php
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add tenant_id after 'id', make nullable so existing rows survive
            $table->foreignId('tenant_id')
                   ->after('id')
                   ->nullable()
                   ->constrained()
                   ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tenant_id');
        });
    }
};
```

**📄 database/migrations/xxxx_create_orders_table.php**

```php
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('product_name');
            $table->decimal('total', 10, 2);
            $table->string('status')->default('pending');
            $table->timestamps();

            // Index on tenant_id for fast filtered queries
            $table->index('tenant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
```

```bash
php artisan migrate
```

---

## Step 3 – Tenant Model

```bash
php artisan make:model Tenant
php artisan make:model Order
```

**📄 app/Models/Tenant.php**

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'domain',
        'plan',
        'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /**
     * Resolve tenant from subdomain.
     * Called by TenantMiddleware.
     */
    public static function findByDomain(string $domain): ?self
    {
        return static::where('domain', $domain)
                      ->where('is_active', true)
                      ->first();
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
```

---

## Step 4 – TenantScope – The Heart of Isolation

This Global Scope automatically appends `WHERE tenant_id = ?` to every Eloquent query on models that use it. Tenants can NEVER see each other's data.

```bash
php artisan make:scope TenantScope
```

**📄 app/Scopes/TenantScope.php**

```php
namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class TenantScope implements Scope
{
    /**
     * Called automatically on every Eloquent query for this model.
     * Adds: WHERE tenant_id = {current tenant id}
     */
    public function apply(Builder $builder, Model $model): void
    {
        // Resolve current tenant from service container
        $tenant = app('tenant');

        // Only apply if a tenant is resolved (won't break Artisan commands)
        if ($tenant) {
            $builder->where(
                $model->getTable() . '.tenant_id',
                $tenant->id
            );
        }
    }
}
```

> 💡 **Why check for null?** Artisan commands (`php artisan migrate`, `queue:work`, etc.) run without an HTTP request, so there's no tenant in the container. The null check prevents those commands from breaking.

---

## Step 5 – BelongsToTenant Trait

Instead of adding the same boilerplate to every model, we create a reusable Trait. Any model that uses this Trait gets the scope AND auto-fills `tenant_id` on create.

```bash
# Create the Traits folder
mkdir app/Traits
```

**📄 app/Traits/BelongsToTenant.php**

```php
namespace App\Traits;

use App\Scopes\TenantScope;

trait BelongsToTenant
{
    /**
     * Boot the trait – register scope and auto-fill tenant_id.
     * This runs automatically when any model using this trait boots.
     */
    protected static function bootBelongsToTenant(): void
    {
        // 1) Register the global scope (auto WHERE tenant_id = ?)
        static::addGlobalScope(new TenantScope());

        // 2) Auto-fill tenant_id before any record is created
        static::creating(function ($model) {
            $tenant = app('tenant');

            if ($tenant && empty($model->tenant_id)) {
                $model->tenant_id = $tenant->id;
            }
        });
    }

    /**
     * Bypass tenant scope when you need a global query.
     * Usage: User::withoutTenantScope()->all()
     */
    public static function withoutTenantScope(): \Illuminate\Database\Eloquent\Builder
    {
        return static::withoutGlobalScope(TenantScope::class);
    }
}
```

---

## Step 6 – TenantMiddleware

This middleware runs on every request. It extracts the subdomain, looks up the tenant, and binds it into the service container so the rest of the app can use `app('tenant')`.

```bash
php artisan make:middleware TenantMiddleware
```

**📄 app/Http/Middleware/TenantMiddleware.php**

```php
namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // --- Strategy 1: Subdomain resolution ---
        // URL: acme.app.com → subdomain = "acme"
        $host  = $request->getHost();
        $parts = explode('.', $host);

        if (app('env') == 'local') {
            // Local development with .localhost domains (e.g. acme.localhost)
            $subdomain = count($parts) >= 2 ? $parts[0] : null;
        } else {
            // Production with real domains: subdomain.domain.tld (e.g. acme.myapp.com)
            $subdomain = count($parts) >= 3 ? $parts[0] : null;
        }

        // --- Strategy 2: Header-based (for APIs) ---
        // Uncomment this if using X-Tenant-Domain header instead:
        // $subdomain = $request->header('X-Tenant-Domain');

        if (!$subdomain) {
            return response()->json([
                'error' => 'Tenant not specified'
            ], Response::HTTP_BAD_REQUEST);
        }

        // Look up tenant in database
        $tenant = Tenant::findByDomain($subdomain);

        if (!$tenant) {
            return response()->json([
                'error' => 'Tenant not found or inactive'
            ], Response::HTTP_NOT_FOUND);
        }

        // Bind the resolved tenant into the service container.
        // Now any code can call app('tenant') to get it.
        app()->instance('tenant', $tenant);

        // Share with all views (useful if you have Blade views)
        view()->share('currentTenant', $tenant);

        return $next($request);
    }
}
```

---

## Step 7 – Register Middleware in bootstrap/app.php

**📄 bootstrap/app.php — Laravel 11+ style**

```php
use App\Http\Middleware\TenantMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web:      __DIR__.'/../routes/web.php',
        api:      __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health:   '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register as a named alias to apply selectively on routes
        $middleware->alias(['tenant' => TenantMiddleware::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
```

---

## Step 8 – Update Models to Use the Trait

**📄 app/Models/User.php**

```php
namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    // ✅ Adding this one line gives the model full tenancy isolation
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'password',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
```

**📄 app/Models/Order.php**

```php
namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use BelongsToTenant; // ✅ Isolated!

    protected $fillable = [
        'tenant_id',
        'user_id',
        'product_name',
        'total',
        'status',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

---

## Step 9 – API Controllers

```bash
php artisan make:controller Api/UserController --api
php artisan make:controller Api/OrderController --api
```

**📄 app/Http/Controllers/Api/UserController.php**

```php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * GET /api/users
     * Returns ONLY users belonging to the current tenant.
     * The TenantScope handles the WHERE clause automatically.
     */
    public function index(): JsonResponse
    {
        // This query auto-becomes:
        // SELECT * FROM users WHERE tenant_id = {current_tenant_id}
        $users = User::with('orders')->get();

        return response()->json([
            'tenant' => app('tenant')->name,
            'users'  => $users,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        // tenant_id is auto-filled by BelongsToTenant trait's creating() hook
        $user = User::create($data);

        return response()->json($user, 201);
    }

    public function show(int $id): JsonResponse
    {
        // findOrFail also applies TenantScope — can't fetch another tenant's user!
        $user = User::findOrFail($id);

        return response()->json($user);
    }
}
```

**📄 app/Http/Controllers/Api/OrderController.php**

```php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(): JsonResponse
    {
        $orders = Order::with('user')->latest()->get();

        return response()->json($orders);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id'      => 'required|exists:users,id',
            'product_name' => 'required|string',
            'total'        => 'required|numeric|min:0',
        ]);

        $order = Order::create($data); // tenant_id auto-set

        return response()->json($order, 201);
    }
}
```

---

## Step 10 – Routes

**📄 routes/api.php**

```php
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\UserController;
use App\Http\Middleware\TenantMiddleware;
use Illuminate\Support\Facades\Route;

// Health check (no tenant required)
Route::get('/health', fn() => ['status' => 'ok']);

// Admin - NO tenant required
Route::get('/admin/all-users', function () {
    $users = \App\Models\User::withoutTenantScope()->get();
    return response()->json($users);
});

// Tenant-protected routes
Route::middleware(TenantMiddleware::class)->group(function () {
    Route::apiResource('users', UserController::class);
    Route::apiResource('orders', OrderController::class);
});
```

---

## Step 11 – Database Seeder

**📄 database/seeders/DatabaseSeeder.php**

```php
namespace Database\Seeders;

use App\Models\Order;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create two tenants
        $acme = Tenant::create([
            'name'   => 'Acme Corp',
            'domain' => 'acme',
            'plan'   => 'pro',
        ]);

        $beta = Tenant::create([
            'name'   => 'Beta Inc',
            'domain' => 'beta',
            'plan'   => 'basic',
        ]);

        // Bind tenant manually (simulating a request context)
        app()->instance('tenant', $acme);

        // Create users for Acme — tenant_id set explicitly
        $acmeUser = User::create([
            'tenant_id' => $acme->id,
            'name'      => 'Alice (Acme)',
            'email'     => 'alice@acme.com',
            'password'  => Hash::make('password'),
        ]);

        Order::create([
            'tenant_id'    => $acme->id,
            'user_id'      => $acmeUser->id,
            'product_name' => 'Widget Pro',
            'total'        => 99.99,
        ]);

        // Switch tenant context
        app()->instance('tenant', $beta);

        $betaUser = User::create([
            'tenant_id' => $beta->id,
            'name'      => 'Bob (Beta)',
            'email'     => 'bob@beta.com',
            'password'  => Hash::make('password'),
        ]);

        Order::create([
            'tenant_id'    => $beta->id,
            'user_id'      => $betaUser->id,
            'product_name' => 'Gadget Basic',
            'total'        => 49.99,
        ]);
    }
}
```

```bash
php artisan db:seed
```

---

## Step 12 – Testing with cURL

### Windows: hosts file setup (Admin required)

**Step 1 — Open hosts file**

- Search for `Notepad` → Right click → **"Run as administrator"**
- In Notepad go to **File → Open**
- Paste this path in the address bar:

```
C:\Windows\System32\drivers\etc\hosts
```

- Select **"All Files (\*.\*)"** (otherwise the hosts file won't appear)
- Open the `hosts` file

**Step 2 — Add these lines at the very bottom**

```
# Laravel Multi-Tenant local dev subdomains -- Added by Developer
# acme.localhost → Tenant 1 (Acme Corp)
# beta.localhost → Tenant 2 (Beta Inc)
127.0.0.1  acme.localhost
127.0.0.1  beta.localhost
```

Save it (`Ctrl+S`).

### Start Dev Server

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### Test – Acme Tenant

```bash
# Get Acme's users (only sees Alice, not Bob)
curl http://acme.localhost:8000/api/users

# Create a user for Acme (tenant_id auto-filled)
curl -X POST http://acme.localhost:8000/api/users \
  -H "Content-Type: application/json" \
  -d '{"name":"Carol","email":"carol@acme.com","password":"secret123"}'
```

### Test – Beta Tenant

```bash
# Get Beta's users (only sees Bob, not Alice!) — isolation confirmed
curl http://beta.localhost:8000/api/users
```

> ✅ **Expected result:** `acme.localhost` returns Alice's data, `beta.localhost` returns Bob's data. They can never see each other's records — even though they share the same database.

---

## 🔄 How It All Works Together

| File | Role |
|---|---|
| `TenantMiddleware` | Extracts subdomain → finds Tenant → binds to container |
| `TenantScope` | Auto-appends `WHERE tenant_id = ?` to every query |
| `BelongsToTenant` | Trait: registers scope + auto-fills tenant_id on create |
| `Tenant` model | Represents a company/org; has `findByDomain()` helper |
| `User` / `Order` models | Just use `BelongsToTenant` trait — fully isolated |

> ⚠️ **Security reminder:** Never trust user-supplied `tenant_id` in request body. The middleware + scope handle it. Add admin routes behind strong auth before deploying to production.

---

© 2025 Laravel Multi-Tenant App · Laravel Single DB Multi-Tenancy Guide · Generated for production use.  
Developed by [Taufik Khatik](https://taufikkhatik.netlify.app)
