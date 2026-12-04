<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Topic::factory()->create(['name' => 'Git']);
        Topic::factory()->create(['name' => 'Laravel']);
        Topic::factory()->create(['name' => 'Blade']);
        Topic::factory()->create(['name' => 'Database']);
        Topic::factory()->create(['name' => 'Setup']);

        Ticket::factory(8)->create();
    }
}
