<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;

class VisaTypeController
{
    public function show(string $type)
    {
        $map = [
            'court-sejour' => [
                'title' => 'Visa court séjour',
                'subtitle' => 'Tourisme, business, visite courte : dossier clair, rapide et complet.',
                'badge' => '48h de préparation guidée',
                'cta' => route('front.visa.preparer'),
            ],
            'long-sejour' => [
                'title' => 'Visa long séjour',
                'subtitle' => 'Études, travail, installation : la méthode “zéro pièce manquante”.',
                'badge' => 'Plan de dossier par étapes',
                'cta' => route('front.visa.preparer'),
            ],
            'famille' => [
                'title' => 'Visa famille / visite',
                'subtitle' => 'Invitation, preuves de liens, prise en charge : on structure tout.',
                'badge' => 'Checklist intelligente',
                'cta' => route('front.visa.preparer'),
            ],
        ];

        abort_unless(isset($map[$type]), 404);

        return view('front.visa.type', [
            'type' => $type,
            'meta' => $map[$type],
        ]);
    }
}