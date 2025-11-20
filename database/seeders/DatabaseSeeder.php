<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Capsule;
use App\Models\Message;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Capsule::factory(5)
            ->has(Message::factory()->count(3))
            ->create();
    }
}
