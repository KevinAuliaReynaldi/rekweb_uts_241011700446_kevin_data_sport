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
        // Hanya jalankan SportSeeder saja
        // Breeze tidak butuh UserSeeder karena user dibuat manual lewat register
        $this->call([
            SportSeeder::class,
        ]);
    }
}
