<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
      

        // Génère 10 utilisateurs factices
        User::factory(10)->create();
    }
}
