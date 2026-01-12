<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleSuperUser = Role::create(['name' => 'super-user']);
        $roleAdmin = Role::create(['name' => 'admin']);
        $roleUser = Role::create(['name' => 'user']);
        
        $permissionShowDashboard = Permission::create(["name" => "show dashboard"]);

        $permissionShowGuild = Permission::create(["name" => "show guild"]);
        $permissionCreateGuild = Permission::create(["name" => "create guild"]);
        $permissionEditGuild = Permission::create(["name" => "edit guild"]);
        $permissionDeleteGuild = Permission::create(["name" => "delete guild"]);

        $permissionShowGame = Permission::create(["name" => "show game"]);
        $permissionCreateGame = Permission::create(["name" => "create game"]);
        $permissionEditGame = Permission::create(["name" => "edit game"]);
        $permissionDeleteGame = Permission::create(["name" => "delete game"]);
        
        $roleAdmin->givePermissionTo($permissionShowDashboard);
        $roleAdmin->givePermissionTo($permissionShowGuild);
        $roleAdmin->givePermissionTo($permissionCreateGuild);
        $roleAdmin->givePermissionTo($permissionEditGuild);
        $roleAdmin->givePermissionTo($permissionDeleteGuild);
        $roleAdmin->givePermissionTo($permissionShowGame);
        $roleAdmin->givePermissionTo($permissionCreateGame);
        $roleAdmin->givePermissionTo($permissionEditGame);
        $roleAdmin->givePermissionTo($permissionDeleteGame);
        
        $roleUser->givePermissionTo($permissionShowDashboard);
    }
}
