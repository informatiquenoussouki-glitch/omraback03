<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Hotel;

class HotelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Hotel::insert([
  ['name' => 'Hilton Convention Makkah', 'stars' => 5, 'city' => 'Makkah', 'created_at'=>now(),'updated_at'=>now()],
  ['name' => 'Voco Makkah', 'stars' => 4, 'city' => 'Makkah', 'created_at'=>now(),'updated_at'=>now()],
  ['name' => 'Pullman ZamZam Madinah', 'stars' => 5, 'city' => 'Madinah', 'created_at'=>now(),'updated_at'=>now()],
]);

    }
}
