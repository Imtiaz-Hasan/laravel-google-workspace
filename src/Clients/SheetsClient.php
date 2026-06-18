<?php

namespace Conduit\Clients;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Thin client for the Google Sheets REST API, bound to one access token. */
class SheetsClient
{
    public function __construct(protected string $accessToken) {}

    /**
     * Append a row of values to a sheet.
     *
     * @param  array<int, mixed>  $values
     * @return array<string, mixed>
     */
    public function appendRow(string $spreadsheetId, string $range, array $values): array
    {
        $base = config('conduit.endpoints.sheets');
        $url = "{$base}/spreadsheets/{$spreadsheetId}/values/{$range}:append";

        $response = Http::withToken($this->accessToken)
            ->post($url.'?valueInputOption=RAW', ['values' => [$values]]);

        return $this->result($response, 'append row');
    }

    /**
     * Read a range of values.
     *
     * @return array<int, array<int, mixed>>
     */
    public function read(string $spreadsheetId, string $range): array
    {
        $base = config('conduit.endpoints.sheets');

        $response = Http::withToken($this->accessToken)
            ->get("{$base}/spreadsheets/{$spreadsheetId}/values/{$range}");

        return $this->result($response, 'read range')['values'] ?? [];
    }

    protected function result($response, string $action): array
    {
        if (! $response->successful()) {
            throw new RuntimeException("Conduit: Sheets {$action} failed with status ".$response->status().'.');
        }

        return (array) $response->json();
    }
}
