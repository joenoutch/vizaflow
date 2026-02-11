<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CmsModule;

class CmsModuleSeeder extends Seeder
{
    public function run(): void
    {
        // Hero Banner (position: hero)
        CmsModule::create([
            'title' => 'Hero Accueil',
            'type' => 'hero_banner',
            'position' => 'hero',
            'config' => [
                'headline' => 'Bienvenue sur VizaFlow : Gérez vos visas en toute simplicité',
                'subheadline' => 'Plateforme sécurisée pour demandes, RDV et suivis.',
                'primary_button' => ['url' => '/visa/demande', 'label' => 'Démarrer une demande'],
                'secondary_button' => ['url' => '/suivi', 'label' => 'Suivre mon dossier'],
            ],
            'is_published' => true,
            'ordering' => 1,
        ]);

        // Card Grid (position: home-top)
        CmsModule::create([
            'title' => 'Cartes d\'accès rapide',
            'type' => 'card_grid',
            'position' => 'home-top',
            'config' => [
                'cards' => [
                    ['title' => 'Nouvelle demande', 'text' => 'Commencez votre démarche visa.', 'url' => '/visa/demande', 'badge' => 'Visa'],
                    ['title' => 'Prendre RDV', 'text' => 'Réservez un créneau.', 'url' => '/appointments/reservation', 'badge' => 'RDV'],
                    ['title' => 'Suivi', 'text' => 'Vérifiez l\'état de votre dossier.', 'url' => '/applications/suivi', 'badge' => 'Statut'],
                ],
            ],
            'is_published' => true,
            'ordering' => 2,
        ]);

        // Steps (position: home-middle)
        CmsModule::create([
            'title' => 'Étapes du processus',
            'type' => 'steps',
            'position' => 'home-middle',
            'config' => [
                'title' => 'Comment ça marche ?',
                'steps' => [
                    ['order' => 1, 'title' => 'Créer un compte', 'text' => 'Inscrivez-vous en 2 minutes.'],
                    ['order' => 2, 'title' => 'Remplir le formulaire', 'text' => 'Sélectionnez pays et type de visa.'],
                    ['order' => 3, 'title' => 'Payer et fixer RDV', 'text' => 'Via Mobile Money, réservez votre slot.'],
                    ['order' => 4, 'title' => 'Suivre en temps réel', 'text' => 'Notifications push/SMS.'],
                ],
            ],
            'is_published' => true,
            'ordering' => 3,
        ]);

        // Info Block (position: home-bottom)
        CmsModule::create([
            'title' => 'Bloc info sécurité',
            'type' => 'info_block',
            'position' => 'home-bottom',
            'config' => [
                'title' => 'Sécurité & Conformité',
                'text' => 'Vos données sont chiffrées (AES-256) et conformes RGPD.',
                'button' => ['url' => '/aide', 'label' => 'En savoir plus'],
            ],
            'is_published' => true,
            'ordering' => 4,
        ]);

        // Custom HTML (pour tester le nouveau case, position: home-bottom)
        CmsModule::create([
            'title' => 'Bloc HTML custom',
            'type' => 'custom_html',
            'position' => 'home-bottom',
            'content' => '<div class="text-center p-4 bg-secondary/10 rounded-lg"><h3 class="text-lg font-bold text-primary">Promo Spéciale !</h3><p>10% off sur les demandes pour la France jusqu\'au 31/01/2026.</p></div>',
            'is_published' => true,
            'ordering' => 5,
        ]);
    }
}