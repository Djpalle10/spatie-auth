<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'edit posts']);

        $admin = Role::create(['name' => 'admin']);
        $editor = Role::create(['name' => 'editor']);

        $admin->givePermissionTo(['manage users', 'edit posts']);
        $editor->givePermissionTo(['edit posts']);
    }
}