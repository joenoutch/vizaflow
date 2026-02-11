<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ApplicationWizardController extends Controller
{
    public function myApplications()
    {
        $apps = Application::query()
            ->where('user_id', Auth::id())
            ->orderByDesc('id')
            ->paginate(15);

        return view('frontend.account.applications.index', compact('apps'));
    }

    public function create()
    {
        return view('frontend.account.applications.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'agency_id' => ['required', 'integer'],
            'country_id' => ['required', 'integer'],
            'visa_type_id' => ['required', 'integer'],
            'applicant_full_name' => ['required', 'string', 'max:255'],
            'applicant_last_name' => ['nullable', 'string', 'max:255'],
            'applicant_email' => ['nullable', 'email', 'max:255'],
            'applicant_phone' => ['nullable', 'string', 'max:50'],
        ]);

        $reference = $this->generateReference();

        $app = Application::create([
            ...$data,
            'user_id' => Auth::id(),
            'reference' => $reference,
            'status' => 'draft',
            'payment_status' => 'unpaid',
            'currency' => 'XAF',
        ]);

        ApplicationStatusHistory::create([
            'application_id' => $app->id,
            'status' => 'draft',
            'label' => 'Dossier créé',
            'comment' => 'Le dossier a été créé dans votre espace.',
            'is_public' => true,
            'changed_by' => Auth::id(),
            'changed_at' => now(),
        ]);

        return redirect()->route('front.account.applications.show', $app);
    }

    public function show(Application $application)
    {
        abort_unless($application->user_id === Auth::id(), 403);

        $application->load(['statusHistories', 'documents']);

        return view('frontend.account.applications.show', compact('application'));
    }

    private function generateReference(): string
    {
        // VF-2026-000123 (simple)
        $year = now()->format('Y');
        $rand = str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
        return "VF-{$year}-{$rand}";
    }
}
