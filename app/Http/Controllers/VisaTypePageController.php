<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class VisaTypePageController extends Controller
{
    public function show(string $slug): View
    {
        $pages = [
            'court-sejour' => [
                'title' => 'Court séjour',
                'subtitle' => 'Tourisme, affaires, visite courte : les pièces exactes + les erreurs à éviter.',
                'tags' => ['Schengen', 'Voyage court', 'Documents'],
                'steps' => [
                    ['Titre' => 'Créez votre demande', 'Texte' => 'Renseignez vos informations et votre destination.'],
                    ['Titre' => 'Checklist intelligente', 'Texte' => 'Pièces requises selon pays + profil.'],
                    ['Titre' => 'Paiement & dépôt', 'Texte' => 'Paiement Mobile Money puis préparation du dépôt.'],
                ],
            ],
            'long-sejour' => [
                'title' => 'Long séjour',
                'subtitle' => 'Études, travail, regroupement : structurez un dossier robuste et cohérent.',
                'tags' => ['Études', 'Travail', 'Séjour long'],
                'steps' => [
                    ['Titre' => 'Profil & motif', 'Texte' => 'Justificatifs adaptés (école, contrat, hébergement…).'],
                    ['Titre' => 'Pièces critiques', 'Texte' => 'Finances, logement, assurance : zéro oubli.'],
                    ['Titre' => 'RDV & suivi', 'Texte' => 'Créneau + tracking centralisé.'],
                ],
            ],
            'famille' => [
                'title' => 'Visa famille / visite',
                'subtitle' => 'Invitation, preuves de lien, hébergement : on sécurise la crédibilité du dossier.',
                'tags' => ['Invitation', 'Hébergement', 'Lien familial'],
                'steps' => [
                    ['Titre' => 'Lettre d’invitation', 'Texte' => 'Modèle + éléments obligatoires.'],
                    ['Titre' => 'Preuve de lien', 'Texte' => 'Actes, documents, cohérence chronologique.'],
                    ['Titre' => 'Preuves de retour', 'Texte' => 'Attaches au pays (emploi, études, famille, biens).'],
                ],
            ],
        ];

        abort_unless(isset($pages[$slug]), 404);

        return view('front.visa-type', [
            'slug' => $slug,
            'page' => $pages[$slug],
        ]);
    }
}