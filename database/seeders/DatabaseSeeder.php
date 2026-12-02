<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
        ]);

        $adminRole = Role::where('name', 'Администратор')->firstOrFail();
        $journalistRole = Role::where('name', 'Журналист')->firstOrFail();
        $userRole = Role::where('name', 'Пользователь')->firstOrFail();

        User::firstOrCreate(
            ['name' => 'admin'],
            ['password' => '123456', 'role_id' => $adminRole->id]
        );

        User::firstOrCreate(
            ['name' => 'journalist'],
            ['password' => '123456', 'role_id' => $journalistRole->id]
        );

        User::firstOrCreate(
            ['name' => 'user'],
            ['password' => '123456', 'role_id' => $userRole->id]
        );
    }
}
