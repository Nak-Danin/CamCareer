<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Career;
use App\Models\CareerSeeker;
use App\Models\Interview;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(InterviewStageSeeder::class);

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

                Interview::factory()->create([
                    'application_id' => $application->id,
                ]);
            }
        });
    }
}
