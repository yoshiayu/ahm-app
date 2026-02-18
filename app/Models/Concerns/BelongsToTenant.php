<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Support\Tenant\CurrentTenant;
use App\Support\Tenant\TenantScope;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(app(TenantScope::class));

        static::creating(function ($model): void {
            if (! isset($model->tenant_id) && app(CurrentTenant::class)->has()) {
                $model->tenant_id = app(CurrentTenant::class)->id();
            }
        });
    }
}
