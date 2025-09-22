<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class GateServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->registerPolicies();
    }
}
