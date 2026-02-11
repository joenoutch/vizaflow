<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    /**
     * Affiche la page "Mon compte" avec
     * - formulaire d'inscription
     * - formulaire de connexion
     */
    public function showAuthForm(Request $request)
    {
        // Si déjà connecté, on peut le rediriger vers un futur tableau de bord
        if (Auth::check()) {
            return redirect()->route('front.applications.suivi');
        }

        $pageTitle = 'Mon espace VizaFlow';
        $currentRouteName = 'account.show';

        return view('account.auth', compact('pageTitle', 'currentRouteName'));
    }

    /**
     * Inscription utilisateur
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone'                 => ['nullable', 'string', 'max:30'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
            'accept_terms'          => ['accepted'],
        ], [
            'accept_terms.accepted' => 'Vous devez accepter les conditions d’utilisation pour créer votre compte.',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            // Si tu as une colonne phone dans users, décommente la ligne suivante :
            // 'phone'    => $data['phone'] ?? null,
        ]);

        Auth::login($user);

        return redirect()
            ->route('front.applications.suivi')
            ->with('success', 'Bienvenue sur VizaFlow ! Votre espace a été créé et vous êtes maintenant connecté.');
    }

    /**
     * Connexion utilisateur
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors([
                    'email' => 'Identifiants incorrects. Veuillez vérifier votre e-mail et votre mot de passe.',
                ])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()
            ->route('front.applications.suivi')
            ->with('success', 'Heureux de vous revoir ! Votre espace VizaFlow est prêt.');
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('front.home')
            ->with('success', 'Vous êtes maintenant déconnecté.');
    }
}
