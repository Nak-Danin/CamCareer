<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Career;
use App\Models\CareerSeeker;
use App\Models\Company;
use App\Models\Interview;
use App\Models\InterviewStage;
use App\Models\User;
use App\Notifications\InterviewStatusUpdated;
use App\Notifications\NewApplicationReceived;
use App\Notifications\OfferResponsed;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ApplicationOfferResponseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (range(1, 3) as $stageId) {
            InterviewStage::factory()->create([
                'interview_stage_id' => $stageId,
            ]);
        }
    }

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
        $secondInterview = Interview::factory()->create([
            'application_id' => $application->id,
            'interview_stage_id' => 2,
        ]);

        $this->assertCount(2, $application->interviews);
        $this->assertNotNull($firstInterview->stage);
        $this->assertNotNull($secondInterview->stage);
        $this->assertSame(1, $firstInterview->interview_stage_id);
        $this->assertSame(2, $secondInterview->interview_stage_id);
        $this->assertCount(1, $firstInterview->stage->interviews);
        $this->assertCount(1, $secondInterview->stage->interviews);
        $this->assertNotEmpty($firstInterview->stage->description);
        $this->assertSame(1, $firstInterview->roundNumber());
        $this->assertNotNull($firstInterview->duration);
        $this->assertSame(2, $secondInterview->roundNumber());
        $this->assertNotNull($secondInterview->duration);
        $this->assertFalse(Schema::hasColumn('applications', 'interview_round'));
        $this->assertFalse(Schema::hasColumn('applications', 'duration'));
        $this->assertFalse(Schema::hasColumn('interviews', 'interview_round'));
        $this->assertTrue(Schema::hasColumn('interviews', 'duration'));
        $this->assertTrue(Schema::hasColumn('careers', 'total_interview_round'));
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
        Interview::factory()->create([
            'application_id' => $application->id,
        ]);
        $previousInterview = Interview::factory()->create([
            'application_id' => $application->id,
            'interview_stage_id' => 2,
            'status' => 'completed',
        ]);

        $this->actingAs($company->user)
            ->post(route('employer.interview.proceed', $previousInterview), [
                'interview_date' => now()->addDays(8)->toDateString(),
                'interview_time' => '10:00',
            ])
            ->assertRedirect(route('employer.interviews'));

        $nextInterview = $application->interviews()
            ->orderByDesc('interview_id')
            ->firstOrFail();

        $this->assertSame($application->id, $nextInterview->application_id);
        $this->assertSame('scheduled', $nextInterview->status);
        $this->assertSame(3, $nextInterview->roundNumber());
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $seeker->user_id,
            'type' => InterviewStatusUpdated::class,
        ]);

        $rounds = DB::table('notifications')
            ->where('notifiable_id', $seeker->user_id)
            ->where('type', InterviewStatusUpdated::class)
            ->pluck('data')
            ->map(fn (string $data) => json_decode($data, true)['interview_round']);

        $this->assertContains(3, $rounds);
    }

    public function test_completing_a_nonfinal_interview_schedules_the_next_round_before_completing_it(): void
    {
        $company = Company::factory()->create();
        $career = Career::factory()->create([
            'company_id' => $company->company_id,
            'total_interview_round' => 2,
        ]);
        $application = Application::factory()->create([
            'career_id' => $career->career_id,
            'status' => 'interview',
        ]);
        $interview = Interview::factory()->create([
            'application_id' => $application->id,
            'interview_stage_id' => 1,
            'status' => 'scheduled',
        ]);

        $this->actingAs($company->user)
            ->patch(route('employer.interview.complete', $interview))
            ->assertRedirect(route('employer.interview.next.create', $interview));

        $this->actingAs($company->user)
            ->get(route('employer.interview.next.create', $interview))
            ->assertOk()
            ->assertSee('Schedule Next Interview Round')
            ->assertSee('The previous interview will be marked complete after this schedule is saved.');

        $this->assertDatabaseHas('interviews', [
            'interview_id' => $interview->getKey(),
            'status' => 'scheduled',
        ]);

        $this->actingAs($company->user)
            ->post(route('employer.interview.proceed', $interview), [
                'interview_date' => now()->addDays(8)->toDateString(),
                'interview_time' => '10:00',
            ])
            ->assertRedirect(route('employer.interviews'));

        $this->assertDatabaseHas('interviews', [
            'interview_id' => $interview->getKey(),
            'status' => 'completed',
        ]);
        $this->assertDatabaseHas('interviews', [
            'application_id' => $application->id,
            'interview_stage_id' => 2,
            'status' => 'scheduled',
        ]);
    }

    public function test_completing_the_final_interview_returns_to_the_career_candidates_page(): void
    {
        $company = Company::factory()->create();
        $career = Career::factory()->create([
            'company_id' => $company->company_id,
            'total_interview_round' => 1,
        ]);
        $application = Application::factory()->create([
            'career_id' => $career->career_id,
            'status' => 'interview',
        ]);
        $interview = Interview::factory()->create([
            'application_id' => $application->id,
            'interview_stage_id' => 1,
            'status' => 'scheduled',
        ]);

        $this->actingAs($company->user)
            ->patch(route('employer.interview.complete', $interview))
            ->assertRedirect(route('employer.candidates.show', ['career' => $career->slug]));

        $this->assertDatabaseHas('interviews', [
            'interview_id' => $interview->getKey(),
            'status' => 'completed',
        ]);
    }

    public function test_interview_count_cannot_exceed_career_total_rounds(): void
    {
        $company = Company::factory()->create();
        $career = Career::factory()->create([
            'company_id' => $company->company_id,
            'total_interview_round' => 2,
        ]);
        $application = Application::factory()->create([
            'career_id' => $career->career_id,
            'status' => 'interview',
        ]);
        Interview::factory()->create(['application_id' => $application->id]);
        $interview = Interview::factory()->create([
            'application_id' => $application->id,
            'interview_stage_id' => 2,
            'status' => 'completed',
        ]);

        $this->actingAs($company->user)
            ->post(route('employer.interview.proceed', $interview), [
                'interview_date' => now()->addDays(8)->toDateString(),
                'interview_time' => '10:00',
            ])
            ->assertSessionHasErrors('interview_round');

        $this->assertCount(2, $application->interviews);
    }

    public function test_interview_creation_validation_errors_are_shown_on_the_schedule_form(): void
    {
        $company = Company::factory()->create();
        $seeker = CareerSeeker::factory()->create();
        $career = Career::factory()->create(['company_id' => $company->company_id]);
        $application = Application::factory()->create([
            'career_id' => $career->career_id,
            'seeker_id' => $seeker->seeker_id,
        ]);
        $createUrl = route('employer.create_interview', $application);

        $this->actingAs($company->user)
            ->from($createUrl)
            ->followingRedirects()
            ->post(route('employer.interviews.store', $application), [
                'interview_date' => now()->subDay()->toDateString(),
                'interview_time' => '10:00',
            ])
            ->assertOk()
            ->assertSee('role="alert"', false)
            ->assertSee('interview date field');

        $this->assertCount(0, $application->interviews);
    }

    public function test_interview_update_validation_errors_are_shown_on_the_reschedule_form(): void
    {
        $company = Company::factory()->create();
        $seeker = CareerSeeker::factory()->create();
        $career = Career::factory()->create(['company_id' => $company->company_id]);
        $application = Application::factory()->create([
            'career_id' => $career->career_id,
            'seeker_id' => $seeker->seeker_id,
        ]);
        $interview = Interview::factory()->create([
            'application_id' => $application->id,
        ]);
        $editUrl = route('employer.interview.edit', $interview);
        $originalDate = $interview->interview_date;
        $invalidDate = now()->subDay()->toDateString();

        $this->actingAs($company->user)
            ->from($editUrl)
            ->followingRedirects()
            ->patch(route('employer.interview.update', $interview), [
                'interview_date' => $invalidDate,
                'interview_time' => '10:00',
            ])
            ->assertOk()
            ->assertSee('role="alert"', false)
            ->assertSee('interview date field')
            ->assertSee('value="' . $invalidDate . '"', false);

        $this->assertDatabaseHas('interviews', [
            'interview_id' => $interview->getKey(),
            'interview_date' => $originalDate,
        ]);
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
