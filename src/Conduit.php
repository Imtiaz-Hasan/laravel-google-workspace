<?php

namespace Conduit;

use Conduit\Clients\DocsClient;
use Conduit\Clients\DriveClient;
use Conduit\Clients\SheetsClient;
use Conduit\Contracts\ConnectionStore;
use Conduit\OAuth\GoogleOAuth;
use RuntimeException;

/**
 * The entry point: connect a Google account via OAuth, store the connection per
 * owner, and hand back API clients bound to a fresh access token. Tokens are
 * refreshed automatically when they expire.
 */
class Conduit
{
    public function __construct(
        protected GoogleOAuth $oauth,
        protected ConnectionStore $store,
    ) {}

    /** @param  array<int, string>  $scopes */
    public function authorizeUrl(string $state = '', array $scopes = []): string
    {
        return $this->oauth->authorizeUrl($state, $scopes);
    }

    /**
     * Finish the handshake: exchange the code and store the connection for $owner.
     *
     * @return array<string, mixed>
     */
    public function handleCallback(string $code, string $owner): array
    {
        $token = $this->oauth->exchangeCode($code);
        $this->store->put($owner, $token);

        return $token;
    }

    public function isConnected(string $owner): bool
    {
        return $this->store->get($owner) !== null;
    }

    public function disconnect(string $owner): void
    {
        $this->store->forget($owner);
    }

    public function sheets(string $owner): SheetsClient
    {
        return new SheetsClient($this->accessToken($owner));
    }

    public function docs(string $owner): DocsClient
    {
        return new DocsClient($this->accessToken($owner));
    }

    public function drive(string $owner): DriveClient
    {
        return new DriveClient($this->accessToken($owner));
    }

    /** Load the access token for an owner, refreshing it first when it has expired. */
    public function accessToken(string $owner): string
    {
        $token = $this->store->get($owner);

        if ($token === null) {
            throw new RuntimeException("Conduit: no Google connection for owner [{$owner}].");
        }

        $expired = ! empty($token['expires_at']) && now()->greaterThanOrEqualTo($token['expires_at']);

        if ($expired && ! empty($token['refresh_token'])) {
            $refreshed = $this->oauth->refresh($token['refresh_token']);
            $this->store->put($owner, $refreshed);
            $token = $this->store->get($owner);
        }

        return (string) $token['access_token'];
    }
}
