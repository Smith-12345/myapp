<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class ModuleLoader
{
    public static $modules = [];

    public static function loadModules()
    {
        $path = base_path('modules');

        if (!File::exists($path)) {
            return;
        }

        foreach (File::directories($path) as $modulePath) {

            $name = basename($modulePath);
            $provider = "Modules\\$name\\ModuleServiceProvider";

            if (class_exists($provider)) {

                app()->register($provider);

                self::$modules[] = $name;
            }
        }
    }
}