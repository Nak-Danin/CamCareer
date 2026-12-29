<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Career;
use App\Models\CareerSeeker;
use App\Models\Company;
use App\Models\Interview;
use App\Models\User;
use App\Notifications\InterviewStatusUpdated;
use App\Notifications\NewApplicationReceived;
use App\Notifications\OfferResponsed;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ApplicationOfferResponseTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeker_can_accept_an_offer_and_employer_is_notified(): void
    {
        [$user, $application, $company] = $this->createOfferedApplication();

        $this->actingAs($user)
            ->patch(route('seeker.applications.accept_offer', $application))
            ->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'hired',
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $company->user_id,
            'type' => OfferResponsed::class,
        ]);

        $notification = DB::table('notifications')
            ->where('notifiable_id', $company->user_id)
            ->where('type', OfferResponsed::class)
            ->first();

        $this->assertSame('hired', json_decode($notification->data, true)['status']);
    }

    public function test_seeker_can_decline_an_offer_and_employer_is_notified(): void
    {
        [$user, $application, $company] = $this->createOfferedApplication();

        $this->actingAs($user)
            ->patch(route('seeker.applications.decline_offer', $application))
            ->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'withdrawn',
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $company->user_id,
            'type' => OfferResponsed::class,
        ]);
    }

    public function test_only_the_application_seeker_can_respond_to_an_offer(): void
    {
        [, $application, $company] = $this->createOfferedApplication();
        $otherSeeker = User::factory()->create();
        CareerSeeker::factory()->create(['user_id' => $otherSeeker->user_id]);

        $this->actingAs($otherSeeker)
            ->patch(route('seeker.applications.accept_offer', $application))
            ->assertNotFound();

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'offered',
        ]);
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $company->user_id,
            'type' => OfferResponsed::class,
        ]);
    }

    public function test_new_application_notifies_the_employer(): void
    {
        $user = User::factory()->create();
        $seeker = CareerSeeker::factory()->create(['user_id' => $user->user_id]);
        $company = Company::factory()->create();
        $career = Career::factory()->create(['company_id' => $company->company_id]);

        $this->actingAs($user)
            ->patch(route('application.store', $career))
            ->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $company->user_id,
            'type' => NewApplicationReceived::class,
        ]);
        $this->assertDatabaseHas('applications', [
            'career_id' => $career->career_id,
            'seeker_id' => $seeker->seeker_id,
            'status' => 'applied',
        ]);
    }

    public function test_application_can_have_multiple_interviews_with_linked_stages(): void
    {
        $application = Application::factory()->create(['status' => 'interview']);
        $firstInterview = Interview::factory()->create(['application_id' => $application->id]);
        $secondInterview = Interview::factory()->create(['application_id' => $application->id]);

        $this->assertCount(2, $application->interviews);
        $this->assertNotNull($firstInterview->stage);
        $this->assertNotNull($secondInterview->stage);
        $this->assertNotEmpty($firstInterview->stage->description);
        $this->assertNotNull($firstInterview->interview_round);
        $this->assertNotNull($firstInterview->duration);
        $this->assertNotNull($secondInterview->interview_round);
        $this->assertNotNull($secondInterview->duration);
        $this->assertFalse(Schema::hasColumn('applications', 'interview_round'));
        $this->assertFalse(Schema::hasColumn('applications', 'duration'));
        $this->assertTrue(Schema::hasColumn('interviews', 'interview_round'));
        $this->assertTrue(Schema::hasColumn('interviews', 'duration'));
    }

    public function test_legacy_interview_stages_migrate_to_interview_stage_foreign_keys(): void
    {
        $interview = Interview::factory()->create();

        Schema::table('interviews', function (Blueprint $table): void {
            $table->dropForeign(['interview_stage_id']);
            $table->dropUnique(['interview_stage_id']);
            $table->dropColumn('interview_stage_id');
        });
        Schema::drop('interview_stages');
        Schema::create('interview_stages', function (Blueprint $table): void {
            $table->id();
            $table->unsignedSmallInteger('interview_id');
            $table->foreign('interview_id')->references('interview_id')->on('interviews')->cascadeOnDelete();
            $table->string('stage_name');
            $table->unsignedSmallInteger('stage_order');
            $table->timestamps();
            $table->unique(['interview_id', 'stage_order']);
        });

        DB::table('interview_stages')->insert([
            [
                'interview_id' => $interview->interview_id,
                'stage_name' => 'Initial screening',
                'stage_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'interview_id' => $interview->interview_id,
                'stage_name' => 'Technical interview',
                'stage_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $migration = require database_path('migrations/2026_12_28_000001_restructure_interview_stages.php');
        $migration->up();

        $interview->refresh();
        $this->assertNotNull($interview->interview_stage_id);
        $this->assertSame('Initial screening', $interview->stage->stage_name);
        $this->assertNotEmpty($interview->stage->description);
        $this->assertFalse(Schema::hasColumn('interview_stages', 'interview_id'));
    }

    public function test_employer_can_proceed_to_the_next_interview_round_and_notify_the_seeker(): void
    {
        $company = Company::factory()->create();
        $career = Career::factory()->create(['company_id' => $company->company_id]);
        $seeker = CareerSeeker::factory()->create();
        $application = Application::factory()->create([
            'career_id' => $career->career_id,
            'seeker_id' => $seeker->seeker_id,
            'status' => 'interview',
        ]);
        $previousInterview = Interview::factory()->create([
            'application_id' => $application->id,
            'interview_round' => 2,
            'status' => 'completed',
        ]);

        $this->actingAs($company->user)
            ->post(route('employer.interview.proceed', $previousInterview), [
                'interview_date' => now()->addDay()->toDateString(),
                'interview_time' => '10:00',
            ])
            ->assertRedirect(route('employer.interviews'));

        $nextInterview = $application->interviews()
            ->where('interview_round', 3)
            ->firstOrFail();

        $this->assertSame($application->id, $nextInterview->application_id);
        $this->assertSame('scheduled', $nextInterview->status);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $seeker->user_id,
            'type' => InterviewStatusUpdated::class,
        ]);

        $notification = DB::table('notifications')
            ->where('notifiable_id', $seeker->user_id)
            ->where('type', InterviewStatusUpdated::class)
            ->first();

        $this->assertSame(3, json_decode($notification->data, true)['interview_round']);
    }

    public function test_next_interview_round_cannot_exceed_three(): void
    {
        $company = Company::factory()->create();
        $career = Career::factory()->create(['company_id' => $company->company_id]);
        $application = Application::factory()->create([
            'career_id' => $career->career_id,
            'status' => 'interview',
        ]);
        $interview = Interview::factory()->create([
            'application_id' => $application->id,
            'interview_round' => 3,
            'status' => 'completed',
        ]);

        $this->actingAs($company->user)
            ->post(route('employer.interview.proceed', $interview), [
                'interview_date' => now()->addDay()->toDateString(),
                'interview_time' => '10:00',
            ])
            ->assertSessionHasErrors('interview_round');

        $this->assertCount(1, $application->interviews);
    }

    public function test_database_rejects_interview_rounds_above_three(): void
    {
        $interview = Interview::factory()->create(['interview_round' => 3]);

        try {
            DB::table('interviews')
                ->where('interview_id', $interview->interview_id)
                ->update(['interview_round' => 4]);
            $this->fail('The database accepted an interview round above three.');
        } catch (QueryException) {
            $this->assertSame(3, $interview->fresh()->interview_round);
        }
    }

    public function test_existing_application_interview_details_move_to_its_first_interview(): void
    {
        Schema::table('applications', function (Blueprint $table): void {
            $table->unsignedSmallInteger('interview_round')->nullable();
            $table->unsignedSmallInteger('duration')->nullable();
        });

        $application = Application::factory()->create();
        $interview = Interview::factory()->create(['application_id' => $application->id]);
        DB::table('applications')
            ->where('id', $application->id)
            ->update(['interview_round' => 3, 'duration' => 45]);

        $migration = require database_path('migrations/2026_12_29_000000_move_interview_details_to_interviews.php');
        $migration->up();

        $interview->refresh();
        $this->assertSame(3, $interview->interview_round);
        $this->assertSame(45, $interview->duration);
        $this->assertFalse(Schema::hasColumn('applications', 'interview_round'));
        $this->assertFalse(Schema::hasColumn('applications', 'duration'));
    }

    public function test_database_seeder_runs_and_creates_applications(): void
    {
        (new DatabaseSeeder)->run();

        $this->assertGreaterThan(0, Application::count());
    }

    private function createOfferedApplication(): array
    {
        $user = User::factory()->create();
        $seeker = CareerSeeker::factory()->create(['user_id' => $user->user_id]);
        $company = Company::factory()->create();
        $career = Career::factory()->create(['company_id' => $company->company_id]);
        $application = Application::factory()->create([
            'career_id' => $career->career_id,
            'seeker_id' => $seeker->seeker_id,
            'status' => 'offered',
        ]);

        return [$user, $application, $company];
    }
}
