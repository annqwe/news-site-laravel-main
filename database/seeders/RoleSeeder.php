<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Пользователь']);
        Role::firstOrCreate(['name' => 'Журналист']);
        Role::firstOrCreate(['name' => 'Администратор']);
    }
}
