<?php

namespace Conduit\Tests;

use Conduit\OAuth\GoogleOAuth;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleOAuthTest extends TestCase
{
    public function test_authorize_url_includes_client_redirect_and_scopes(): void
    {
        $url = (new GoogleOAuth)->authorizeUrl('state-1', ['https://www.googleapis.com/auth/drive.file']);

        $this->assertStringContainsString('client_id=cid', $url);
        $this->assertStringContainsString('state=state-1', $url);
        $this->assertStringContainsString('access_type=offline', $url);
        $this->assertStringContainsString('drive.file', $url);
    }

    public function test_exchange_code_returns_tokens(): void
    {
        Http::fake(['*' => Http::response(['access_token' => 'at', 'refresh_token' => 'rt', 'expires_in' => 3600])]);

        $token = (new GoogleOAuth)->exchangeCode('the-code');

        $this->assertSame('at', $token['access_token']);
        $this->assertSame('rt', $token['refresh_token']);
        $this->assertSame(3600, $token['expires_in']);
    }

    public function test_exchange_code_throws_on_failure(): void
    {
        Http::fake(['*' => Http::response([], 400)]);

        $this->expectException(RuntimeException::class);

        (new GoogleOAuth)->exchangeCode('bad');
    }
}
