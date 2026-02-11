<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VisaApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VisaRequestController extends Controller
{
    /**
     * Show the form for creating a new visa application (public)
     */
    public function create()
    {
        if (auth()->check()) {
            // If user is logged in, redirect to authenticated create
            return redirect()->route('user.applications.create');
        }
        
        return view('visa.request.public-create');
    }
    
    /**
     * Store a newly created visa application (public)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'country' => 'required|string|max:100',
            'visa_type' => 'required|string|max:100',
            'travel_date' => 'required|date',
            'duration' => 'nullable|integer|min:1',
            'purpose' => 'nullable|string|max:500',
        ]);
        
        if (auth()->check()) {
            // User is logged in, create full application
            return $this->createAuthenticatedApplication($validated);
        } else {
            // Store in session and redirect to login
            session()->put('pending_application', $validated);
            session()->flash('info', 'Veuillez vous connecter ou créer un compte pour finaliser votre demande.');
            
            return redirect()->route('account.show');
        }
    }
    
    /**
     * Create application for authenticated user
     */
    private function createAuthenticatedApplication(array $data)
    {
        $user = Auth::user();
        
        $application = VisaApplication::create([
            'user_id' => $user->id,
            'reference' => 'VF-' . strtoupper(Str::random(3)) . '-' . str_pad(VisaApplication::count() + 1, 4, '0', STR_PAD_LEFT),
            'country' => $data['country'],
            'embassy' => $this->getEmbassyForCountry($data['country']),
            'visa_type' => $data['visa_type'],
            'status' => 'draft',
            'meta' => json_encode([
                'travel_date' => $data['travel_date'],
                'duration' => $data['duration'] ?? null,
                'purpose' => $data['purpose'] ?? null,
                'created_at_public' => true,
            ]),
        ]);
        
        session()->flash('success', 'Votre demande a été créée avec succès. Vous pouvez maintenant compléter les documents.');
        
        return redirect()->route('user.applications.step1', $application);
    }
    
    /**
     * Get embassy name based on country
     */
    private function getEmbassyForCountry(string $countryCode): string
    {
        $embassies = [
            'FR' => 'Ambassade de France à Yaoundé',
            'BE' => 'Ambassade de Belgique à Yaoundé',
            'CA' => 'Haut-commissariat du Canada à Yaoundé',
            'DE' => 'Ambassade d\'Allemagne à Yaoundé',
            'IT' => 'Ambassade d\'Italie à Yaoundé',
            'ES' => 'Ambassade d\'Espagne à Yaoundé',
            'US' => 'Ambassade des États-Unis à Yaoundé',
            'GB' => 'Haut-commissariat du Royaume-Uni à Yaoundé',
        ];
        
        return $embassies[$countryCode] ?? 'Ambassade à Yaoundé';
    }
    
    /**
     * Continue pending application after login
     */
    public function continuePending()
    {
        if (!auth()->check()) {
            return redirect()->route('account.show');
        }
        
        $pending = session()->get('pending_application');
        
        if (!$pending) {
            return redirect()->route('user.applications.create');
        }
        
        session()->forget('pending_application');
        
        return $this->createAuthenticatedApplication($pending);
    }
}