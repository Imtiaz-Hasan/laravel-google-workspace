<?php

namespace Conduit\Contracts;

/**
 * Stores a Google OAuth connection per owner (a user id, team key, or however you
 * scope connections). The default store uses the app database and encrypts tokens.
 */
interface ConnectionStore
{
    /** @param  array<string, mixed>  $token */
    public function put(string $owner, array $token): void;

    /** @return array<string, mixed>|null */
    public function get(string $owner): ?array;

    public function forget(string $owner): void;
}
