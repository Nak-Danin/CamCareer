<?php

namespace Database\Factories;

use App\Models\Interview;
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
            'interview_id' => Interview::factory(),
            'stage_name' => fake()->randomElement(['Initial screening', 'Technical interview', 'Final interview']),
            'stage_order' => 1,
        ];
    }
}
