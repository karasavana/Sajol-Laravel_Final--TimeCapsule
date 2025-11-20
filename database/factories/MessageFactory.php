<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Capsule;

class MessageFactory extends Factory
{
    public function definition(): array
    {
        $snippets = [
            'I hope you are proud of how far you have come since writing this.',
            'Right now I am worried about exams, but I know future me will laugh at this.',
            'Remember the friends you have today and how much they mean to you.',
            'Write down one thing you are grateful for when you open this.',
            'If you are reading this, it means you made it through a big chapter of your life.',
        ];

        return [
            'capsule_id' => Capsule::factory(),
            'sender_name' => $this->faker->firstName(),
            'content' => $this->faker->randomElement($snippets),
        ];
    }
}
