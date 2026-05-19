<?php

namespace App\Models\Scopes;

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
