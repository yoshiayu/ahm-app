<?php

declare(strict_types=1);

namespace App\Support\Tenant;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class TenantScope implements Scope
{
    public function __construct(private readonly CurrentTenant $currentTenant)
    {
    }

    public function apply(Builder $builder, Model $model): void
    {
        if (! $this->currentTenant->has()) {
            return;
        }

        $builder->where($model->getTable() . '.tenant_id', $this->currentTenant->id());
    }
}
