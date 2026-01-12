<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Game;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\TimerTypeEntity;

class BaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Создание пользователя
        $userObserver = User::create([
            'email' => 'observer@gmail.com',
            'name' => 'observer',
            'password' => Hash::make('qwd$35fhegYh5%'),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        $testUserAdmin = User::create([
            'email' => 'admin@gmail.com',
            'name' => 'test-admin',
            'password' => Hash::make('123123123'),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        $testUser = User::create([
            'email' => 'user@gmail.com',
            'name' => 'test-user',
            'password' => Hash::make('123123123'),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Создание ролей и разрешений
        $this->call(RolesAndPermissionsSeeder::class);

        // Прикрепление роли к юзеру
        $userObserver->assignRole('user');
        $testUserAdmin->assignRole('admin');
        $testUser->assignRole('user');

        // Добавляем список игр
        Game::create([
            'name' => 'Royal quest',
            'image' => "images/games/royal quest/preview.png",
            "multiserver" => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        Game::create([
            'name' => 'Karos',
            'image' => "images/games/karos/preview.png",
            "multiserver" => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Добавляем типы боссов
        TimerTypeEntity::create(["name" => "Прочее"]);
        TimerTypeEntity::create(["name" => "Событие"]);
        TimerTypeEntity::create(["name" => "Босс"]);
        TimerTypeEntity::create(["name" => "Элитные монстры"]);

        

    }
}
