<?php

namespace Conduit\Http\Controllers;

use Conduit\Conduit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Receives Google's OAuth redirect, exchanges the code, and stores the connection
 * for the current owner (the authenticated user id by default, or ?owner=).
 */
class OAuthCallbackController
{
    public function __invoke(Request $request, Conduit $conduit): JsonResponse
    {
        $code = (string) $request->query('code');

        if ($code === '') {
            return response()->json(['error' => 'Missing authorization code.'], 422);
        }

        $owner = (string) ($request->query('owner') ?? optional($request->user())->getAuthIdentifier() ?? 'default');

        $conduit->handleCallback($code, $owner);

        return response()->json(['connected' => true, 'owner' => $owner]);
    }
}
