<?php

namespace Database\Factories;

use App\Models\Request;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class RequestFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Request::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'request_code' => fake()->text(255),
            'title' => fake()->sentence(10),
            'description' => fake()->sentence(15),
            'venue' => fake()->text(255),
            'event_date' => fake()->dateTime(),
            'event_time' => fake()->time(),
            'status' => fake()->word(),
            'schedule_date' => fake()->dateTime(),
            'remarks' => fake()->text(),
            'supervised_by' => \App\Models\User::factory(),
            'approved_by' => \App\Models\User::factory(),
            'supervised_by' => \App\Models\User::factory(),
        ];
    }
}
