<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class Turnstile
{
    public function verify(?string $token, ?string $remoteIp = null): bool
    {
        $secret = config('services.turnstile.secret');
        if (! $token || ! $secret) {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(10)->post(
                config('services.turnstile.verify_url'),
                array_filter([
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $remoteIp,
                ], fn ($value) => $value !== null && $value !== '')
            );

            return $response->successful() && $response->json('success') === true;
        } catch (Throwable $error) {
            report($error);

            return false;
        }
    }
}
