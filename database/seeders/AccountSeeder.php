<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $user = User::updateOrCreate(
            ['email' => 'admin@arsygo.com'],
            [
                'name' => 'Admin Arsygo',
                'password' => Hash::make('arsygo123'),
            ]
        );

        $user->syncRoles(['admin']);
    }
}