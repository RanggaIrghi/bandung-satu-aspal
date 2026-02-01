<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\AdminModel::create([
            'nama' => 'Rafi Rifaldi',
            'username' => 'rafirifaldi@gmail.com',
            'password' => bcrypt('rafi1234'),
        ]);
    }
}
