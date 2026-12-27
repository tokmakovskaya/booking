<?php

namespace Database\Seeders;

use Encore\Admin\Auth\Database\Administrator;
use Encore\Admin\Auth\Database\Menu;
use Encore\Admin\Auth\Database\Permission;
use Encore\Admin\Auth\Database\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class NewsAdminSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            return;
        }

        $password = Str::random(24);
        $created = DB::transaction(function () use ($password) {
            Menu::firstOrCreate(['uri' => 'news'], [
                'title' => 'Новости', 'icon' => 'fa-newspaper-o', 'order' => 1, 'parent_id' => 0,
            ]);

            $role = Role::firstOrCreate(['slug' => 'administrator'], ['name' => 'Администратор']);
            $permission = Permission::firstOrCreate(['slug' => 'manage-news'], [
                'name' => 'Управление новостями',
                'http_method' => [],
                'http_path' => "/\n/news\n/news/*\n/auth/setting",
            ]);
            $role->permissions()->syncWithoutDetaching([$permission->id]);

            if (Administrator::query()->exists()) {
                return false;
            }

            $admin = Administrator::create([
                'username' => 'editor',
                'name' => 'Редактор',
                'password' => Hash::make($password),
            ]);
            $admin->roles()->attach($role);

            return true;
        });

        if ($created) {
            $this->command->line("editor: ".$password);
        }
    }
}
