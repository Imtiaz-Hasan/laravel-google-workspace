<?php

namespace Conduit\OAuth;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * The OAuth 2.0 handshake for Google, done over plain HTTP so there is no heavy SDK
 * dependency. Builds the authorize URL, exchanges a code for tokens, and refreshes.
 */
class GoogleOAuth
{
    /** @param  array<int, string>  $scopes */
    public function authorizeUrl(string $state = '', array $scopes = []): string
    {
        $scopes = $scopes ?: (array) config('conduit.scopes', []);

        return config('conduit.endpoints.authorize').'?'.http_build_query(array_filter([
            'client_id' => config('conduit.client_id'),
            'redirect_uri' => config('conduit.redirect'),
            'response_type' => 'code',
            'access_type' => 'offline',
            'prompt' => 'consent',
            'scope' => implode(' ', $scopes),
            'state' => $state ?: null,
        ]));
    }

    /** @return array{access_token: string, refresh_token: ?string, expires_in: ?int} */
    public function exchangeCode(string $code): array
    {
        return $this->token([
            'code' => $code,
            'redirect_uri' => config('conduit.redirect'),
            'grant_type' => 'authorization_code',
        ]);
    }

    /** @return array{access_token: string, refresh_token: ?string, expires_in: ?int} */
    public function refresh(string $refreshToken): array
    {
        return $this->token([
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);
    }

    /** @return array{access_token: string, refresh_token: ?string, expires_in: ?int} */
    protected function token(array $payload): array
    {
        $response = Http::asForm()
            ->timeout((int) config('conduit.http.timeout', 30))
            ->post(config('conduit.endpoints.token'), array_merge([
                'client_id' => config('conduit.client_id'),
                'client_secret' => config('conduit.client_secret'),
            ], $payload));

        if (! $response->successful() || ! $response->json('access_token')) {
            throw new RuntimeException('Conduit: Google token request failed.');
        }

        return [
            'access_token' => (string) $response->json('access_token'),
            'refresh_token' => $response->json('refresh_token'),
            'expires_in' => $response->json('expires_in'),
        ];
    }
}
