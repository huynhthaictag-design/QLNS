<?php

namespace App\Providers;

use App\Models\PhongBan;
use App\Policies\PhongBanPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        PhongBan::class => PhongBanPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
