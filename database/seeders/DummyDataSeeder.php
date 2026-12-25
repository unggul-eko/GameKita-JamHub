<?php

namespace Database\Seeders;

use App\Models\DevelopmentRole;
use App\Models\Opportunity;
use App\Models\OpportunityParticipation;
use App\Models\Recruitment;
use App\Models\RecruitmentApplication;
use App\Models\Skill;
use App\Models\Team;
use App\Models\TeamMembership;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(DevelopmentRoleSeeder::class);

        $admin = User::updateOrCreate(
            ['email' => 'admin@gamekita.test'],
            [
                'name' => 'Admin GameKita',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'display_name' => 'Admin JamHub',
                'bio' => 'Pengelola informasi lomba dan komunitas GameKita PENS.',
                'email_verified_at' => now(),
            ]
        );

        $memberData = [
            ['name' => 'Arya Pratama', 'email' => 'arya@gamekita.test', 'bio' => 'Unity programmer dan pendiri tim indie.', 'skills' => ['Unity', 'C#', 'Game Design']],
            ['name' => 'Nabila Maharani', 'email' => 'nabila@gamekita.test', 'bio' => '2D artist, animator, dan character designer.', 'skills' => ['2D Art', 'Pixel Art', 'Figma']],
            ['name' => 'Raka Dewa', 'email' => 'raka@gamekita.test', 'bio' => 'Godot programmer dengan minat roguelike.', 'skills' => ['Godot', 'C++', 'Game Design']],
            ['name' => 'Dinda Oktavia', 'email' => 'dinda@gamekita.test', 'bio' => 'Sound designer dan composer game.', 'skills' => ['Sound Design', 'Figma']],
            ['name' => 'Farhan Akbar', 'email' => 'farhan@gamekita.test', 'bio' => '3D artist dan environment artist.', 'skills' => ['3D Art', 'Blender', 'Unreal Engine']],
            ['name' => 'Kayla Putri', 'email' => 'kayla@gamekita.test', 'bio' => 'Producer dan game tester.', 'skills' => ['Game Design', 'Figma']],
            ['name' => 'Bagas Wijaya', 'email' => 'bagas@gamekita.test', 'bio' => 'Gameplay programmer.', 'skills' => ['C++', 'Unreal Engine']],
            ['name' => 'Salsa Aurelia', 'email' => 'salsa@gamekita.test', 'bio' => 'UI artist dan 2D animator.', 'skills' => ['Figma', '2D Art', 'Pixel Art']],
        ];

        $members = [];

        foreach ($memberData as $data) {
            $member = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'member',
                    'display_name' => $data['name'],
                    'bio' => $data['bio'],
                    'email_verified_at' => now(),
                ]
            );

            $skillIds = Skill::whereIn('name', $data['skills'])->pluck('id');
            $member->skills()->sync($skillIds);
            $members[$data['email']] = $member;
        }

        $roles = DevelopmentRole::whereIn('name', [
            'Game Designer', 'Game Programmer', 'Game Artist', 'Sound Designer', 'Producer', 'QA Tester',
        ])->get()->keyBy('name');

        $teams = [];

        $teams['Neon Neko'] = Team::updateOrCreate(
            ['captain_id' => $members['arya@gamekita.test']->id, 'name' => 'Neon Neko'],
            ['description' => 'Tim pembuat arcade action game bertema kota malam neon.']
        );

        $teams['Pixel Lantern'] = Team::updateOrCreate(
            ['captain_id' => $members['raka@gamekita.test']->id, 'name' => 'Pixel Lantern'],
            ['description' => 'Tim eksplorasi cozy puzzle dan roguelike 2D.']
        );

        $teams['Skyline Forge'] = Team::updateOrCreate(
            ['captain_id' => $members['farhan@gamekita.test']->id, 'name' => 'Skyline Forge'],
            ['description' => 'Tim 3D yang berfokus pada world-building dan game environment.']
        );

        $teams['Aurora Canvas'] = Team::updateOrCreate(
            ['captain_id' => $members['dinda@gamekita.test']->id, 'name' => 'Aurora Canvas'],
            ['description' => 'Tim visual novel dan narrative game dengan fokus cerita, audio, dan UI.']
        );

        $membershipMap = [
            'Neon Neko' => [
                ['email' => 'arya@gamekita.test', 'role' => 'Game Programmer'],
                ['email' => 'nabila@gamekita.test', 'role' => 'Game Artist'],
                ['email' => 'dinda@gamekita.test', 'role' => 'Sound Designer'],
                ['email' => 'kayla@gamekita.test', 'role' => 'Producer'],
            ],
            'Pixel Lantern' => [
                ['email' => 'raka@gamekita.test', 'role' => 'Game Programmer'],
                ['email' => 'nabila@gamekita.test', 'role' => 'Game Artist'],
                ['email' => 'salsa@gamekita.test', 'role' => 'Game Designer'],
            ],
            'Skyline Forge' => [
                ['email' => 'farhan@gamekita.test', 'role' => 'Game Artist'],
                ['email' => 'bagas@gamekita.test', 'role' => 'Game Programmer'],
                ['email' => 'kayla@gamekita.test', 'role' => 'Producer'],
            ],
            'Aurora Canvas' => [
                ['email' => 'dinda@gamekita.test', 'role' => 'Sound Designer'],
                ['email' => 'salsa@gamekita.test', 'role' => 'Game Artist'],
                ['email' => 'raka@gamekita.test', 'role' => 'Game Programmer'],
            ],
        ];

        foreach ($membershipMap as $teamName => $memberships) {
            foreach ($memberships as $membership) {
                TeamMembership::updateOrCreate(
                    ['team_id' => $teams[$teamName]->id, 'user_id' => $members[$membership['email']]->id],
                    ['development_role_id' => $roles[$membership['role']]->id, 'status' => 'active']
                );
            }
        }

        $neonRecruitments = [
            ['role' => 'Game Designer', 'slot_count' => 2, 'description' => 'Membantu merancang mekanik arcade, level flow, dan balancing.'],
            ['role' => 'QA Tester', 'slot_count' => 3, 'description' => 'Menguji build mingguan dan mencatat bug gameplay.'],
        ];

        foreach ($neonRecruitments as $vacancy) {
            Recruitment::updateOrCreate(
                ['team_id' => $teams['Neon Neko']->id, 'development_role_id' => $roles[$vacancy['role']]->id],
                [
                    'slot_count' => $vacancy['slot_count'],
                    'description' => $vacancy['description'],
                    'deadline' => now()->addDays(10),
                    'status' => 'open',
                ]
            );
        }

        $pixelRecruitments = [
            ['role' => 'Sound Designer', 'slot_count' => 1, 'description' => 'Membuat ambience, efek SFX, dan musik loop.'],
            ['role' => 'QA Tester', 'slot_count' => 2, 'description' => 'Menguji puzzle consistency dan bug visual.'],
        ];

        foreach ($pixelRecruitments as $vacancy) {
            Recruitment::updateOrCreate(
                ['team_id' => $teams['Pixel Lantern']->id, 'development_role_id' => $roles[$vacancy['role']]->id],
                [
                    'slot_count' => $vacancy['slot_count'],
                    'description' => $vacancy['description'],
                    'deadline' => now()->addDays(7),
                    'status' => 'open',
                ]
            );
        }

        $auroraRecruitments = [
            ['role' => 'Game Designer', 'slot_count' => 1, 'description' => 'Menyusun alur cerita, quest, dan branching dialogue.'],
            ['role' => 'QA Tester', 'slot_count' => 1, 'description' => 'Menguji seluruh cabang cerita dan konsistensi save state.'],
        ];

        foreach ($auroraRecruitments as $vacancy) {
            Recruitment::updateOrCreate(
                ['team_id' => $teams['Aurora Canvas']->id, 'development_role_id' => $roles[$vacancy['role']]->id],
                [
                    'slot_count' => $vacancy['slot_count'],
                    'description' => $vacancy['description'],
                    'deadline' => now()->addDays(12),
                    'status' => 'open',
                ]
            );
        }

        $designerRecruitment = Recruitment::where('team_id', $teams['Neon Neko']->id)
            ->where('development_role_id', $roles['Game Designer']->id)
            ->first();

        RecruitmentApplication::updateOrCreate(
            ['recruitment_id' => $designerRecruitment->id, 'user_id' => $members['raka@gamekita.test']->id],
            ['message' => 'Saya tertarik merancang level yang cepat dan responsif.', 'status' => 'pending']
        );

        RecruitmentApplication::updateOrCreate(
            ['recruitment_id' => $designerRecruitment->id, 'user_id' => $members['salsa@gamekita.test']->id],
            ['message' => 'Saya punya pengalaman membuat game puzzle dan UI flow.', 'status' => 'pending']
        );

        $opportunities = [
            [
                'title' => 'GameKita Game Jam 2026',
                'category' => 'game_jam', 'source_type' => 'internal', 'participation_mode' => 'team',
                'organizer' => 'GameKita Community PENS', 'format' => 'Hybrid', 'location' => 'PENS Surabaya',
                'description' => 'Game Jam internal komunitas dengan tema Neon Spirit. Tim akan membuat prototype game dalam waktu 48 jam.',
                'eligibility' => 'Mahasiswa PENS dan member GameKita.', 'status' => 'published',
                'starts_at' => now()->addDays(5), 'ends_at' => now()->addDays(7), 'registration_deadline' => now()->addDays(3),
            ],
            [
                'title' => 'PENS Indie Weekend',
                'category' => 'competition', 'source_type' => 'internal', 'participation_mode' => 'both',
                'organizer' => 'PENS Game Development', 'format' => 'Offline', 'location' => 'Gedung PENS',
                'description' => 'Kompetisi indie game dengan demo public, penjurian teknis, dan presentasi tim.',
                'eligibility' => 'Tim beranggotakan 2–5 orang atau individu.', 'status' => 'published',
                'starts_at' => now()->addDays(18), 'ends_at' => now()->addDays(20), 'registration_deadline' => now()->addDays(12),
            ],
            [
                'title' => 'Godot Basic Workshop',
                'category' => 'workshop', 'source_type' => 'internal', 'participation_mode' => 'individual',
                'organizer' => 'GameKita Learning Division', 'format' => 'Online', 'location' => 'Discord GameKita',
                'description' => 'Workshop pengenalan Godot 4 untuk membuat scene, player movement, dan collectible sederhana.',
                'eligibility' => 'Terbuka untuk beginner.', 'status' => 'published',
                'starts_at' => now()->addDays(9), 'ends_at' => now()->addDays(9)->addHours(3), 'registration_deadline' => now()->addDays(8),
            ],
            [
                'title' => 'Global Game Jam 2027 Surabaya',
                'category' => 'game_jam', 'source_type' => 'external', 'participation_mode' => 'team',
                'organizer' => 'Global Game Jam Surabaya', 'format' => 'Hybrid', 'location' => 'Surabaya',
                'description' => 'Game jam global yang diselenggarakan oleh komunitas developer Surabaya.',
                'eligibility' => 'Peserta developer dan mahasiswa sesuai ketentuan penyelenggara.', 'status' => 'published',
                'starts_at' => now()->addDays(45), 'ends_at' => now()->addDays(47), 'registration_deadline' => now()->addDays(40),
                'registration_url' => 'https://globalgamejam.org/', 'source_name' => 'Global Game Jam',
                'source_url' => 'https://globalgamejam.org/', 'source_identifier' => 'ggj-surabaya-2027',
            ],
            [
                'title' => 'itch.io Mini Narrative Jam',
                'category' => 'game_jam', 'source_type' => 'external', 'participation_mode' => 'both',
                'organizer' => 'itch.io Community', 'format' => 'Online', 'location' => 'Global',
                'description' => 'Mini jam bertema visual novel dan narrative branching game.',
                'eligibility' => 'Terbuka secara global sesuai aturan itch.io.', 'status' => 'pending_verification',
                'starts_at' => now()->addDays(30), 'ends_at' => now()->addDays(33), 'registration_deadline' => now()->addDays(28),
                'registration_url' => 'https://itch.io/jams', 'source_name' => 'itch.io',
                'source_url' => 'https://itch.io/jams', 'source_identifier' => 'itch-narrative-mini-2026',
            ],
        ];

        foreach ($opportunities as $opportunityData) {
            $slug = Str::slug($opportunityData['title']);

            Opportunity::updateOrCreate(
                ['slug' => $slug],
                array_merge($opportunityData, [
                    'slug' => $slug,
                    'created_by' => $admin->id,
                    'verified' => $opportunityData['status'] === 'published',
                    'published_at' => $opportunityData['status'] === 'published' ? now() : null,
                ])
            );
        }

        $gameJam = Opportunity::where('slug', 'gamekita-game-jam-2026')->first();
        $indieWeekend = Opportunity::where('slug', 'pens-indie-weekend')->first();

        DB::table('opportunity_participations')->updateOrInsert(
            ['opportunity_id' => $gameJam->id, 'team_id' => $teams['Neon Neko']->id],
            [
                'user_id' => $members['arya@gamekita.test']->id,
                'participant_type' => 'team',
                'status' => 'approved',
                'note' => 'Tim terdaftar sebagai peserta GameKita Game Jam 2026.',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('opportunity_teams')->updateOrInsert(
            ['opportunity_id' => $gameJam->id, 'team_id' => $teams['Neon Neko']->id],
            [
                'status' => 'approved',
                'registered_by' => $members['arya@gamekita.test']->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('opportunity_participations')->updateOrInsert(
            ['opportunity_id' => $indieWeekend->id, 'team_id' => $teams['Skyline Forge']->id],
            [
                'user_id' => $members['farhan@gamekita.test']->id,
                'participant_type' => 'team',
                'status' => 'pending',
                'note' => 'Menunggu persetujuan Admin/panitia.',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('opportunity_teams')->updateOrInsert(
            ['opportunity_id' => $indieWeekend->id, 'team_id' => $teams['Skyline Forge']->id],
            [
                'status' => 'pending',
                'registered_by' => $members['farhan@gamekita.test']->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        OpportunityParticipation::updateOrCreate(
            ['opportunity_id' => $gameJam->id, 'user_id' => $members['bagas@gamekita.test']->id, 'participant_type' => 'individual'],
            ['team_id' => null, 'status' => 'pending', 'note' => 'Pendaftaran individu menunggu persetujuan.']
        );

        DB::table('opportunity_bookmarks')->updateOrInsert(
            ['opportunity_id' => $gameJam->id, 'user_id' => $members['nabila@gamekita.test']->id],
            ['created_at' => now(), 'updated_at' => now()]
        );

        DB::table('opportunity_suggestions')->updateOrInsert(
            ['suggested_by' => $members['raka@gamekita.test']->id, 'url' => 'https://itch.io/jams'],
            [
                'title' => 'Lompat Ke Langit Jam',
                'note' => 'Jam indie bertema platformer yang cocok untuk member junior.',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('event_sources')->updateOrInsert(
            ['name' => 'itch.io'],
            [
                'base_url' => 'https://itch.io/jams.json',
                'connector_type' => 'json_api',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $this->command->info('Dummy data GameKita berhasil disiapkan.');
        $this->command->info('Login Admin: admin@gamekita.test / password123');
        $this->command->info('Login Member: arya@gamekita.test / password123');
    }
}
