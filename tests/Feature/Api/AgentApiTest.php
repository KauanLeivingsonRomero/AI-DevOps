<?php

namespace Tests\Feature\Api;

use App\Models\Server;
use App\Models\ServerMetric;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AgentApiTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_agent_can_send_a_heartbeat_with_host_metadata(): void
    {
        $token = 'adv_test-token';
        $server = Server::factory()->create([
            'agent_token_hash' => hash('sha256', $token),
            'hostname' => 'old-hostname',
            'cpu_cores' => 2,
        ]);

        $response = $this->withToken($token)->postJson('/api/agent/heartbeat', [
            'hostname' => 'new-hostname',
            'cpu_cores' => 8,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('server.hostname', 'new-hostname')
            ->assertJsonPath('server.cpu_cores', 8)
            ->assertJsonPath('server.status', 'online');

        $server->refresh();

        $this->assertSame('new-hostname', $server->hostname);
        $this->assertSame(8, $server->cpu_cores);
        $this->assertNotNull($server->last_seen_at);
        $this->assertSame('online', $server->status);
    }

    public function test_agent_can_send_metrics(): void
    {
        $token = 'adv_test-token';
        $server = Server::factory()->create([
            'agent_token_hash' => hash('sha256', $token),
        ]);

        $response = $this->withToken($token)->postJson('/api/agent/metrics', [
            'cpu_percent' => 150,
            'memory_percent' => 64.2,
            'disk_percent' => 52.1,
            'load_1m' => 1.12,
        ]);

        $response->assertOk()->assertJsonPath('status', 'ok');

        $metric = ServerMetric::query()->where('server_id', $server->id)->first();

        $this->assertNotNull($metric);
        $this->assertSame(150.0, $metric->cpu_percent);
        $this->assertSame(64.2, $metric->memory_percent);
        $this->assertSame(52.1, $metric->disk_percent);
    }

    public function test_agent_requests_require_a_valid_token(): void
    {
        $this->postJson('/api/agent/heartbeat')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Agent token is required.');

        $this->withToken('adv_invalid-token')
            ->postJson('/api/agent/heartbeat')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Invalid agent token.');
    }

    public function test_agent_cannot_send_invalid_metrics(): void
    {
        $token = 'adv_test-token';
        Server::factory()->create([
            'agent_token_hash' => hash('sha256', $token),
        ]);

        $this->withToken($token)
            ->postJson('/api/agent/metrics', [
                'cpu_percent' => 37.5,
                'memory_percent' => 101,
                'disk_percent' => 52.1,
                'load_1m' => 1.12,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['memory_percent']);
    }
}
