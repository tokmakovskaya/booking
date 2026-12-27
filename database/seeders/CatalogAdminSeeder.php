<?php

namespace Database\Seeders;

use Encore\Admin\Auth\Database\Menu;
use Encore\Admin\Auth\Database\Permission;
use Encore\Admin\Auth\Database\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogAdminSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            return;
        }

        DB::transaction(function () {
            $role = Role::where('slug', 'administrator')->firstOrFail();
            $paths = [];

            foreach ([
                ['businesses', 'Предприятия', 'fa-building-o'],
                ['services', 'Услуги', 'fa-list-alt'],
                ['specialists', 'Специалисты', 'fa-users'],
                ['work-intervals', 'Расписание', 'fa-calendar'],
                ['appointments', 'Записи', 'fa-calendar-check-o'],
            ] as $order => [$uri, $title, $icon]) {
                Menu::updateOrCreate(['uri' => $uri], [
                    'title' => $title, 'icon' => $icon, 'order' => $order + 2, 'parent_id' => 0,
                ]);
                $paths[] = "/$uri";
                $paths[] = "/$uri/*";
            }

            $permission = Permission::updateOrCreate(['slug' => 'manage-catalog'], [
                'name' => 'Управление каталогом',
                'http_method' => [],
                'http_path' => implode("\n", $paths),
            ]);
            $role->permissions()->syncWithoutDetaching([$permission->id]);
        });
    }
}
