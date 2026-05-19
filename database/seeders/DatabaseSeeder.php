<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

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

        // Create users for Acme — tenant_id set automatically
        $acmeUser = User::create([
            'tenant_id' => $acme->id,
            'name'     => 'Alice (Acme)',
            'email'    => 'alice@acme.com',
            'password' => Hash::make('password'),
        ]);

        Order::create([
            'tenant_id' => $acme->id,
            'user_id'      => $acmeUser->id,
            'product_name' => 'Widget Pro',
            'total'        => 99.99,
        ]);

        // Switch tenant context
        app()->instance('tenant', $beta);

        $betaUser = User::create([
            'tenant_id' => $beta->id,
            'name'     => 'Bob (Beta)',
            'email'    => 'bob@beta.com',
            'password' => Hash::make('password'),
        ]);

        Order::create([
            'tenant_id' => $beta->id,
            'user_id'      => $betaUser->id,
            'product_name' => 'Gadget Basic',
            'total'        => 49.99,
        ]);
    }
}
