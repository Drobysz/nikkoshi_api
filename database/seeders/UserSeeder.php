<?php

// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['name' => 'admin'],
            [
                'password' => Hash::make('password123'),
            ]
        );

        User::query()->updateOrCreate(
            ['name' => 'editor'],
            [
                'password' => Hash::make('password124'),
            ]
        );
    }
}
