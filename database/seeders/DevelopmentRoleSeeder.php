<?php

namespace Database\Seeders;

use App\Models\DevelopmentRole;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class DevelopmentRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'Game Designer',
            'Game Programmer',
            'Game Artist',
            'Sound Designer',
            'Producer',
            'QA Tester',
        ];

        foreach ($roles as $role) {
            DevelopmentRole::firstOrCreate(
                ['slug' => str($role)->slug()->toString()],
                ['name' => $role]
            );
        }

        foreach ([
            'Unity', 'Unreal Engine', 'C#', 'C++', 'Godot', 'Game Design',
            'Blender', 'Figma', 'Pixel Art', '2D Art', '3D Art', 'Sound Design',
        ] as $skill) {
            Skill::firstOrCreate(['name' => $skill]);
        }
    }
}
