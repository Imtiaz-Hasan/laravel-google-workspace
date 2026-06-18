<?php

namespace Conduit\Clients;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Thin client for the Google Docs REST API, bound to one access token. */
class DocsClient
{
    public function __construct(protected string $accessToken) {}

    /**
     * Create a document with the given title.
     *
     * @return array<string, mixed> the created document (includes documentId)
     */
    public function create(string $title): array
    {
        $base = config('conduit.endpoints.docs');

        $response = Http::withToken($this->accessToken)->post("{$base}/documents", ['title' => $title]);

        if (! $response->successful()) {
            throw new RuntimeException('Conduit: Docs create failed with status '.$response->status().'.');
        }

        return (array) $response->json();
    }
}
