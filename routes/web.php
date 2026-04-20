<?php

use Illuminate\Support\Facades\Route;
use App\Services\ModuleLoader;

Route::get('/', function () {

    $modules = ModuleLoader::$modules;

    $output = "Core App Running<br><br>";

    if (empty($modules)) {
        return "No plugins loaded";
    }

    foreach ($modules as $m) {
        $output .= "- $m Module Active<br>";
    }

    return $output;
});

Route::get('/plugins', function () {

    $modules = ModuleLoader::$modules;

    return view('plugins', compact('modules'));
});
Route::get('/plugins', function () {

    $modules = \App\Services\ModuleLoader::$modules;

    return view('plugins', compact('modules'));
});