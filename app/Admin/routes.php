<?php

use App\Admin\Controllers\BusinessController;
use App\Admin\Controllers\NewsController;
use App\Admin\Controllers\ScheduleController;
use App\Admin\Controllers\ServiceController;
use App\Admin\Controllers\SpecialistController;
use Encore\Admin\Facades\Admin;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

if (! app()->environment(['local', 'testing'])) {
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
    $router->get('work-intervals', [ScheduleController::class, 'index'])->name('shifts');
    $router->post('work-intervals', [ScheduleController::class, 'store'])->name('shifts.store');
    $router->put('work-intervals/{id}', [ScheduleController::class, 'store'])->name('shifts.update');
    $router->delete('work-intervals/{id}', [ScheduleController::class, 'destroy'])->name('shifts.destroy');
    $router->get('appointments', [ScheduleController::class, 'orders'])->name('orders');
    $router->patch('appointments/{id}', [ScheduleController::class, 'process'])->name('orders.process');

    $router->get('services/options', [ServiceController::class, 'options'])->name('services.options');

    foreach ([
        'businesses' => BusinessController::class,
        'services' => ServiceController::class,
        'specialists' => SpecialistController::class,
    ] as $path => $controller) {
        $router->post("$path/{id}/restore", [$controller, 'restore'])->whereNumber('id')->name("$path.restore");
        $router->resource($path, $controller);
    }
});
