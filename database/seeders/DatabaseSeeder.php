<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin untuk Login (username & password)
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Museum',
                'password' => Hash::make('admin123'),
            ]
        );

        // Memanggil KoleksiSeeder
        $this->call([
            KoleksiSeeder::class,
        ]);
    }
}
