<?php

namespace App\Services\Payments;

use RuntimeException;

/**
 * Names of the environment variables Paymob needs before a payment can start.
 * Values are never exposed; only the missing variable names are reported so
 * the demo page and API can show a clear setup-required state.
 */
class PaymobConfiguration
{
    /** @return string[] missing environment variable names */
    public static function missingFor(?string $paymentMethod = null): array
    {
        $required = [
            'PAYMOB_API_KEY' => config('services.paymob.api_key'),
            'PAYMOB_HMAC_SECRET' => config('services.paymob.hmac_secret'),
        ];

        if ($paymentMethod === null || $paymentMethod === 'card') {
            $required['PAYMOB_CARD_INTEGRATION_ID'] = config('services.paymob.card_integration_id');
            $required['PAYMOB_CARD_IFRAME_ID'] = config('services.paymob.card_iframe_id');
        }

        if ($paymentMethod === null || $paymentMethod === 'wallet') {
            $required['PAYMOB_WALLET_INTEGRATION_ID'] = config('services.paymob.wallet_integration_id');
        }

        return array_keys(array_filter($required, fn ($value) => $value === null || $value === ''));
    }

    public static function ensureConfigured(string $paymentMethod): void
    {
        $missing = self::missingFor($paymentMethod);

        if ($missing !== []) {
            throw new RuntimeException(
                'Paymob is not configured yet. Missing environment variables: ' . implode(', ', $missing)
            );
        }
    }
}
