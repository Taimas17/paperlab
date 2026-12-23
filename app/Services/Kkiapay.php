<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Interroge KKiaPay pour savoir si un paiement a réellement eu lieu.
 */
class Kkiapay
{
    public function estConfigure(): bool
    {
        return filled(config('services.kkiapay.public_key'))
            && filled(config('services.kkiapay.private_key'))
            && filled(config('services.kkiapay.secret'));
    }

    /**
     * Vrai seulement si la transaction est réussie et couvre exactement le montant attendu.
     */
    public function estPayee(string $transactionId, int $montant): bool
    {
        if (! $this->estConfigure()) {
            return false;
        }

        $hote = config('services.kkiapay.sandbox') ? 'https://api-sandbox.kkiapay.me' : 'https://api.kkiapay.me';

        $reponse = rescue(fn () => Http::withHeaders([
            'x-api-key' => config('services.kkiapay.public_key'),
            'x-private-key' => config('services.kkiapay.private_key'),
            'x-secret-key' => config('services.kkiapay.secret'),
        ])->acceptJson()->timeout(15)->post($hote.'/api/v1/transactions/status', [
            'transactionId' => $transactionId,
        ]));

        return $reponse?->successful()
            && $reponse->json('status') === 'SUCCESS'
            && (int) $reponse->json('amount') === $montant;
    }
}
