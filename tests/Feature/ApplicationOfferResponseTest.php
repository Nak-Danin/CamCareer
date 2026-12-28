<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Career;
use App\Models\CareerSeeker;
use App\Models\Company;
use App\Models\Interview;
use App\Models\InterviewStage;
use App\Models\User;
use App\Notifications\NewApplicationReceived;
use App\Notifications\OfferResponsed;
use Database\Seeders\ApplicationSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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
        InterviewStage::factory()->create([
            'interview_id' => $firstInterview->interview_id,
            'stage_order' => 1,
        ]);
        InterviewStage::factory()->create([
            'interview_id' => $firstInterview->interview_id,
            'stage_order' => 2,
        ]);

        $this->assertCount(2, $application->interviews);
        $this->assertCount(2, $firstInterview->stages);
        $this->assertCount(0, $secondInterview->stages);
    }

    public function test_application_seeder_populates_interview_details(): void
    {
        Career::factory()->create();
        CareerSeeker::factory()->create();

        (new ApplicationSeeder)->run();

        $application = Application::firstOrFail();
        $this->assertNotNull($application->interview_round);
        $this->assertNotNull($application->duration);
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
