<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\ModuleLoader;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        ModuleLoader::loadModules();
    }

    public function boot(): void
    {
        //
    }
}