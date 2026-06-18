<?php

namespace Conduit\Clients;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Thin client for the Google Drive REST API, bound to one access token. */
class DriveClient
{
    public function __construct(protected string $accessToken) {}

    /**
     * Create a folder, optionally inside a parent folder.
     *
     * @return array<string, mixed> the created file resource
     */
    public function createFolder(string $name, ?string $parentId = null): array
    {
        $payload = ['name' => $name, 'mimeType' => 'application/vnd.google-apps.folder'];
        if ($parentId !== null) {
            $payload['parents'] = [$parentId];
        }

        return $this->post('/files', $payload);
    }

    /**
     * List files, optionally filtered by a Drive query string.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listFiles(?string $query = null): array
    {
        $base = config('conduit.endpoints.drive');

        $response = Http::withToken($this->accessToken)
            ->get("{$base}/files", array_filter(['q' => $query]));

        if (! $response->successful()) {
            throw new RuntimeException('Conduit: Drive list failed with status '.$response->status().'.');
        }

        return (array) $response->json('files', []);
    }

    protected function post(string $path, array $payload): array
    {
        $base = config('conduit.endpoints.drive');

        $response = Http::withToken($this->accessToken)->post($base.$path, $payload);

        if (! $response->successful()) {
            throw new RuntimeException("Conduit: Drive request to [{$path}] failed with status ".$response->status().'.');
        }

        return (array) $response->json();
    }
}
