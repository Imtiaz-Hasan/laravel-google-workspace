# Laravel Google Workspace (Conduit)

A Laravel bridge to Google Drive, Docs, and Sheets with OAuth connection storage.

Conduit handles the Google OAuth handshake, stores the connection per owner (a user, a team, however you scope
it), and hands back small API clients bound to a fresh access token. It talks to Google's REST APIs directly,
so there is no heavy SDK to pull in, and it refreshes expired tokens for you.

## Requirements

- PHP 8.2 or 8.3
- Laravel 11 or 12

## Install

```bash
composer require yourvendor/laravel-google-workspace
php artisan vendor:publish --tag=conduit-migrations
php artisan migrate
```

Set your Google OAuth credentials (see `.env.example`):

```
CONDUIT_GOOGLE_CLIENT_ID=...
CONDUIT_GOOGLE_CLIENT_SECRET=...
CONDUIT_GOOGLE_REDIRECT=https://your-app.test/conduit/callback
```

## Connecting

```php
use Conduit\Facades\Conduit;

return redirect(Conduit::authorizeUrl(state: csrf_token()));

// On the redirect back:
Conduit::handleCallback($request->query('code'), owner: 'team:'.$team->id);
```

Or enable the built-in callback route with `CONDUIT_CALLBACK_ENABLED=true` and point your Google redirect at
`/{prefix}/callback`.

## Using the APIs

```php
// Sheets
Conduit::sheets('team:1')->appendRow($spreadsheetId, 'Sheet1!A1', ['2026-06-16', 'Launch', 42]);
$rows = Conduit::sheets('team:1')->read($spreadsheetId, 'Sheet1!A1:C10');

// Docs
$doc = Conduit::docs('team:1')->create('Launch notes');

// Drive
$folder = Conduit::drive('team:1')->createFolder('Reports');
$files = Conduit::drive('team:1')->listFiles("name contains 'Report'");
```

Each accessor resolves the stored token for that owner, refreshing it first if it has expired.

## Connection storage

Connections are stored in the app database and encrypted at rest by the default store. To keep them elsewhere,
implement `Conduit\Contracts\ConnectionStore` and bind it.

## Scopes

The default scopes cover Drive (file), Sheets, and Docs. Adjust `config('conduit.scopes')` or pass scopes to
`authorizeUrl()` for the APIs you use.

## Configuration

`config/conduit.php` covers the OAuth credentials, scopes, endpoint URLs (overridable for testing or proxies),
and the callback route. Every secret reads from the environment.

## Testing

```bash
composer install
vendor/bin/phpunit
```

## License

MIT. See [LICENSE](LICENSE).
