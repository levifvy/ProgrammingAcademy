<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Player;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Player>
 */
class PlayerFactory extends Factory
{

    protected $model = Player::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'last_name' => $this->faker->lastName,
            'age' => $this->faker->numberBetween(18, 40),
            'image' => null,
            'position' => 'student',
            'nif' => $this->faker->unique()->randomNumber(8),
            'team_id' => function () {
                return \App\Models\Team::factory()->create()->id;
            },
        ];
    }
}
