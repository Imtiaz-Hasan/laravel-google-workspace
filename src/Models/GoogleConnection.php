<?php

namespace Conduit\Models;

use Illuminate\Database\Eloquent\Model;

/** A stored Google OAuth connection. Token values are encrypted at rest. */
class GoogleConnection extends Model
{
    protected $table = 'conduit_connections';

    protected $fillable = ['owner', 'access_token', 'refresh_token', 'expires_at'];

    protected $casts = [
        'access_token' => 'encrypted',
        'refresh_token' => 'encrypted',
        'expires_at' => 'datetime',
    ];
}
