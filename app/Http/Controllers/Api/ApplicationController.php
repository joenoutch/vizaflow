<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Country;
use App\Models\VisaType;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ApplicationController extends Controller
{
    /**
     * Liste paginée des dossiers pour l’agence de l’utilisateur connecté.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Application::query()
            ->with(['country', 'visaType'])
            ->where('agency_id', $user->agency_id);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', '%' . $search . '%')
                    ->orWhere('applicant_full_name', 'like', '%' . $search . '%');
            });
        }

        $applications = $query
            ->orderByDesc('created_at')
            ->paginate(15);

        return response()->json($applications);
    }

    /**
     * Détails d’un dossier.
     */
    public function show(Request $request, Application $application)
    {
        $user = $request->user();

        if ($application->agency_id !== $user->agency_id) {
            return response()->json([
                'message' => 'Accès interdit à ce dossier.',
            ], Response::HTTP_FORBIDDEN);
        }

        $application->load(['country', 'visaType', 'agent']);

        return response()->json([
            'id'                     => $application->id,
            'reference'              => $application->reference,
            'status'                 => $application->status,
            'payment_status'         => $application->payment_status,
            'country'                => [
                'id'   => $application->country->id,
                'code' => $application->country->code,
                'name' => $application->country->name,
            ],
            'visa_type'              => [
                'id'   => $application->visaType->id,
                'code' => $application->visaType->code,
                'name' => $application->visaType->name,
            ],
            'applicant_full_name'    => $application->applicant_full_name,
            'applicant_passport'     => [
                'number'       => $application->applicant_passport_number,
                'expiry_date'  => optional($application->applicant_passport_expiry_date)->toDateString(),
            ],
            'applicant_contact'      => [
                'email'  => $application->applicant_email,
                'phone'  => $application->applicant_phone,
            ],
            'travel'                 => [
                'date'          => optional($application->travel_date)->toDateString(),
                'stay_duration' => $application->stay_duration_days,
            ],
            'total_amount'           => $application->total_amount,
            'currency'               => $application->currency,
            'internal_notes'         => $application->internal_notes,
            'created_at'             => $application->created_at->toIso8601String(),
            'updated_at'             => $application->updated_at->toIso8601String(),
        ]);
    }

    /**
     * Création d’un nouveau dossier via l’API (Flutter).
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'country_id'                     => ['required', 'exists:countries,id'],
            'visa_type_id'                   => ['required', 'exists:visa_types,id'],
            'applicant_full_name'            => ['required', 'string', 'max:255'],
            'applicant_passport_number'      => ['nullable', 'string', 'max:50'],
            'applicant_passport_expiry_date' => ['nullable', 'date'],
            'applicant_email'                => ['nullable', 'email', 'max:255'],
            'applicant_phone'                => ['nullable', 'string', 'max:50'],
            'travel_date'                    => ['nullable', 'date'],
            'stay_duration_days'             => ['nullable', 'integer', 'min:1'],
            'total_amount'                   => ['nullable', 'numeric', 'min:0'],
            'currency'                       => ['nullable', 'string', 'size:3'],
            'reference'                      => ['nullable', 'string', 'max:255'],
            'metadata'                       => ['nullable', 'array'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Données invalides.',
                'errors'  => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $data = $validator->validated();

        // Vérification basique de cohérence pays/type de visa
        $visaType = VisaType::find($data['visa_type_id']);
        if ($visaType === null || $visaType->country_id !== (int) $data['country_id']) {
            return response()->json([
                'message' => 'Incompatibilité pays / type de visa.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $application = new Application();
        $application->agency_id                      = $user->agency_id;
        $application->user_id                        = $user->id;
        $application->country_id                     = $data['country_id'];
        $application->visa_type_id                   = $data['visa_type_id'];
        $application->applicant_full_name            = $data['applicant_full_name'];
        $application->applicant_passport_number      = $data['applicant_passport_number'] ?? null;
        $application->applicant_passport_expiry_date = $data['applicant_passport_expiry_date'] ?? null;
        $application->applicant_email                = $data['applicant_email'] ?? null;
        $application->applicant_phone                = $data['applicant_phone'] ?? null;
        $application->travel_date                    = $data['travel_date'] ?? null;
        $application->stay_duration_days             = $data['stay_duration_days'] ?? null;

        $application->total_amount = $data['total_amount'] ?? null;
        $application->currency     = $data['currency'] ?? 'XAF';

        $application->status         = Application::STATUS_SUBMITTED;
        $application->payment_status = 'unpaid';

        $application->reference = $data['reference'] ?? ('VF-' . strtoupper(Str::random(8)));

        if (array_key_exists('metadata', $data)) {
            $application->metadata = $data['metadata'];
        }

        $application->internal_notes = null;

        $application->save();

        ActivityLogger::log(
            action: 'application.created_api',
            target: $application,
            changes: ['created' => $application->toArray()]
        );

        return response()->json([
            'message'     => 'Dossier créé avec succès.',
            'application' => [
                'id'        => $application->id,
                'reference' => $application->reference,
                'status'    => $application->status,
            ],
        ], Response::HTTP_CREATED);
    }
}
