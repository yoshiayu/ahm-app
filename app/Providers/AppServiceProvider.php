<?php

declare(strict_types=1);

namespace App\Providers;

use App\Support\Tenant\CurrentTenant;
use App\Support\Tenant\TenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CurrentTenant::class);
        $this->app->scoped(TenantScope::class, fn ($app) => new TenantScope($app->make(CurrentTenant::class)));
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());
    }
}
