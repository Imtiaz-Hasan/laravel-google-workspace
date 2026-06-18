<?php

use Conduit\Http\Controllers\OAuthCallbackController;
use Illuminate\Support\Facades\Route;

// GET {prefix}/callback completes the Google OAuth handshake. Loaded by the service
// provider only when conduit.callback.enabled is true.
Route::get('/callback', OAuthCallbackController::class)->name('conduit.callback');
