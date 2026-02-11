<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('countries')->insert([
            [
                'code' => 'FR',
                'name_fr' => 'France',
                'name_en' => 'France',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'CA',
                'name_fr' => 'Canada',
                'name_en' => 'Canada',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'BE',
                'name_fr' => 'Belgique',
                'name_en' => 'Belgium',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Ajoute d'autres pays selon tes besoins (ex. : UAE pour Émirats, etc.)
        ]);
    }
}