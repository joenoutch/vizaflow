<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Agency;
use App\Models\Country;
use App\Models\VisaType;
use App\Models\Application;

class UserApplicationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Create / Store
    |--------------------------------------------------------------------------
    */
    public function create(Request $request)
    {
        $agencies = Agency::query()
            ->where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        $countries = Country::query()
            ->orderBy('name_fr', 'asc')
            ->get();

        return view('user.applications.create', [
            'agencies'  => $agencies,
            'countries' => $countries,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'agency_id'    => ['required', 'integer', 'exists:agencies,id'],
            'country_id'   => ['required', 'integer', 'exists:countries,id'],
            'visa_type_id' => ['required', 'integer', 'exists:visa_types,id'],
            'travel_date'  => ['required', 'date', 'after_or_equal:today'],
            'duration'     => ['nullable', 'integer', 'min:1', 'max:365'],
            'purpose'      => ['nullable', 'string', 'max:2000'],
        ]);

        // Cohérence: visa type doit appartenir au pays
        $visaType = VisaType::query()
            ->where('id', $validated['visa_type_id'])
            ->where('country_id', $validated['country_id'])
            ->first();

        if (!$visaType) {
            return back()
                ->withErrors(['visa_type_id' => 'Le type de visa choisi ne correspond pas au pays sélectionné.'])
                ->withInput();
        }

        $count = Application::query()->count() + 1;
        $reference = 'VF-' . strtoupper(substr(md5((string) $user->id), 0, 3)) . '-' . str_pad((string) $count, 4, '0', STR_PAD_LEFT);

        $application = Application::query()->create([
            'user_id'             => $user->id,
            'agency_id'           => $validated['agency_id'],
            'country_id'          => $validated['country_id'],
            'visa_type_id'        => $validated['visa_type_id'],
            'reference'           => $reference,
            'status'              => 'draft',
            'payment_status'      => 'unpaid',
            'progress_percentage' => 0,

            'applicant_full_name' => $user->name ?? 'Client',
            'applicant_phone'     => $user->phone ?? 'N/A',

            'metadata' => [
                'travel_date' => $validated['travel_date'],
                'duration'    => $validated['duration'] ?? null,
                'purpose'     => $validated['purpose'] ?? null,
            ],
        ]);

        // ✅ FIX: on part sur le wizard (TLS-like one page)
        return redirect()
            ->route('user.applications.wizard', ['application' => $application->id, 'step' => 1])
            ->with('success', 'Dossier créé. Commencez le formulaire.');
    }

    /*
    |--------------------------------------------------------------------------
    | Wizard (one-page, multi-step)
    |--------------------------------------------------------------------------
    */
    public function wizard(Application $application)
    {
        $this->authorizeOwner($application);

        return view('user.applications.wizard', [
            'application' => $application,
        ]);
    }

    public function updateWizard(Request $request, Application $application)
    {
        $this->authorizeOwner($application);

        $step = (int) $request->input('current_step', 1);
        $step = max(1, min(5, $step));

        $action = (string) $request->input('action', 'save'); // prev|save|next
        $action = in_array($action, ['prev', 'save', 'next'], true) ? $action : 'save';

        // Prev = navigation pure (pas de validation bloquante)
        if ($action === 'prev') {
            $prev = max(1, $step - 1);

            return redirect()
                ->route('user.applications.wizard', ['application' => $application->id, 'step' => $prev]);
        }

        // Save / Next => valider + sauver l’étape courante
        $this->applyStepUpdate($request, $application, $step);

        // Calcul progression (simple mais efficace)
        $application->progress_percentage = $this->computeProgress($application);
        $application->save();

        $nextStep = $step;

        if ($action === 'next') {
            $nextStep = min(5, $step + 1);
        }

        return redirect()
            ->route('user.applications.wizard', ['application' => $application->id, 'step' => $nextStep])
            ->with('success', 'Données enregistrées.');
    }

    /**
     * WOW++ autosave: reçoit tout le form, mais n’applique que les champs
     * pertinents au step courant (current_step requis).
     */
    public function autosaveWizard(Request $request, Application $application)
    {
        $this->authorizeOwner($application);

        $step = (int) $request->input('current_step', 1);
        $step = max(1, min(5, $step));

        // Autosave = pas de redirection, réponse JSON
        $this->applyStepUpdate($request, $application, $step, true);

        $application->progress_percentage = $this->computeProgress($application);
        $application->save();

        return response()->json([
            'ok' => true,
            'step' => $step,
            'progress' => (int) $application->progress_percentage,
            'saved_at' => now()->toIso8601String(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Internal step save logic
    |--------------------------------------------------------------------------
    */
    private function applyStepUpdate(Request $request, Application $application, int $step, bool $soft = false): void
    {
        // $soft = true => validation plus souple (autosave)
        $rules = match ($step) {
            1 => [
                'applicant_full_name'          => ['required', 'string', 'max:255'],
                'applicant_last_name'          => ['nullable', 'string', 'max:255'],
                'applicant_passport_number'    => ['required', 'string', 'max:50'],
                'applicant_passport_expiry_date' => ['required', 'date'],
                'applicant_email'              => ['nullable', 'email', 'max:255'],
                'applicant_phone'              => ['required', 'string', 'max:40'],
            ],
            2 => [
                'travel_date' => [$soft ? 'nullable' : 'nullable', 'date'],
                'duration'    => ['nullable', 'integer', 'min:1', 'max:365'],
                'purpose'     => ['nullable', 'string', 'max:2000'],
            ],
            default => [],
        };

        $validated = empty($rules) ? [] : $request->validate($rules);

        // Step 1 => colonnes directes
        if ($step === 1) {
            $application->fill($validated);
        }

        // Step 2 => metadata
        if ($step === 2) {
            $meta = is_array($application->metadata) ? $application->metadata : [];

            if (array_key_exists('travel_date', $validated)) {
                $meta['travel_date'] = $validated['travel_date'];
            }
            if (array_key_exists('duration', $validated)) {
                $meta['duration'] = $validated['duration'];
            }
            if (array_key_exists('purpose', $validated)) {
                $meta['purpose'] = $validated['purpose'];
            }

            $application->metadata = $meta;
        }
    }

    private function computeProgress(Application $application): int
    {
        $meta = is_array($application->metadata) ? $application->metadata : [];

        $step1Ok =
            !empty($application->applicant_full_name) &&
            !empty($application->applicant_passport_number) &&
            !empty($application->applicant_passport_expiry_date) &&
            !empty($application->applicant_phone);

        $step2Ok =
            !empty($meta['travel_date'] ?? null) ||
            !empty($meta['purpose'] ?? null) ||
            !empty($meta['duration'] ?? null);

        // Step3/4/5 placeholders => 0 tant que non branchés
        $score = 0;
        $score += $step1Ok ? 1 : 0;
        $score += $step2Ok ? 1 : 0;

        // 2 étapes branchées => 40% max pour l’instant
        return (int) round(($score / 5) * 100);
    }

    private function authorizeOwner(Application $application): void
    {
        if ((int) $application->user_id !== (int) Auth::id()) {
            abort(403);
        }
    }
}