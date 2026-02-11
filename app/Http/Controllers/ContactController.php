<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    /**
     * Affiche le formulaire de contact.
     *
     * Route : GET /contact
     * Nom : contact.show
     */
    public function showForm()
    {
        // ⚠️ IMPORTANT :
        // - Crée la vue resources/views/frontend/contact.blade.php
        //   OU
        // - Change ici 'frontend.contact' par 'contact' si tu crées resources/views/contact.blade.php

        return view('contact');
    }

    /**
     * Traite l’envoi du formulaire.
     *
     * Route : POST /contact
     * Nom : contact.submit
     */
    public function submit(Request $request)
    {
        // Validation des champs venant du formulaire
        $validated = $request->validate([
            'full_name'   => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'phone'       => 'nullable|string|max:50',
            'visa_type'   => 'nullable|string|max:100',
            'subject'     => 'required|string|max:255',
            'message'     => 'required|string',
        ]);

        // Statut par défaut pour Filament (colonne "status" dans contact_messages)
        $validated['status'] = 'new';

        // Enregistrement en base
        ContactMessage::create($validated);

        // Tu pourras plus tard envoyer un mail ici si tu veux.
        // Mail::to(config('mail.from.address'))->send(new ContactMessageReceived($contact));

        // Redirection + message flash
        return redirect()
            ->route('contact.show')
            ->with('success', 'Votre message a bien été envoyé. Nous reviendrons vers vous rapidement.');
    }
}
