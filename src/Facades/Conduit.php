<?php

namespace Conduit\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string authorizeUrl(string $state = '', array $scopes = [])
 * @method static array handleCallback(string $code, string $owner)
 * @method static bool isConnected(string $owner)
 * @method static void disconnect(string $owner)
 * @method static \Conduit\Clients\SheetsClient sheets(string $owner)
 * @method static \Conduit\Clients\DocsClient docs(string $owner)
 * @method static \Conduit\Clients\DriveClient drive(string $owner)
 * @method static string accessToken(string $owner)
 *
 * @see \Conduit\Conduit
 */
class Conduit extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Conduit\Conduit::class;
    }
}
