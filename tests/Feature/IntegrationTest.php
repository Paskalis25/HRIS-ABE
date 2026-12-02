<?php

namespace Tests\Feature;

use App\Models\IntegrationConnection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class IntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_credentials_are_encrypted_and_masked(): void
    {
        Cache::flush();
        $user = User::factory()->create();
        Permission::findOrCreate('integrations.manage', 'web');
        $user->givePermissionTo('integrations.manage');

        $this->actingAs($user)
            ->post(route('integrations.store'), [
                'name' => 'Teams Utama',
                'provider' => 'teams',
                'status' => 'active',
                'config' => "scope=chat:read\ntenant=abc",
                'credentials' => 'super-secret-token',
            ])
            ->assertRedirect();

        $connection = IntegrationConnection::firstOrFail();
        $this->assertNotSame('super-secret-token', $connection->getAttributes()['credentials_encrypted']);
        $this->assertSame('super-secret-token', $connection->credentials);
        $this->assertStringNotContainsString('super-token', $connection->maskedCredentials());
        $this->assertStringEndsWith('oken', $connection->maskedCredentials());

        $this->actingAs($user)
            ->get(route('integrations.show', $connection))
            ->assertOk()
            ->assertDontSee('super-secret-token');
    }

    public function test_slack_webhook_verifies_signature_and_rejects_replay(): void
    {
        Cache::flush();
        config(['services.integrations.slack_signing_secret' => 'test-secret']);
        $body = json_encode(['type' => 'url_verification', 'challenge' => 'abc123']);
        $timestamp = (string) time();
        $signature = 'v0='.hash_hmac('sha256', 'v0:'.$timestamp.':'.$body, 'test-secret');

        $this->call('POST', route('webhooks.slack'), [], [], [], [
            'HTTP_X_SLACK_REQUEST_TIMESTAMP' => $timestamp,
            'HTTP_X_SLACK_SIGNATURE' => $signature,
            'CONTENT_TYPE' => 'application/json',
        ], $body)->assertStatus(200);

        $response = $this->call('POST', route('webhooks.slack'), [], [], [], [
            'HTTP_X_SLACK_REQUEST_TIMESTAMP' => $timestamp,
            'HTTP_X_SLACK_SIGNATURE' => $signature,
            'CONTENT_TYPE' => 'application/json',
        ], $body);
        $response->assertStatus(409);
    }

    public function test_invalid_webhook_signature_is_rejected(): void
    {
        Cache::flush();
        config(['services.integrations.slack_signing_secret' => 'test-secret']);
        $body = json_encode(['type' => 'event_callback']);

        $this->call('POST', route('webhooks.slack'), [], [], [], [
            'HTTP_X_SLACK_REQUEST_TIMESTAMP' => (string) time(),
            'HTTP_X_SLACK_SIGNATURE' => 'v0=invalid',
            'CONTENT_TYPE' => 'application/json',
        ], $body)->assertStatus(401);
    }
}
