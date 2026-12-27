<?php

use App\Admin\Controllers\NewsController;
use Encore\Admin\Facades\Admin;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

if (!app()->environment('local')) {
    return;
}

Admin::routes();

Route::group([
    'prefix' => config('admin.route.prefix'),
    'middleware' => config('admin.route.middleware'),
    'as' => 'admin.',
], function (Router $router) {
    $router->get('/', fn () => redirect()->route('admin.news.index'))->name('home');
    $router->resource('news', NewsController::class);
});
