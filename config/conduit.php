<?php

return [

    /*
    |--------------------------------------------------------------------------
    | OAuth credentials
    |--------------------------------------------------------------------------
    */
    'client_id' => env('CONDUIT_GOOGLE_CLIENT_ID'),
    'client_secret' => env('CONDUIT_GOOGLE_CLIENT_SECRET'),
    'redirect' => env('CONDUIT_GOOGLE_REDIRECT'),

    'scopes' => [
        'https://www.googleapis.com/auth/drive.file',
        'https://www.googleapis.com/auth/spreadsheets',
        'https://www.googleapis.com/auth/documents',
    ],

    /*
    |--------------------------------------------------------------------------
    | Endpoints
    |--------------------------------------------------------------------------
    | Overridable so tests and self-hosted proxies can point elsewhere.
    */
    'endpoints' => [
        'authorize' => env('CONDUIT_AUTHORIZE_URL', 'https://accounts.google.com/o/oauth2/v2/auth'),
        'token' => env('CONDUIT_TOKEN_URL', 'https://oauth2.googleapis.com/token'),
        'drive' => env('CONDUIT_DRIVE_BASE', 'https://www.googleapis.com/drive/v3'),
        'sheets' => env('CONDUIT_SHEETS_BASE', 'https://sheets.googleapis.com/v4'),
        'docs' => env('CONDUIT_DOCS_BASE', 'https://docs.googleapis.com/v1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Callback route
    |--------------------------------------------------------------------------
    */
    'callback' => [
        'enabled' => (bool) env('CONDUIT_CALLBACK_ENABLED', false),
        'prefix' => env('CONDUIT_CALLBACK_PREFIX', 'conduit'),
        'middleware' => ['web'],
    ],

    'http' => [
        'timeout' => (int) env('CONDUIT_HTTP_TIMEOUT', 30),
    ],

];
