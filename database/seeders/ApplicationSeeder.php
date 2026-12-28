<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Career;
use App\Models\CareerSeeker;
use App\Models\Interview;
use App\Models\InterviewStage;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $seekers = CareerSeeker::all();

        Career::all()->each(function (Career $career) use ($seekers): void {
            $careerSeekers = $seekers->shuffle()->take(min(rand(2, 5), $seekers->count()));

            foreach ($careerSeekers as $seeker) {
                $application = Application::factory()->create([
                    'career_id' => $career->career_id,
                    'seeker_id' => $seeker->seeker_id,
                ]);

                if ($application->status !== 'interview') {
                    continue;
                }

                $interview = Interview::factory()->create([
                    'application_id' => $application->id,
                ]);

                InterviewStage::factory()
                    ->count(3)
                    ->sequence(
                        ['stage_name' => 'Initial screening', 'stage_order' => 1],
                        ['stage_name' => 'Technical interview', 'stage_order' => 2],
                        ['stage_name' => 'Final interview', 'stage_order' => 3],
                    )
                    ->create(['interview_id' => $interview->interview_id]);
            }
        });
    }
}
