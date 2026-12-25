<?php

namespace Tests\Feature;

use App\Models\DevelopmentRole;
use App\Models\Recruitment;
use App\Models\RecruitmentApplication;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamRecruitmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_create_team_as_captain(): void
    {
        $member = User::factory()->create();

        $response = $this->actingAs($member)->post('/teams', [
            'name' => 'Arcane Forge',
            'description' => 'Tim pengembangan game indie.',
        ]);

        $team = Team::where('name', 'Arcane Forge')->firstOrFail();

        $response->assertRedirect('/teams/'.$team->id);
        $this->assertSame($member->id, $team->captain_id);
        $this->assertDatabaseHas('team_memberships', [
            'team_id' => $team->id,
            'user_id' => $member->id,
            'status' => 'active',
        ]);
    }

    public function test_member_can_create_team_with_automatic_role_recruitments(): void
    {
        $member = User::factory()->create();
        $programmer = DevelopmentRole::create(['name' => 'Game Programmer', 'slug' => 'game-programmer']);
        $artist = DevelopmentRole::create(['name' => 'Game Artist', 'slug' => 'game-artist']);

        $response = $this->actingAs($member)->post('/teams', [
            'name' => 'Arcane Forge',
            'description' => 'Tim pengembangan game indie.',
            'role_ids' => [$programmer->id, $artist->id],
            'slot_counts' => [$programmer->id => 2, $artist->id => 1],
        ]);

        $team = Team::where('name', 'Arcane Forge')->firstOrFail();

        $response->assertRedirect('/teams/'.$team->id);
        $this->assertSame($member->id, $team->captain_id);
        $this->assertDatabaseHas('team_memberships', [
            'team_id' => $team->id,
            'user_id' => $member->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('recruitments', [
            'team_id' => $team->id,
            'development_role_id' => $programmer->id,
            'slot_count' => 2,
            'status' => 'open',
        ]);
        $this->assertDatabaseHas('recruitments', [
            'team_id' => $team->id,
            'development_role_id' => $artist->id,
            'slot_count' => 1,
            'status' => 'open',
        ]);
    }

    public function test_open_recruitment_is_visible_to_guest_and_member_can_submit_pending_application(): void
    {
        $captain = User::factory()->create();
        $applicant = User::factory()->create();
        $role = DevelopmentRole::create(['name' => 'Game Programmer', 'slug' => 'game-programmer']);

        $team = Team::create(['captain_id' => $captain->id, 'name' => 'Pixel Knights', 'description' => 'Tim game jam terbuka.']);
        $team->memberships()->create(['user_id' => $captain->id, 'development_role_id' => null, 'status' => 'active']);

        $recruitment = Recruitment::create([
            'team_id' => $team->id,
            'development_role_id' => $role->id,
            'slot_count' => 2,
            'description' => 'Mencari member untuk game jam.',
            'status' => 'open',
        ]);

        $this->get('/recruitments')->assertOk()->assertSee('Pixel Knights');
        $this->get('/recruitments/'.$recruitment->id)->assertOk()->assertSee('Masuk untuk Mengajukan Lamaran');

        $this->actingAs($applicant)->post('/recruitments/'.$recruitment->id.'/apply', [
            'message' => 'Saya siap membantu pengembangan game.',
        ])->assertRedirect();

        $this->assertDatabaseHas('recruitment_applications', [
            'recruitment_id' => $recruitment->id,
            'user_id' => $applicant->id,
            'status' => 'pending',
        ]);
    }

    public function test_member_cannot_create_duplicate_pending_application(): void
    {
        $captain = User::factory()->create();
        $applicant = User::factory()->create();
        $role = DevelopmentRole::create(['name' => 'Game Artist', 'slug' => 'game-artist']);

        $team = Team::create(['captain_id' => $captain->id, 'name' => 'Dream Studio']);
        $team->memberships()->create(['user_id' => $captain->id, 'status' => 'active']);

        $recruitment = Recruitment::create([
            'team_id' => $team->id,
            'development_role_id' => $role->id,
            'slot_count' => 1,
            'status' => 'open',
        ]);

        RecruitmentApplication::create([
            'recruitment_id' => $recruitment->id,
            'user_id' => $applicant->id,
            'status' => 'pending',
        ]);

        $this->actingAs($applicant)
            ->post('/recruitments/'.$recruitment->id.'/apply', ['message' => 'Lamaran kedua'])
            ->assertSessionHasErrors('recruitment');

        $this->assertDatabaseCount('recruitment_applications', 1);
    }

    public function test_captain_can_accept_application_and_add_member_atomically(): void
    {
        $captain = User::factory()->create();
        $applicant = User::factory()->create();
        $role = DevelopmentRole::create(['name' => 'Game Programmer', 'slug' => 'game-programmer']);

        $team = Team::create(['captain_id' => $captain->id, 'name' => 'Pixel Knights', 'description' => 'Tim game jam.']);
        $team->memberships()->create(['user_id' => $captain->id, 'development_role_id' => null, 'status' => 'active']);

        $recruitment = Recruitment::create([
            'team_id' => $team->id,
            'development_role_id' => $role->id,
            'slot_count' => 1,
            'description' => 'Mencari programmer.',
            'status' => 'open',
        ]);

        $application = RecruitmentApplication::create([
            'recruitment_id' => $recruitment->id,
            'user_id' => $applicant->id,
            'message' => 'Saya ingin bergabung.',
            'status' => 'pending',
        ]);

        $this->actingAs($captain)
            ->post('/applications/'.$application->id.'/accept')
            ->assertRedirect();

        $this->assertDatabaseHas('recruitment_applications', ['id' => $application->id, 'status' => 'accepted']);
        $this->assertDatabaseHas('team_memberships', [
            'team_id' => $team->id,
            'user_id' => $applicant->id,
            'development_role_id' => $role->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('recruitments', ['id' => $recruitment->id, 'status' => 'closed']);
    }

    public function test_captain_can_update_member_role_and_transfer_leadership_with_audit(): void
    {
        $captain = User::factory()->create();
        $member = User::factory()->create();
        $role = DevelopmentRole::create(['name' => 'Game Artist', 'slug' => 'game-artist']);

        $team = Team::create(['captain_id' => $captain->id, 'name' => 'Role Masters']);
        $team->memberships()->create(['user_id' => $captain->id, 'status' => 'active']);
        $memberMembership = $team->memberships()->create(['user_id' => $member->id, 'status' => 'active']);

        $this->actingAs($captain)
            ->put('/teams/'.$team->id.'/members/'.$memberMembership->id.'/role', ['development_role_id' => $role->id])
            ->assertRedirect();

        $this->assertDatabaseHas('team_memberships', ['id' => $memberMembership->id, 'development_role_id' => $role->id]);

        $this->actingAs($captain)
            ->post('/teams/'.$team->id.'/transfer-captain', ['captain_id' => $member->id])
            ->assertRedirect();

        $this->assertDatabaseHas('teams', ['id' => $team->id, 'captain_id' => $member->id]);
        $this->assertDatabaseHas('team_leadership_transfers', [
            'team_id' => $team->id,
            'from_user_id' => $captain->id,
            'to_user_id' => $member->id,
        ]);
    }
}
