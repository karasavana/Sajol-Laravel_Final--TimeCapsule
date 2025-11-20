<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CapsuleFactory extends Factory
{
    public function definition(): array
    {
        $titles = [
            'Letter to Myself on Graduation Day',
            'Open on My 21st Birthday',
            'First Year of College Memories',
            'Goals for the Next 5 Years',
            'Message to My Future Family',
            'Last Semester Reflection',
        ];

        $descriptions = [
            'A note capturing what I hope life looks like after I finish school.',
            'Thoughts, fears, and hopes from before a big life milestone.',
            'Small stories from this year that I do not want to forget.',
            'A list of goals and promises I want future-me to check on.',
            'Memories from this season that I want to read again years from now.',
        ];

        return [
            'user_id' => 1,
            'title' => $this->faker->randomElement($titles),
            'description' => $this->faker->randomElement($descriptions),
            'open_date' => $this->faker->dateTimeBetween('+1 month', '+3 years')->format('Y-m-d'),
        ];
    }
}
