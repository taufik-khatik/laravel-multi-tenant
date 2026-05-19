<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Multi-Tenant App') }} - Documentation | Full Setup Guide</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  :root {
    --bg: #0f1117; --bg2: #181c25; --bg3: #1e2433;
    --border: #2a3147; --text: #e2e8f0; --muted: #8892a4;
    --blue: #4f8ef7; --teal: #38d9a9; --amber: #fbbf24;
    --purple: #a78bfa; --coral: #fb7185; --green: #4ade80;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { background: var(--bg); color: var(--text); font-family: 'Segoe UI', system-ui, sans-serif; font-size: 15px; line-height: 1.7; }
  .wrap { max-width: 900px; margin: 0 auto; padding: 40px 24px 80px; }
  h1 { font-size: 2rem; font-weight: 700; color: var(--blue); margin-bottom: 8px; }
  h2 { font-size: 1.3rem; font-weight: 700; color: var(--teal); margin: 40px 0 12px; padding-left: 12px; border-left: 3px solid var(--teal); }
  h3 { font-size: 1rem; font-weight: 600; color: var(--amber); margin: 24px 0 8px; }
  p { color: var(--muted); margin-bottom: 12px; }
  .step-badge { display: inline-block; background: var(--blue); color: #fff; font-size: 11px; font-weight: 700; padding: 2px 10px; border-radius: 999px; margin-right: 8px; vertical-align: middle; }
  .file-header { background: var(--bg3); border: 1px solid var(--border); border-bottom: none; border-radius: 8px 8px 0 0; padding: 8px 16px; font-size: 12px; font-weight: 600; color: var(--purple); display: flex; align-items: center; gap: 8px; }
  .file-header span { color: var(--muted); font-weight: 400; }
  pre { background: var(--bg2); color: var(--text); border: 1px solid var(--border); border-radius: 0 0 8px 8px; padding: 20px; overflow-x: auto; font-size: 13px; line-height: 1.6; margin-bottom: 20px; }
  code { font-family: 'Cascadia Code', 'Fira Code', monospace; }
  .kw { color: var(--purple); }
  .cl { color: var(--blue); }
  .str { color: var(--green); }
  .cm { color: #526070; font-style: italic; }
  .fn { color: var(--teal); }
  .num { color: var(--amber); }
  .alert { background: #1a2436; border: 1px solid var(--blue); border-radius: 8px; padding: 14px 18px; margin: 16px 0; font-size: 13px; color: var(--text); }
  .alert.warn { border-color: var(--amber); background: #1f1a0a; }
  .alert.success { border-color: var(--green); background: #0a1f12; }
  .tag { display: inline-block; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 4px; margin-right: 4px; }
  .tag.blue { background: #1a2a4a; color: var(--blue); }
  .tag.teal { background: #0a2a22; color: var(--teal); }
  .tag.amber { background: #2a1f0a; color: var(--amber); }
  .tag.coral { background: #2a0f1a; color: var(--coral); }
  .tag.purple { background: #1f1a3a; color: var(--purple); }
  .flow { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin: 16px 0; }
  .flow .box { background: var(--bg3); border: 1px solid var(--border); border-radius: 6px; padding: 6px 14px; font-size: 13px; }
  .flow .arrow { color: var(--muted); }
  table { width: 100%; border-collapse: collapse; margin: 16px 0 24px; font-size: 13px; }
  th { background: var(--bg3); color: var(--teal); font-weight: 600; padding: 10px 14px; text-align: left; border-bottom: 1px solid var(--border); }
  td { padding: 9px 14px; border-bottom: 1px solid var(--border); color: var(--muted); }
  td:first-child { color: var(--text); font-weight: 500; }
  .toc { background: var(--bg2); border: 1px solid var(--border); border-radius: 10px; padding: 20px 24px; margin: 24px 0; }
  .toc ol { padding-left: 20px; }
  .toc li { margin: 6px 0; }
  .toc a { color: var(--blue); text-decoration: none; }
  .toc a:hover { text-decoration: underline; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">Multi-Tenant App</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item active"><a class="nav-link" href="/docs">Docs</a></li>
                <li class="nav-item"><a class="nav-link" href="/support">Support</a></li>
            </ul>
        </div>
    </div>
</nav>
<header class="container mt-5">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="display-6">Laravel – Single DB Multi-Tenancy</h1>
            <p class="text-muted">Complete production-grade setup with Middleware, Global Scope, Eloquent Traits, and API examples.</p>
        </div>
        <div class="col-md-4 text-right">
            <a href="https://github.com/taufik-khatik/laravel-multi-tenant" target="_blank" class="btn btn-primary">View on GitHub</a>
        </div>
    </div>
</header>
<main class="wrap">
<div class="toc mt-0">
  <strong style="color:var(--teal)">Table of Contents</strong>
  <ol>
    <li><a href="#concept">Concept: What is Single DB Multi-Tenancy?</a></li>
    <li><a href="#step1">Step 1 – Create Laravel Project</a></li>
    <li><a href="#step2">Step 2 – Database Migrations</a></li>
    <li><a href="#step3">Step 3 – Tenant Model</a></li>
    <li><a href="#step4">Step 4 – TenantScope (Global Scope)</a></li>
    <li><a href="#step5">Step 5 – BelongsToTenant Trait</a></li>
    <li><a href="#step6">Step 6 – TenantMiddleware</a></li>
    <li><a href="#step7">Step 7 – Register Middleware</a></li>
    <li><a href="#step8">Step 8 – User & Order Models</a></li>
    <li><a href="#step9">Step 9 – API Controllers</a></li>
    <li><a href="#step10">Step 10 – Routes</a></li>
    <li><a href="#step11">Step 11 – Seeder</a></li>
    <li><a href="#step12">Step 12 – Testing</a></li>
    <li><a href="#howworks">How It All Works Together</a></li>
  </ol>
</div>

<!-- CONCEPT -->
<h2 id="concept">🧠 Concept: What is Single DB Multi-Tenancy?</h2>
<p>In <strong>Single DB Multi-Tenancy</strong>, ALL tenants (companies/organizations) share the same database. Data is isolated at the <strong>row level</strong> using a <code>tenant_id</code> column on every table.</p>

<table>
  <tr><th>Pattern</th><th>Isolation</th><th>Cost</th><th>Complexity</th></tr>
  <tr><td>Separate Database per tenant</td><td>Maximum</td><td>High</td><td>High</td></tr>
  <tr><td>Separate Schema per tenant</td><td>High</td><td>Medium</td><td>Medium</td></tr>
  <tr><td><strong>Single DB (this guide)</strong></td><td>Row-level</td><td>Low</td><td>Low-Medium</td></tr>
</table>

<div class="flow">
  <div class="box">Request (subdomain)</div>
  <div class="arrow">→</div>
  <div class="box">TenantMiddleware</div>
  <div class="arrow">→</div>
  <div class="box">Resolve Tenant</div>
  <div class="arrow">→</div>
  <div class="box">Set app('tenant')</div>
  <div class="arrow">→</div>
  <div class="box">TenantScope auto-injects WHERE</div>
  <div class="arrow">→</div>
  <div class="box">Isolated Query Result</div>
</div>

<!-- STEP 1 -->
<h2 id="step1"><span class="step-badge">1</span> Create Laravel Project</h2>

<div class="file-header">💻 Terminal</div>
<pre><code><span class="cm"># Install Laravel via Composer</span>
composer create-project laravel/laravel laravel-multi-tenant
<span class="kw">cd</span> laravel-multi-tenant

<span class="cm"># Set up .env (copy the example)</span>
cp .env.example .env
php artisan key:generate</code></pre>

<div class="file-header">📄 .env <span>— configure your database</span></div>
<pre><code>APP_NAME=<span class="str">"Multi-Tenant App"</span>
APP_URL=<span class="str">http://localhost</span>

DB_CONNECTION=<span class="str">mysql</span>
DB_HOST=<span class="str">127.0.0.1</span>
DB_PORT=<span class="num">3306</span>
DB_DATABASE=<span class="str">laravel_multi_tenant</span>
DB_USERNAME=<span class="str">root</span>
DB_PASSWORD=<span class="str">your_password</span></code></pre>

<!-- STEP 2 -->
<h2 id="step2"><span class="step-badge">2</span> Database Migrations</h2>
<p>Create three migrations: <code>tenants</code>, then update <code>users</code> to add <code>tenant_id</code>, then create <code>orders</code>.</p>

<div class="file-header">💻 Terminal</div>
<pre><code>php artisan make:migration create_tenants_table
php artisan make:migration add_tenant_id_to_users_table
php artisan make:migration create_orders_table</code></pre>

<div class="file-header">📄 database/migrations/xxxx_create_tenants_table.php</div>
<pre><code><span class="kw">use</span> <span class="cl">Illuminate\Database\Migrations\Migration</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Database\Schema\Blueprint</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Support\Facades\Schema</span>;

<span class="kw">return new class extends</span> <span class="cl">Migration</span>
{
    <span class="kw">public function</span> <span class="fn">up</span>(): <span class="kw">void</span>
    {
        Schema::<span class="fn">create</span>(<span class="str">'tenants'</span>, <span class="kw">function</span> (<span class="cl">Blueprint</span> <span class="num">$table</span>) {
            <span class="num">$table</span>-><span class="fn">id</span>();
            <span class="num">$table</span>-><span class="fn">string</span>(<span class="str">'name'</span>);           <span class="cm">// e.g. "Acme Corp"</span>
            <span class="num">$table</span>-><span class="fn">string</span>(<span class="str">'domain'</span>)-><span class="fn">unique</span>();  <span class="cm">// e.g. "acme" (subdomain)</span>
            <span class="num">$table</span>-><span class="fn">string</span>(<span class="str">'plan'</span>)-><span class="fn">default</span>(<span class="str">'basic'</span>);
            <span class="num">$table</span>-><span class="fn">boolean</span>(<span class="str">'is_active'</span>)-><span class="fn">default</span>(<span class="kw">true</span>);
            <span class="num">$table</span>-><span class="fn">timestamps</span>();
        });
    }

    <span class="kw">public function</span> <span class="fn">down</span>(): <span class="kw">void</span>
    {
        Schema::<span class="fn">dropIfExists</span>(<span class="str">'tenants'</span>);
    }
};</code></pre>

<div class="file-header">📄 database/migrations/xxxx_add_tenant_id_to_users_table.php</div>
<pre><code><span class="kw">return new class extends</span> <span class="cl">Migration</span>
{
    <span class="kw">public function</span> <span class="fn">up</span>(): <span class="kw">void</span>
    {
        Schema::<span class="fn">table</span>(<span class="str">'users'</span>, <span class="kw">function</span> (<span class="cl">Blueprint</span> <span class="num">$table</span>) {
            <span class="cm">// Add tenant_id after 'id', make nullable so existing rows survive</span>
            <span class="num">$table</span>-><span class="fn">foreignId</span>(<span class="str">'tenant_id'</span>)
                   -><span class="fn">after</span>(<span class="str">'id'</span>)
                   -><span class="fn">nullable</span>()
                   -><span class="fn">constrained</span>()
                   -><span class="fn">cascadeOnDelete</span>();
        });
    }

    <span class="kw">public function</span> <span class="fn">down</span>(): <span class="kw">void</span>
    {
        Schema::<span class="fn">table</span>(<span class="str">'users'</span>, <span class="kw">function</span> (<span class="cl">Blueprint</span> <span class="num">$table</span>) {
            <span class="num">$table</span>-><span class="fn">dropConstrainedForeignId</span>(<span class="str">'tenant_id'</span>);
        });
    }
};</code></pre>

<div class="file-header">📄 database/migrations/xxxx_create_orders_table.php</div>
<pre><code><span class="kw">return new class extends</span> <span class="cl">Migration</span>
{
    <span class="kw">public function</span> <span class="fn">up</span>(): <span class="kw">void</span>
    {
        Schema::<span class="fn">create</span>(<span class="str">'orders'</span>, <span class="kw">function</span> (<span class="cl">Blueprint</span> <span class="num">$table</span>) {
            <span class="num">$table</span>-><span class="fn">id</span>();
            <span class="num">$table</span>-><span class="fn">foreignId</span>(<span class="str">'tenant_id'</span>)-><span class="fn">constrained</span>()-><span class="fn">cascadeOnDelete</span>();
            <span class="num">$table</span>-><span class="fn">foreignId</span>(<span class="str">'user_id'</span>)-><span class="fn">constrained</span>()-><span class="fn">cascadeOnDelete</span>();
            <span class="num">$table</span>-><span class="fn">string</span>(<span class="str">'product_name'</span>);
            <span class="num">$table</span>-><span class="fn">decimal</span>(<span class="str">'total'</span>, <span class="num">10</span>, <span class="num">2</span>);
            <span class="num">$table</span>-><span class="fn">string</span>(<span class="str">'status'</span>)-><span class="fn">default</span>(<span class="str">'pending'</span>);
            <span class="num">$table</span>-><span class="fn">timestamps</span>();

            <span class="cm">// Index on tenant_id for fast filtered queries</span>
            <span class="num">$table</span>-><span class="fn">index</span>(<span class="str">'tenant_id'</span>);
        });
    }

    <span class="kw">public function</span> <span class="fn">down</span>(): <span class="kw">void</span>
    {
        Schema::<span class="fn">dropIfExists</span>(<span class="str">'orders'</span>);
    }
};</code></pre>

<div class="file-header">💻 Terminal – Run migrations</div>
<pre><code>php artisan migrate</code></pre>

<!-- STEP 3 -->
<h2 id="step3"><span class="step-badge">3</span> Tenant Model</h2>

<div class="file-header">💻 Terminal</div>
<pre>
    <code>php artisan make:model Tenant</code>
    <code>php artisan make:model Order</code>
</pre>

<div class="file-header">📄 app/Models/Tenant.php</div>
<pre><code><span class="kw">namespace</span> <span class="cl">App\Models</span>;

<span class="kw">use</span> <span class="cl">Illuminate\Database\Eloquent\Model</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Database\Eloquent\Relations\HasMany</span>;

<span class="kw">class</span> <span class="cl">Tenant</span> <span class="kw">extends</span> <span class="cl">Model</span>
{
    <span class="kw">protected</span> <span class="num">$fillable</span> = [
        <span class="str">'name'</span>,
        <span class="str">'domain'</span>,
        <span class="str">'plan'</span>,
        <span class="str">'is_active'</span>,
    ];

    <span class="kw">protected</span> <span class="kw">function</span> <span class="fn">casts</span>(): <span class="kw">array</span>
    {
        <span class="kw">return</span> [<span class="str">'is_active'</span> => <span class="str">'boolean'</span>];
    }

    <span class="cm">/**
     * Resolve tenant from subdomain.
     * Called by TenantMiddleware.
     */</span>
    <span class="kw">public static function</span> <span class="fn">findByDomain</span>(<span class="kw">string</span> <span class="num">$domain</span>): <span class="kw">?</span><span class="kw">self</span>
    {
        <span class="kw">return</span> <span class="kw">static</span>::<span class="fn">where</span>(<span class="str">'domain'</span>, <span class="num">$domain</span>)
                      -><span class="fn">where</span>(<span class="str">'is_active'</span>, <span class="kw">true</span>)
                      -><span class="fn">first</span>();
    }

    <span class="kw">public function</span> <span class="fn">users</span>(): <span class="cl">HasMany</span>
    {
        <span class="kw">return</span> <span class="num">$this</span>-><span class="fn">hasMany</span>(<span class="cl">User</span>::<span class="kw">class</span>);
    }

    <span class="kw">public function</span> <span class="fn">orders</span>(): <span class="cl">HasMany</span>
    {
        <span class="kw">return</span> <span class="num">$this</span>-><span class="fn">hasMany</span>(<span class="cl">Order</span>::<span class="kw">class</span>);
    }
}</code></pre>

<div class="file-header">📄 app/Models/Order.php</div>
<span class="cm"><!-- Jump to Order model, we will use it later --></span><pre><span class="cm"><a href="#step3.order-model">Jump to Order model, we will use it later</a></span></pre>

<!-- STEP 4 -->
<h2 id="step4"><span class="step-badge">4</span> TenantScope – The Heart of Isolation</h2>
<p>This Global Scope automatically appends <code>WHERE tenant_id = ?</code> to every Eloquent query on models that use it. Tenants can NEVER see each other's data.</p>

<div class="file-header">💻 Terminal</div>
<pre><code>php artisan make:scope TenantScope</code></pre>

<div class="file-header">📄 app/Scopes/TenantScope.php</div>
<pre><code><span class="kw">namespace</span> <span class="cl">App\Scopes</span>;

<span class="kw">use</span> <span class="cl">Illuminate\Database\Eloquent\Builder</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Database\Eloquent\Model</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Database\Eloquent\Scope</span>;

<span class="kw">class</span> <span class="cl">TenantScope</span> <span class="kw">implements</span> <span class="cl">Scope</span>
{
    <span class="cm">/**
     * Called automatically on every Eloquent query for this model.
     * Adds: WHERE tenant_id = {current tenant id}
     */</span>
    <span class="kw">public function</span> <span class="fn">apply</span>(<span class="cl">Builder</span> <span class="num">$builder</span>, <span class="cl">Model</span> <span class="num">$model</span>): <span class="kw">void</span>
    {
        <span class="cm">// Resolve current tenant from service container</span>
        <span class="num">$tenant</span> = <span class="fn">app</span>(<span class="str">'tenant'</span>);

        <span class="cm">// Only apply if a tenant is resolved (won't break Artisan commands)</span>
        <span class="kw">if</span> (<span class="num">$tenant</span>) {
            <span class="num">$builder</span>-><span class="fn">where</span>(
                <span class="num">$model</span>-><span class="fn">getTable</span>() . <span class="str">'.tenant_id'</span>,
                <span class="num">$tenant</span>->id
            );
        }
    }
}</code></pre>

<div class="alert">
  <strong>💡 Why check for null?</strong> Artisan commands (php artisan migrate, queue:work, etc.) run without an HTTP request, so there's no tenant in the container. The null check prevents those commands from breaking.
</div>

<!-- STEP 5 -->
<h2 id="step5"><span class="step-badge">5</span> BelongsToTenant Trait</h2>
<p>Instead of adding the same boilerplate to every model, we create a reusable Trait. Any model that uses this Trait gets the scope AND auto-fills <code>tenant_id</code> on create.</p>

<div class="file-header">💻 Terminal – Create the Traits folder</div>
<pre><code>mkdir -p app/Traits</code></pre>

<div class="file-header">📄 app/Traits/BelongsToTenant.php</div>
<pre><code><span class="kw">namespace</span> <span class="cl">App\Traits</span>;

<span class="kw">use</span> <span class="cl">App\Scopes\TenantScope</span>;

<span class="kw">trait</span> <span class="cl">BelongsToTenant</span>
{
    <span class="cm">/**
     * Boot the trait – register scope and auto-fill tenant_id.
     * This runs automatically when any model using this trait boots.
     */</span>
    <span class="kw">protected static function</span> <span class="fn">bootBelongsToTenant</span>(): <span class="kw">void</span>
    {
        <span class="cm">// 1) Register the global scope (auto WHERE tenant_id = ?)</span>
        <span class="kw">static</span>::<span class="fn">addGlobalScope</span>(<span class="kw">new</span> <span class="cl">TenantScope</span>());

        <span class="cm">// 2) Auto-fill tenant_id before any record is created</span>
        <span class="kw">static</span>::<span class="fn">creating</span>(<span class="kw">function</span> (<span class="num">$model</span>) {
            <span class="num">$tenant</span> = <span class="fn">app</span>(<span class="str">'tenant'</span>);

            <span class="kw">if</span> (<span class="num">$tenant</span> && <span class="kw">empty</span>(<span class="num">$model</span>->tenant_id)) {
                <span class="num">$model</span>->tenant_id = <span class="num">$tenant</span>->id;
            }
        });
    }

    <span class="cm">/**
     * Bypass tenant scope when you need a global query.
     * Usage: User::withoutTenantScope()->all()
     */</span>
    <span class="kw">public static function</span> <span class="fn">withoutTenantScope</span>(): <span class="cl">\Illuminate\Database\Eloquent\Builder</span>
    {
        <span class="kw">return</span> <span class="kw">static</span>::<span class="fn">withoutGlobalScope</span>(<span class="cl">TenantScope</span>::<span class="kw">class</span>);
    }
}</code></pre>

<!-- STEP 6 -->
<h2 id="step6"><span class="step-badge">6</span> TenantMiddleware</h2>
<p>This middleware runs on every request. It extracts the subdomain, looks up the tenant, and binds it into the service container so the rest of the app can use <code>app('tenant')</code>.</p>

<div class="file-header">💻 Terminal</div>
<pre><code>php artisan make:middleware TenantMiddleware</code></pre>

<div class="file-header">📄 app/Http/Middleware/TenantMiddleware.php</div>
<pre><code><span class="kw">namespace</span> <span class="cl">App\Http\Middleware</span>;

<span class="kw">use</span> <span class="cl">App\Models\Tenant</span>;
<span class="kw">use</span> <span class="cl">Closure</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Http\Request</span>;
<span class="kw">use</span> <span class="cl">Symfony\Component\HttpFoundation\Response</span>;

<span class="kw">class</span> <span class="cl">TenantMiddleware</span>
{
    <span class="kw">public function</span> <span class="fn">handle</span>(<span class="cl">Request</span> <span class="num">$request</span>, <span class="cl">Closure</span> <span class="num">$next</span>): <span class="cl">Response</span>
    {
        <span class="cm">// --- Strategy 1: Subdomain resolution ---
        // URL: acme.app.com → subdomain = "acme"</span>
        <span class="num">$host</span> = <span class="num">$request</span>-><span class="fn">getHost</span>();
        <span class="num">$parts</span> = <span class="fn">explode</span>(<span class="str">'.'</span>, <span class="num">$host</span>);

        <span class="kw">if</span> (<span class="fn">app</span>(<span class="str">'env'</span>) == <span class="str">'local'</span>) {
            <span class="cm">// Local development with .test domains (e.g. acme.test)</span>
            <span class="num">$subdomain</span> = <span class="kw">count</span>(<span class="num">$parts</span>) >= <span class="num">2</span> ? <span class="num">$parts</span>[<span class="num">0</span>] : <span class="kw">null</span>;
        } <span class="kw">else</span> {
            <span class="cm">// Production with real domains Assume format: subdomain.domain.tld (e.g. acme.myapp.com)</span>
            <span class="num">$subdomain</span> = <span class="kw">count</span>(<span class="num">$parts</span>) >= <span class="num">3</span> ? <span class="num">$parts</span>[<span class="num">0</span>] : <span class="kw">null</span>;
        }

        <span class="cm">// --- Strategy 2: Header-based (for APIs) ---
        // Uncomment this if using X-Tenant-Domain header instead:
        // $subdomain = $request->header('X-Tenant-Domain');</span>

        <span class="kw">if</span> (!<span class="num">$subdomain</span>) {
            <span class="kw">return</span> <span class="fn">response</span>()-><span class="fn">json</span>([
                <span class="str">'error'</span> => <span class="str">'Tenant not specified'</span>
            ], <span class="cl">Response</span>::HTTP_BAD_REQUEST);
        }

        <span class="cm">// Look up tenant in database</span>
        <span class="num">$tenant</span> = <span class="cl">Tenant</span>::<span class="fn">findByDomain</span>(<span class="num">$subdomain</span>);

        <span class="kw">if</span> (!<span class="num">$tenant</span>) {
            <span class="kw">return</span> <span class="fn">response</span>()-><span class="fn">json</span>([
                <span class="str">'error'</span> => <span class="str">'Tenant not found or inactive'</span>
            ], <span class="cl">Response</span>::HTTP_NOT_FOUND);
        }

        <span class="cm">// Bind the resolved tenant into the service container.
        // Now any code can call app('tenant') to get it.</span>
        <span class="fn">app</span>()-><span class="fn">instance</span>(<span class="str">'tenant'</span>, <span class="num">$tenant</span>);

        <span class="cm">// Share with all views (useful if you have Blade views)</span>
        <span class="fn">view</span>()-><span class="fn">share</span>(<span class="str">'currentTenant'</span>, <span class="num">$tenant</span>);

        <span class="kw">return</span> <span class="num">$next</span>(<span class="num">$request</span>);
    }
}</code></pre>

<!-- STEP 7 -->
<h2 id="step7"><span class="step-badge">7</span> Register Middleware in bootstrap/app.php</h2>

<div class="file-header">📄 bootstrap/app.php <span>— Laravel 11+ style</span></div>
<pre><code><span class="kw">use</span> <span class="cl">App\Http\Middleware\TenantMiddleware</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Foundation\Application</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Foundation\Configuration\Exceptions</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Foundation\Configuration\Middleware</span>;

<span class="kw">return</span> <span class="cl">Application</span>::<span class="fn">configure</span>(<span class="fn">basePath</span>: <span class="fn">dirname</span>(__DIR__))
    -><span class="fn">withRouting</span>(
        web: __DIR__.<span class="str">'/../routes/web.php'</span>,
        api: __DIR__.<span class="str">'/../routes/api.php'</span>,
        commands: __DIR__.<span class="str">'/../routes/console.php'</span>,
        health: <span class="str">'/up'</span>,
    )
    -><span class="fn">withMiddleware</span>(<span class="kw">function</span> (<span class="cl">Middleware</span> <span class="num">$middleware</span>) {
        <span class="cm">// You can register it as a named alias to apply selectively</span>
        <span class="num">$middleware</span>-><span class="fn">alias</span>([<span class="str">'tenant'</span> => <span class="cl">TenantMiddleware</span>::<span class="kw">class</span>]); <span class="cm">
    })
    -><span class="fn">withExceptions</span>(<span class="kw">function</span> (<span class="cl">Exceptions</span> <span class="num">$exceptions</span>) {
        <span class="cm">//</span>
    })-><span class="fn">create</span>();</code></pre>

<!-- STEP 8 -->
<h2 id="step8"><span class="step-badge">8</span> Update Models to Use the Trait</h2>

<div class="file-header">📄 app/Models/User.php</div>
<pre><code><span class="kw">namespace</span> <span class="cl">App\Models</span>;

<span class="kw">use</span> <span class="cl">App\Traits\BelongsToTenant</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Database\Eloquent\Relations\BelongsTo</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Database\Eloquent\Relations\HasMany</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Foundation\Auth\User as Authenticatable</span>;

<span class="kw">class</span> <span class="cl">User</span> <span class="kw">extends</span> <span class="cl">Authenticatable</span>
{
    <span class="cm">// ✅ Adding this one line gives the model full tenancy isolation</span>
    <span class="kw">use</span> <span class="cl">BelongsToTenant</span>;

    <span class="kw">protected</span> <span class="num">$fillable</span> = [
        <span class="str">'tenant_id'</span>,
        <span class="str">'name'</span>,
        <span class="str">'email'</span>,
        <span class="str">'password'</span>,
    ];

    <span class="kw">protected</span> <span class="kw">function</span> <span class="fn">casts</span>(): <span class="kw">array</span>
    {
        <span class="kw">return</span> [
            <span class="str">'email_verified_at'</span> => <span class="str">'datetime'</span>,
            <span class="str">'password'</span>         => <span class="str">'hashed'</span>,
        ];
    }

    <span class="kw">public function</span> <span class="fn">tenant</span>(): <span class="cl">BelongsTo</span>
    {
        <span class="kw">return</span> <span class="num">$this</span>-><span class="fn">belongsTo</span>(<span class="cl">Tenant</span>::<span class="kw">class</span>);
    }

    <span class="kw">public function</span> <span class="fn">orders</span>(): <span class="cl">HasMany</span>
    {
        <span class="kw">return</span> <span class="num">$this</span>-><span class="fn">hasMany</span>(<span class="cl">Order</span>::<span class="kw">class</span>);
    }
}</code></pre>

<div id="step3.order-model" class="file-header">📄 app/Models/Order.php</div>
<pre><code><span class="kw">namespace</span> <span class="cl">App\Models</span>;

<span class="kw">use</span> <span class="cl">App\Traits\BelongsToTenant</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Database\Eloquent\Model</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Database\Eloquent\Relations\BelongsTo</span>;

<span class="kw">class</span> <span class="cl">Order</span> <span class="kw">extends</span> <span class="cl">Model</span>
{
    <span class="kw">use</span> <span class="cl">BelongsToTenant</span>; <span class="cm">// ✅ Isolated!</span>

    <span class="kw">protected</span> <span class="num">$fillable</span> = [
        <span class="str">'tenant_id'</span>,
        <span class="str">'user_id'</span>,
        <span class="str">'product_name'</span>,
        <span class="str">'total'</span>,
        <span class="str">'status'</span>,
    ];

    <span class="kw">public function</span> <span class="fn">tenant</span>(): <span class="cl">BelongsTo</span>
    {
        <span class="kw">return</span> <span class="num">$this</span>-><span class="fn">belongsTo</span>(<span class="cl">Tenant</span>::<span class="kw">class</span>);
    }

    <span class="kw">public function</span> <span class="fn">user</span>(): <span class="cl">BelongsTo</span>
    {
        <span class="kw">return</span> <span class="num">$this</span>-><span class="fn">belongsTo</span>(<span class="cl">User</span>::<span class="kw">class</span>);
    }
}</code></pre>

<!-- STEP 9 -->
<h2 id="step9"><span class="step-badge">9</span> API Controllers</h2>

<div class="file-header">💻 Terminal</div>
<pre><code>php artisan make:controller Api/UserController --api
php artisan make:controller Api/OrderController --api</code></pre>

<div class="file-header">📄 app/Http/Controllers/Api/UserController.php</div>
<pre><code><span class="kw">namespace</span> <span class="cl">App\Http\Controllers\Api</span>;

<span class="kw">use</span> <span class="cl">App\Http\Controllers\Controller</span>;
<span class="kw">use</span> <span class="cl">App\Models\User</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Http\JsonResponse</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Http\Request</span>;

<span class="kw">class</span> <span class="cl">UserController</span> <span class="kw">extends</span> <span class="cl">Controller</span>
{
    <span class="cm">/**
     * GET /api/users
     * Returns ONLY users belonging to the current tenant.
     * The TenantScope handles the WHERE clause automatically.
     */</span>
    <span class="kw">public function</span> <span class="fn">index</span>(): <span class="cl">JsonResponse</span>
    {
        <span class="cm">// This query auto-becomes:
        // SELECT * FROM users WHERE tenant_id = {current_tenant_id}</span>
        <span class="num">$users</span> = <span class="cl">User</span>::<span class="fn">with</span>(<span class="str">'orders'</span>)-><span class="fn">get</span>();

        <span class="kw">return</span> <span class="fn">response</span>()-><span class="fn">json</span>([
            <span class="str">'tenant'</span> => <span class="fn">app</span>(<span class="str">'tenant'</span>)->name,
            <span class="str">'users'</span>  => <span class="num">$users</span>,
        ]);
    }

    <span class="kw">public function</span> <span class="fn">store</span>(<span class="cl">Request</span> <span class="num">$request</span>): <span class="cl">JsonResponse</span>
    {
        <span class="num">$data</span> = <span class="num">$request</span>-><span class="fn">validate</span>([
            <span class="str">'name'</span>     => <span class="str">'required|string|max:255'</span>,
            <span class="str">'email'</span>    => <span class="str">'required|email|unique:users,email'</span>,
            <span class="str">'password'</span> => <span class="str">'required|min:8'</span>,
        ]);

        <span class="cm">// tenant_id is auto-filled by BelongsToTenant trait's creating() hook</span>
        <span class="num">$user</span> = <span class="cl">User</span>::<span class="fn">create</span>(<span class="num">$data</span>);

        <span class="kw">return</span> <span class="fn">response</span>()-><span class="fn">json</span>(<span class="num">$user</span>, <span class="num">201</span>);
    }

    <span class="kw">public function</span> <span class="fn">show</span>(<span class="kw">int</span> <span class="num">$id</span>): <span class="cl">JsonResponse</span>
    {
        <span class="cm">// findOrFail also applies TenantScope — can't fetch another tenant's user!</span>
        <span class="num">$user</span> = <span class="cl">User</span>::<span class="fn">findOrFail</span>(<span class="num">$id</span>);

        <span class="kw">return</span> <span class="fn">response</span>()-><span class="fn">json</span>(<span class="num">$user</span>);
    }
}</code></pre>

<div class="file-header">📄 app/Http/Controllers/Api/OrderController.php</div>
<pre><code><span class="kw">namespace</span> <span class="cl">App\Http\Controllers\Api</span>;

<span class="kw">use</span> <span class="cl">App\Http\Controllers\Controller</span>;
<span class="kw">use</span> <span class="cl">App\Models\Order</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Http\JsonResponse</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Http\Request</span>;

<span class="kw">class</span> <span class="cl">OrderController</span> <span class="kw">extends</span> <span class="cl">Controller</span>
{
    <span class="kw">public function</span> <span class="fn">index</span>(): <span class="cl">JsonResponse</span>
    {
        <span class="num">$orders</span> = <span class="cl">Order</span>::<span class="fn">with</span>(<span class="str">'user'</span>)-><span class="fn">latest</span>()-><span class="fn">get</span>();

        <span class="kw">return</span> <span class="fn">response</span>()-><span class="fn">json</span>(<span class="num">$orders</span>);
    }

    <span class="kw">public function</span> <span class="fn">store</span>(<span class="cl">Request</span> <span class="num">$request</span>): <span class="cl">JsonResponse</span>
    {
        <span class="num">$data</span> = <span class="num">$request</span>-><span class="fn">validate</span>([
            <span class="str">'user_id'</span>      => <span class="str">'required|exists:users,id'</span>,
            <span class="str">'product_name'</span> => <span class="str">'required|string'</span>,
            <span class="str">'total'</span>        => <span class="str">'required|numeric|min:0'</span>,
        ]);

        <span class="num">$order</span> = <span class="cl">Order</span>::<span class="fn">create</span>(<span class="num">$data</span>); <span class="cm">// tenant_id auto-set</span>

        <span class="kw">return</span> <span class="fn">response</span>()-><span class="fn">json</span>(<span class="num">$order</span>, <span class="num">201</span>);
    }
}</code></pre>

<!-- STEP 10 -->
<h2 id="step10"><span class="step-badge">10</span> Routes</h2>

<div class="file-header">📄 routes/api.php</div>
<pre><code><span class="kw">use</span> <span class="cl">App\Http\Controllers\Api\OrderController</span>;
<span class="kw">use</span> <span class="cl">App\Http\Controllers\Api\UserController</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Support\Facades\Route</span>;

<span class="cm">// Health check (no tenant required)</span>
Route::<span class="fn">get</span>(<span class="str">'/health'</span>, <span class="kw">fn</span>() => [<span class="str">'status'</span> => <span class="str">'ok'</span>]);

<span class="cm">// Admin - NO tenant required</span>
Route::<span class="fn">get</span>(<span class="str">'/admin/all-users'</span>, <span class="kw">function</span> () {
    <span class="num">$users</span> = <span class="cl">\App\Models\User</span>::<span class="fn">withoutTenantScope</span>()-><span class="fn">get</span>();
    <span class="kw">return</span> <span class="fn">response</span>()-><span class="fn">json</span>(<span class="num">$users</span>);
});

<span class="cm">// Tenant-protected routes</span>
Route::<span class="fn">middleware</span>(<span class="cl">TenantMiddleware</span>::<span class="kw">class</span>)-&gt;group(<span class="kw">function</span> () {
    Route::apiResource(<span class="str">'users'</span>, UserController::<span class="kw">class</span>);
    Route::apiResource(<span class="str">'orders'</span>, OrderController::<span class="kw">class</span>);
});</code></pre>

<!-- STEP 11 -->
<h2 id="step11"><span class="step-badge">11</span> Database Seeder</h2>

<div class="file-header">📄 database/seeders/DatabaseSeeder.php</div>
<pre><code><span class="kw">namespace</span> <span class="cl">Database\Seeders</span>;

<span class="kw">use</span> <span class="cl">App\Models\Order</span>;
<span class="kw">use</span> <span class="cl">App\Models\Tenant</span>;
<span class="kw">use</span> <span class="cl">App\Models\User</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Database\Seeder</span>;
<span class="kw">use</span> <span class="cl">Illuminate\Support\Facades\Hash</span>;

<span class="kw">class</span> <span class="cl">DatabaseSeeder</span> <span class="kw">extends</span> <span class="cl">Seeder</span>
{
    <span class="kw">public function</span> <span class="fn">run</span>(): <span class="kw">void</span>
    {
        <span class="cm">// Create two tenants</span>
        <span class="num">$acme</span> = <span class="cl">Tenant</span>::<span class="fn">create</span>([
            <span class="str">'name'</span>   => <span class="str">'Acme Corp'</span>,
            <span class="str">'domain'</span> => <span class="str">'acme'</span>,
            <span class="str">'plan'</span>   => <span class="str">'pro'</span>,
        ]);

        <span class="num">$beta</span> = <span class="cl">Tenant</span>::<span class="fn">create</span>([
            <span class="str">'name'</span>   => <span class="str">'Beta Inc'</span>,
            <span class="str">'domain'</span> => <span class="str">'beta'</span>,
            <span class="str">'plan'</span>   => <span class="str">'basic'</span>,
        ]);

        <span class="cm">// Bind tenant manually (simulating a request context)</span>
        <span class="fn">app</span>()-><span class="fn">instance</span>(<span class="str">'tenant'</span>, <span class="num">$acme</span>);

        <span class="cm">// Create users for Acme — tenant_id set automatically</span>
        <span class="num">$acmeUser</span> = <span class="cl">User</span>::<span class="fn">create</span>([
            <span class="str">'tenant_id'</span> => <span class="num">$acme</span>->id,
            <span class="str">'name'</span>     => <span class="str">'Alice (Acme)'</span>,
            <span class="str">'email'</span>    => <span class="str">'alice@acme.com'</span>,
            <span class="str">'password'</span> => <span class="cl">Hash</span>::<span class="fn">make</span>(<span class="str">'password'</span>),
        ]);

        <span class="cl">Order</span>::<span class="fn">create</span>([
            <span class="str">'tenant_id'</span> => <span class="num">$acme</span>->id,
            <span class="str">'user_id'</span>      => <span class="num">$acmeUser</span>->id,
            <span class="str">'product_name'</span> => <span class="str">'Widget Pro'</span>,
            <span class="str">'total'</span>        => <span class="num">99.99</span>,
        ]);

        <span class="cm">// Switch tenant context</span>
        <span class="fn">app</span>()-><span class="fn">instance</span>(<span class="str">'tenant'</span>, <span class="num">$beta</span>);

        <span class="num">$betaUser</span> = <span class="cl">User</span>::<span class="fn">create</span>([
            <span class="str">'tenant_id'</span> => <span class="num">$beta</span>->id,
            <span class="str">'name'</span>     => <span class="str">'Bob (Beta)'</span>,
            <span class="str">'email'</span>    => <span class="str">'bob@beta.com'</span>,
            <span class="str">'password'</span> => <span class="cl">Hash</span>::<span class="fn">make</span>(<span class="str">'password'</span>),
        ]);

        <span class="cl">Order</span>::<span class="fn">create</span>([
            <span class="str">'tenant_id'</span> => <span class="num">$beta</span>->id,
            <span class="str">'user_id'</span>      => <span class="num">$betaUser</span>->id,
            <span class="str">'product_name'</span> => <span class="str">'Gadget Basic'</span>,
            <span class="str">'total'</span>        => <span class="num">49.99</span>,
        ]);
    }
}
</code></pre>

<div class="file-header">💻 Terminal – Seed the database</div>
<pre><code>php artisan db:seed</code></pre>

<!-- STEP 12 -->
<h2 id="step12"><span class="step-badge">12</span> Testing with cURL</h2>

<div class="alert">For local dev on Windows, update your hosts file to set up subdomains: 
<br><br>
<strong>Step 1 — open hosts file (Admin required)</strong><br>
Search for Notepad → right click Notepad → "<span class="kw">Run as administrator</span>"<br>
In Notepad go to File → <span class="kw">Open</span><br>
Paste this path in the address bar:<br><br>
<code>C:\Windows\System32\drivers\etc\hosts</code><br><br>
Select "All Files" (otherwise the hosts file won’t appear)<br>
Open the hosts file in Notepad.
<br><br>
<strong>Step 2 — add these lines to the hosts file</strong><br>
Add the below lines at the very bottom:
<br><br>
<pre><code><span class="cm"># Laravel Multi-Tenant local dev subdomains -- Added by Developer<br>
# acme.localhost → Tenant 1 (Acme Corp) <br># beta.localhost → Tenant 2 (Beta Inc)</span><br>
<code class="str">127.0.0.1  acme.localhost</code>
<code class="str">127.0.0.1  beta.localhost</code></code></pre>
Save it (Ctrl+S).</div>

<div class="file-header">💻 Start Dev Server</div>
<pre><code>php artisan serve --host=0.0.0.0 --port=8000</code></pre>

<div class="file-header">💻 Test – Acme Tenant</div>
<pre><code><span class="cm"># Get Acme's users (only sees Alice, not Bob)</span>
curl http://acme.localhost:8000/api/users

<span class="cm"># Create a user for Acme (tenant_id auto-filled)</span>
curl -X POST http://acme.localhost:8000/api/users \
  -H <span class="str">"Content-Type: application/json"</span> \
  -d <span class="str">'{"name":"Carol","email":"carol@acme.com","password":"secret123"}'</span></code></pre>

<div class="file-header">💻 Test – Beta Tenant</div>
<pre><code><span class="cm"># Get Beta's users (only sees Bob, not Alice!) — isolation confirmed</span>
curl http://beta.localhost:8000/api/users</code></pre>

<div class="alert success">
  ✅ <strong>Expected result:</strong> acme.localhost returns Alice's data, beta.localhost returns Bob's data. They can never see each other's records — even though they share the same database.
</div>

<!-- HOW IT WORKS -->
<h2 id="howworks">🔄 How It All Works Together</h2>

<table>
  <tr><th>File</th><th>Role</th></tr>
  <tr><td>TenantMiddleware</td><td>Extracts subdomain → finds Tenant → binds to container</td></tr>
  <tr><td>TenantScope</td><td>Auto-appends WHERE tenant_id = ? to every query</td></tr>
  <tr><td>BelongsToTenant</td><td>Trait: registers scope + auto-fills tenant_id on create</td></tr>
  <tr><td>Tenant model</td><td>Represents a company/org; has findByDomain() helper</td></tr>
  <tr><td>User / Order models</td><td>Just use BelongsToTenant trait — fully isolated</td></tr>
</table>

<div class="alert warn">
  ⚠️ <strong>Security reminder:</strong> Never trust user-supplied tenant_id in request body. The middleware + scope handle it. Add admin routes behind strong auth before deploying to production.
</div>

<div style="margin-top:40px;padding-top:20px;border-top:1px solid var(--border);color:var(--muted);font-size:12px;">
  <span>© {{ date('Y') }} Laravel Multi-Tenant App with Laravel Single DB Multi-Tenancy Guide · Generated for production use. </span>
  <span style="float:right">Developed by <a href="https://taufikkhatik.netlify.app" target="_blank">Taufik Khatik</a></span>
</div>

</main>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
