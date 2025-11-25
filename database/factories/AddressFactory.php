<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Address;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'   => User::factory(),
            'country'   => $this->faker->country(),
            'city'      => $this->faker->city(),
            'post_code' => $this->faker->postcode(),
            'street'    => $this->faker->streetAddress(),
            'created_at'=> now(),
            'updated_at'=> now(),
        ];
    }

    /**
     * Associate address with a specific user
     */
    public function forUser(int $userId): static
    {
        return $this->state(fn(array $attributes) => ['user_id' => $userId]);
    }
}
