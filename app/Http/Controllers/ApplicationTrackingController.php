<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;

class ApplicationTrackingController extends Controller
{
    /**
     * GET : Formulaire de suivi public
     */
    public function publicIndex()
    {
        return view('applications.suivi');
    }

    /**
     * POST : Recherche et affichage du suivi
     */
    public function publicTrack(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|string|max:20',
        ]);

        $application = Application::where('reference', $validated['reference'])->first();

        if (!$application) {
            return back()->withErrors(['reference' => 'Référence invalide ou non trouvée.']);
        }

        // Affiche le suivi (créer la vue resources/views/applications/suivi-result.blade.php plus tard)
        return view('applications.suivi-result', compact('application'));
    }
}