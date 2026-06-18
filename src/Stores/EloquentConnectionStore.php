<?php

namespace Conduit\Stores;

use Conduit\Contracts\ConnectionStore;
use Conduit\Models\GoogleConnection;

/** Default connection store: app database, tokens encrypted at rest. */
class EloquentConnectionStore implements ConnectionStore
{
    public function put(string $owner, array $token): void
    {
        $expiresAt = isset($token['expires_in']) && $token['expires_in']
            ? now()->addSeconds((int) $token['expires_in'])
            : ($token['expires_at'] ?? null);

        $existing = GoogleConnection::where('owner', $owner)->first();

        GoogleConnection::updateOrCreate(
            ['owner' => $owner],
            [
                'access_token' => $token['access_token'] ?? '',
                // Google omits the refresh token on refresh, so keep the stored one.
                'refresh_token' => $token['refresh_token'] ?? $existing?->refresh_token,
                'expires_at' => $expiresAt,
            ],
        );
    }

    public function get(string $owner): ?array
    {
        $connection = GoogleConnection::where('owner', $owner)->first();

        if ($connection === null) {
            return null;
        }

        return [
            'access_token' => $connection->access_token,
            'refresh_token' => $connection->refresh_token,
            'expires_at' => $connection->expires_at,
        ];
    }

    public function forget(string $owner): void
    {
        GoogleConnection::where('owner', $owner)->delete();
    }
}
