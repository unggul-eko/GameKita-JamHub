<?php

namespace Tests\Feature;

use App\Models\Opportunity;
use App\Models\OpportunityParticipation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OpportunityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_member_cannot_access_admin_opportunity_management(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $this->actingAs($member)
            ->get('/admin/opportunities')
            ->assertForbidden();
    }

    public function test_admin_can_create_and_publish_game_jam(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/admin/opportunities', [
            'title' => 'GameJam Nusantara',
            'category' => 'game_jam',
            'source_type' => 'internal',
            'participation_mode' => 'team',
            'organizer' => 'GameKita',
            'description' => 'Lomba pengembangan game selama 48 jam.',
            'eligibility' => 'Mahasiswa aktif.',
            'format' => 'Hybrid',
            'location' => 'Surabaya',
            'registration_deadline' => now()->addWeek()->format('Y-m-d H:i:s'),
            'publish' => '1',
        ]);

        $opportunity = Opportunity::where('title', 'GameJam Nusantara')->firstOrFail();

        $response->assertRedirect('/admin/opportunities/'.$opportunity->id.'/edit');
        $this->assertSame('published', $opportunity->status);
        $this->assertTrue($opportunity->verified);

        $this->get('/opportunities')->assertOk()->assertSee('GameJam Nusantara');
        $this->get('/opportunities/'.$opportunity->slug)->assertOk()->assertSee('GameJam Nusantara');
    }

    public function test_team_captain_can_register_team_to_opportunity(): void
    {
        $captain = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $team = Team::create([
            'captain_id' => $captain->id,
            'name' => 'Pixel Rangers',
            'description' => 'Tim lomba.',
        ]);

        $team->memberships()->create([
            'user_id' => $captain->id,
            'status' => 'active',
        ]);

        $opportunity = Opportunity::create([
            'created_by' => $admin->id,
            'title' => 'Checkpoint Game Jam',
            'slug' => 'checkpoint-game-jam',
            'category' => 'game_jam',
            'source_type' => 'internal',
            'participation_mode' => 'team',
            'status' => 'published',
            'organizer' => 'GameKita',
            'description' => 'Game jam internal.',
            'verified' => true,
            'published_at' => now(),
        ]);

        $this->actingAs($captain)
            ->post('/opportunities/'.$opportunity->slug.'/register-team', [
                'team_id' => $team->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('opportunity_participations', [
            'opportunity_id' => $opportunity->id,
            'team_id' => $team->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('opportunity_teams', [
            'opportunity_id' => $opportunity->id,
            'team_id' => $team->id,
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_approve_team_participation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $captain = User::factory()->create();

        $team = Team::create(['captain_id' => $captain->id, 'name' => 'Pixel Rangers']);
        $team->memberships()->create(['user_id' => $captain->id, 'status' => 'active']);

        $opportunity = Opportunity::create([
            'created_by' => $admin->id,
            'title' => 'Checkpoint Game Jam',
            'slug' => 'checkpoint-game-jam',
            'category' => 'game_jam',
            'source_type' => 'internal',
            'participation_mode' => 'team',
            'status' => 'published',
            'description' => 'Game jam internal.',
            'verified' => true,
        ]);

        $participation = OpportunityParticipation::create([
            'opportunity_id' => $opportunity->id,
            'user_id' => $captain->id,
            'team_id' => $team->id,
            'participant_type' => 'team',
            'status' => 'pending',
        ]);

        DB::table('opportunity_teams')->insert([
            'opportunity_id' => $opportunity->id,
            'team_id' => $team->id,
            'status' => 'pending',
            'registered_by' => $captain->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post('/admin/participations/'.$participation->id.'/approve')
            ->assertRedirect();

        $this->assertDatabaseHas('opportunity_participations', ['id' => $participation->id, 'status' => 'approved']);
        $this->assertDatabaseHas('opportunity_teams', ['opportunity_id' => $opportunity->id, 'team_id' => $team->id, 'status' => 'approved']);
    }

    public function test_member_can_register_individual_and_toggle_bookmark(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create();

        $opportunity = Opportunity::create([
            'created_by' => $admin->id,
            'title' => 'Individual Jam',
            'slug' => 'individual-jam',
            'category' => 'game_jam',
            'source_type' => 'internal',
            'participation_mode' => 'individual',
            'status' => 'published',
            'description' => 'Lomba individu.',
            'verified' => true,
            'published_at' => now(),
        ]);

        $this->actingAs($member)
            ->post('/opportunities/'.$opportunity->slug.'/register-individual')
            ->assertRedirect();

        $this->assertDatabaseHas('opportunity_participations', [
            'opportunity_id' => $opportunity->id,
            'user_id' => $member->id,
            'participant_type' => 'individual',
            'status' => 'pending',
        ]);

        $this->actingAs($member)
            ->post('/opportunities/'.$opportunity->slug.'/bookmark')
            ->assertRedirect();

        $this->assertDatabaseHas('opportunity_bookmarks', [
            'opportunity_id' => $opportunity->id,
            'user_id' => $member->id,
        ]);
    }
}
