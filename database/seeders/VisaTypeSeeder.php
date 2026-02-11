<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VisaTypeSeeder extends Seeder
{
    public function run(): void
    {
        // Exemples de types de visa pour chaque pays (basé sur des cas courants)
        // France (id=1,假设从seeder précédent)
        DB::table('visa_types')->insert([
            [
                'country_id' => 1, // France
                'code' => 'court-sejour',
                'name_fr' => 'Court séjour (Schengen)',
                'name_en' => 'Short stay (Schengen)',
                'default_duration_days' => 90,
                'requires_appointment' => 1,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 1, // France
                'code' => 'long-sejour',
                'name_fr' => 'Long séjour',
                'name_en' => 'Long stay',
                'default_duration_days' => 365,
                'requires_appointment' => 1,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 1, // France
                'code' => 'famille',
                'name_fr' => 'Visite familiale',
                'name_en' => 'Family visit',
                'default_duration_days' => 90,
                'requires_appointment' => 1,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Canada (id=2)
        DB::table('visa_types')->insert([
            [
                'country_id' => 2, // Canada
                'code' => 'visiteur',
                'name_fr' => 'Visa de visiteur',
                'name_en' => 'Visitor visa',
                'default_duration_days' => 180,
                'requires_appointment' => 1,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 2, // Canada
                'code' => 'etudes',
                'name_fr' => 'Permis d\'études',
                'name_en' => 'Study permit',
                'default_duration_days' => null, // Durée variable
                'requires_appointment' => 1,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Belgique (id=3)
        DB::table('visa_types')->insert([
            [
                'country_id' => 3, // Belgique
                'code' => 'court-sejour',
                'name_fr' => 'Court séjour (Schengen)',
                'name_en' => 'Short stay (Schengen)',
                'default_duration_days' => 90,
                'requires_appointment' => 1,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_id' => 3, // Belgique
                'code' => 'famille',
                'name_fr' => 'Regroupement familial',
                'name_en' => 'Family reunification',
                'default_duration_days' => null,
                'requires_appointment' => 1,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Ajoute plus si besoin (ex. Émirats, etc.)
    }
}