<?php

namespace Conduit\Tests;

use Conduit\Facades\Conduit;
use Conduit\Models\GoogleConnection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ConduitTest extends TestCase
{
    public function test_handle_callback_stores_an_encrypted_connection(): void
    {
        Http::fake(['*/token' => Http::response(['access_token' => 'at', 'refresh_token' => 'rt', 'expires_in' => 3600])]);

        Conduit::handleCallback('code', 'user:1');

        $this->assertTrue(Conduit::isConnected('user:1'));
        $row = GoogleConnection::where('owner', 'user:1')->first();
        $this->assertSame('at', $row->access_token);
        $this->assertNotSame('at', $row->getRawOriginal('access_token'));
    }

    public function test_it_refreshes_an_expired_token(): void
    {
        // Seed an expired connection with a refresh token.
        GoogleConnection::create([
            'owner' => 'user:2',
            'access_token' => 'old',
            'refresh_token' => 'rt',
            'expires_at' => Carbon::now()->subMinute(),
        ]);

        Http::fake(['*/token' => Http::response(['access_token' => 'new-at', 'expires_in' => 3600])]);

        $token = Conduit::accessToken('user:2');

        $this->assertSame('new-at', $token);
        // The refresh token is preserved even though Google omitted it.
        $this->assertSame('rt', GoogleConnection::where('owner', 'user:2')->first()->refresh_token);
    }

    public function test_access_token_without_connection_throws(): void
    {
        $this->expectException(RuntimeException::class);

        Conduit::accessToken('nobody');
    }

    public function test_sheets_client_appends_a_row(): void
    {
        Http::fake([
            '*/token' => Http::response(['access_token' => 'at', 'expires_in' => 3600]),
            '*/values/Sheet1*' => Http::response(['updates' => ['updatedRows' => 1]]),
        ]);

        Conduit::handleCallback('code', 'team:9');
        $result = Conduit::sheets('team:9')->appendRow('SPREAD', 'Sheet1!A1', ['a', 'b']);

        $this->assertSame(1, $result['updates']['updatedRows']);
        Http::assertSent(fn ($r) => str_contains($r->url(), 'Sheet1') && $r->hasHeader('Authorization', 'Bearer at'));
    }

    public function test_docs_client_creates_a_document(): void
    {
        Http::fake([
            '*/token' => Http::response(['access_token' => 'at', 'expires_in' => 3600]),
            '*/documents' => Http::response(['documentId' => 'doc_1', 'title' => 'Notes']),
        ]);

        Conduit::handleCallback('code', 'team:9');
        $doc = Conduit::docs('team:9')->create('Notes');

        $this->assertSame('doc_1', $doc['documentId']);
    }

    public function test_the_callback_route_connects(): void
    {
        Http::fake(['*/token' => Http::response(['access_token' => 'at', 'expires_in' => 3600])]);

        $this->getJson('conduit/callback?code=abc&owner=user:5')
            ->assertOk()
            ->assertJsonPath('connected', true);

        $this->assertTrue(Conduit::isConnected('user:5'));
    }
}
