<?php

namespace Database\Factories;

use App\Models\RequestItem;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class RequestItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = RequestItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_name' => fake()->text(255),
            'quantity' => fake()->randomNumber(),
            'remarks' => fake()->text(255),
            'status' => fake()->word(),
            'request_id' => \App\Models\Request::factory(),
        ];
    }
}
