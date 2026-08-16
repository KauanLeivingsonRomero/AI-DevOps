<?php

namespace Database\Factories;

use App\Models\Server;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Server>
 */
class ServerFactory extends Factory
{
    protected $model = Server::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->unique()->company(),
            'hostname' => fake()->domainWord(),
            'ip_address' => fake()->ipv4(),
            'cpu_cores' => fake()->numberBetween(1, 64),
            'agent_token_hash' => hash('sha256', 'adv_'.fake()->uuid()),
            'status' => 'pending',
        ];
    }
}
