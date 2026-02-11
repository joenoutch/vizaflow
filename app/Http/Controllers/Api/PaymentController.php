<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Payment;
use App\Services\ActivityLogger;
use App\Services\Payments\MobileMoneyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    /**
     * Initie un paiement Mobile Money pour un dossier donné.
     *
     * Route : POST /api/applications/{application}/payments/initiate
     */
    public function initiateMobileMoney(
        Request $request,
        Application $application,
        MobileMoneyService $mobileMoneyService
    ) {
        $user = $request->user();

        // Sécurité multi-agences : un agent ne peut pas initier un paiement
        // pour un dossier hors de son agence.
        if ($application->agency_id !== $user->agency_id) {
            return response()->json([
                'message' => 'Accès interdit à ce dossier.',
            ], Response::HTTP_FORBIDDEN);
        }

        // Validation des données envoyées par Flutter
        $validator = Validator::make($request->all(), [
            'provider'       => ['required', 'in:mtn_momo,orange_money'],
            'amount'         => ['nullable', 'numeric', 'min:0.1'],
            'currency'       => ['nullable', 'string', 'size:3'],
            'customer_phone' => ['required', 'string', 'max:30'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Données de paiement invalides.',
                'errors'  => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $data = $validator->validated();

        $amount   = $data['amount'] ?? $application->total_amount;
        $currency = $data['currency'] ?? $application->currency ?? 'XAF';

        if ($amount === null || $amount <= 0) {
            return response()->json([
                'message' => 'Montant de paiement introuvable ou invalide.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // Création du paiement en base (statut "pending")
        $payment = new Payment();
        $payment->agency_id          = $application->agency_id;
        $payment->application_id     = $application->id;
        $payment->provider           = $data['provider'];
        $payment->status             = Payment::STATUS_PENDING;
        $payment->amount             = $amount;
        $payment->currency           = $currency;
        $payment->internal_reference = 'PAY-' . strtoupper(Str::random(10));
        $payment->external_reference = null;
        $payment->provider_payload   = null;
        $payment->paid_at            = null;
        $payment->save();

        // Appel du service "prêt pour gateway"
        $gatewayResponse = $mobileMoneyService->initiate(
            payment: $payment,
            customerPhone: $data['customer_phone']
        );

        // Ici on pourrait déjà persister certains éléments de réponse
        if (isset($gatewayResponse['operator_reference'])) {
            $payment->external_reference = $gatewayResponse['operator_reference'];
            $payment->save();
        }

        ActivityLogger::log(
            action: 'payment.initiated_mobile_money',
            target: $payment,
            changes: [
                'application_id' => $application->id,
                'provider'       => $payment->provider,
                'amount'         => $payment->amount,
                'currency'       => $payment->currency,
            ]
        );

        // Mise à jour éventuelle de l’application (statut paiement en attente)
        if ($application->payment_status !== 'paid') {
            $application->payment_status = 'pending';
            $application->save();
        }

        return response()->json([
            'message'  => 'Paiement Mobile Money initié.',
            'payment'  => [
                'id'                 => $payment->id,
                'internal_reference' => $payment->internal_reference,
                'external_reference' => $payment->external_reference,
                'status'             => $payment->status,
                'amount'             => $payment->amount,
                'currency'           => $payment->currency,
                'provider'           => $payment->provider,
            ],
            'gateway' => $gatewayResponse,
        ], Response::HTTP_CREATED);
    }
}
