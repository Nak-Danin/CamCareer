<?php

namespace Database\Factories;

use App\Models\InterviewStage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InterviewStage>
 */
class InterviewStageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'stage_name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
        ];
    }
}
