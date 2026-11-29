<?php

namespace App\Providers;

use App\Models\PhongBan;
use App\Observers\PhongBanObserver;
use App\Services\TenantContext;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(TenantContext::class, function () {
            return new TenantContext();
        });
    }

    public function boot()
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrap();
        PhongBan::observe(PhongBanObserver::class);
    }
}
