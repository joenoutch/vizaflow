<?php

namespace App\Services\Payments;

use App\Models\Payment;

class MobileMoneyService
{
    /**
     * Prépare l’appel au gateway Mobile Money.
     *
     * Pour le moment, cette méthode est un “stub” que l’on pourra
     * remplacer par l’intégration réelle MTN / Orange.
     *
     * Retourne typiquement :
     * - payment_reference opérateur
     * - éventuelle URL de redirection / deeplink
     */
    public function initiate(Payment $payment, string $customerPhone): array
    {
        // TODO: intégrer ici MTN / Orange / autre gateway
        // Pour l’instant on simule une réponse “prête à consommer” côté Flutter.

        $fakeOperatorReference = 'MM-' . $payment->internal_reference;

        return [
            'operator_reference' => $fakeOperatorReference,
            'status'             => 'pending',
            'message'            => 'Paiement Mobile Money en attente de confirmation.',
            'redirect_url'       => null, // ou URL de redirection si nécessaire
        ];
    }
}
