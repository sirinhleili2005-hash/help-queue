<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'topic_id' => Topic::inRandomOrder()->value('id'),
            'description' => fake()->sentence(),
        ];
    }
}
