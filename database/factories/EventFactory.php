<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Event;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'=>1,
            'title'=>fake()->sentence(3),
            'slug'=>fake()->slug(),
            'description'=>fake()->paragraph(),
            'date_start'=>fake()->dateTimeBetween('+1 days', '+1 month'),
            'date_end'=>fake()->dateTimeBetween('+1 month', '+2 months'),
            'location'=>fake()->address(),
            'cover_image'=>null,
            'is_public'=>fake()->boolean(),
            'max_participants'=>fake()->numberBetween(10,100),
            'max_guests_per_registration'=>fake()->numberBetween(0,5),  

        ];
    }
}
