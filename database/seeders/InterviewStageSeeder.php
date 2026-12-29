<?php

namespace Database\Seeders;

use App\Models\InterviewStage;
use Illuminate\Database\Seeder;

class InterviewStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        InterviewStage::factory()->createMany([
            [
                'stage_name' => 'HR Interview',
                'description' => 'A stage where candidates are evaluated on their cultural fit, communication skills, and overall suitability for the organization.',
            ],
            [
                'stage_name' => 'Technical Interview',
                'description' => 'A stage where candidates are assessed on their technical skills and problem-solving abilities.',
            ],
            [
                'stage_name' => 'Final Interview',
                'description' => 'The last stage of the interview process, where final decisions are made regarding the candidate\'s suitability for the role.',
            ],
        ]);
    }
}
