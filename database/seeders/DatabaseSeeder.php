<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Computer; // Import your Computer model

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // This generates exactly 50 records using the factory above
        Computer::factory(50)->create();
    }
}
