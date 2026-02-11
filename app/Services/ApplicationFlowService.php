<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\ApplicationStep;
use App\Models\ApplicationStatusHistory;
use App\Models\DocumentRequirement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApplicationFlowService
{
    public function generateReference(): string
    {
        // Format: VF-YYYY-000123
        $year = now()->format('Y');

        // On évite les collisions via transaction + retry simple
        do {
            $seq = random_int(1, 999999);
            $ref = 'VF-' . $year . '-' . str_pad((string)$seq, 6, '0', STR_PAD_LEFT);
            $exists = Application::where('reference', $ref)->exists();
        } while ($exists);

        return $ref;
    }

    public function bootstrapFlow(Application $application): void
    {
        DB::transaction(function () use ($application) {

            // 1) Steps “style TLS”
            $steps = [
                ['key' => 'draft',       'label' => 'Création du dossier',                 'sort_order' => 10],
                ['key' => 'profile',     'label' => 'Informations du demandeur',           'sort_order' => 20],
                ['key' => 'documents',   'label' => 'Pièces justificatives',              'sort_order' => 30],
                ['key' => 'payment',     'label' => 'Paiement des frais',                 'sort_order' => 40],
                ['key' => 'appointment', 'label' => 'Rendez-vous (centre/biométrie)',     'sort_order' => 50],
                ['key' => 'biometrics',  'label' => 'Biométrie effectuée',                'sort_order' => 60],
                ['key' => 'review',      'label' => 'Analyse du dossier',                 'sort_order' => 70],
                ['key' => 'decision',    'label' => 'Décision / résultat',                'sort_order' => 80],
                ['key' => 'delivery',    'label' => 'Passeport prêt / livraison',         'sort_order' => 90],
            ];

            foreach ($steps as $i => $s) {
                ApplicationStep::firstOrCreate(
                    ['application_id' => $application->id, 'key' => $s['key']],
                    [
                        'label' => $s['label'],
                        'state' => $s['key'] === 'draft' ? 'in_progress' : 'pending',
                        'sort_order' => $s['sort_order'],
                        'started_at' => $s['key'] === 'draft' ? now() : null,
                    ]
                );
            }

            // 2) Documents requis selon (country_id, visa_type_id)
            $requirements = DocumentRequirement::query()
                ->where('country_id', $application->country_id)
                ->where('visa_type_id', $application->visa_type_id)
                ->where('active', true)
                ->orderBy('sort_order')
                ->get();

            foreach ($requirements as $req) {
                ApplicationDocument::firstOrCreate(
                    ['application_id' => $application->id, 'doc_key' => $req->doc_key],
                    [
                        'name' => $req->name,
                        'is_required' => (bool) $req->is_required,
                        'status' => 'missing',
                    ]
                );
            }

            // 3) Historique initial
            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'status' => $application->status ?? 'draft',  // Correction: utiliser 'status' au lieu de 'to_status'
                'label' => 'Draft',  // Ajout si nécessaire, ou null si pas requis
                'comment' => 'Dossier créé',  // Correction: 'comment' au lieu de 'note'
                'changed_by' => $application->user_id,  // Correction: 'changed_by' au lieu de 'changed_by_user_id'
                'changed_at' => now(),
                'is_public' => 1,  // Valeur par défaut si besoin
            ]);
        });
    }
}