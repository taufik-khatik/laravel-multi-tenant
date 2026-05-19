<?php

namespace App\Traits;

use App\Models\Scopes\TenantScope;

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