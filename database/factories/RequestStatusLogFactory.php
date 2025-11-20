<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use App\Models\RequestStatusLog;
use Illuminate\Database\Eloquent\Factories\Factory;

class RequestStatusLogFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = RequestStatusLog::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'old_status' => fake()->text(255),
            'new_status' => fake()->text(255),
            'remarks' => fake()->text(255),
            'request_id' => \App\Models\Request::factory(),
            'changed_by' => \App\Models\User::factory(),
        ];
    }
}
