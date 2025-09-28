<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Skill;
use App\Models\Project;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create some skills first
        $skills = [
            'Laravel', 'PHP', 'Vue.js', 'React', 'Node.js',
            'Docker', 'AWS', 'Python', 'Machine Learning',
            'UI/UX Design', 'SQL', 'NoSQL', 'DevOps', 'API Development'
        ];

        foreach ($skills as $skill) {
            Skill::factory()->create([
                'name' => $skill,
            ]);
        }

        // Create users with random skills
        User::factory(20)->create()->each(function ($user) {
            $randomSkills = Skill::inRandomOrder()->take(rand(2, 5))->pluck('id');
            $user->skills()->attach($randomSkills);
        });

        // Create projects and assign skills + owner
        Project::factory(10)->create()->each(function ($project) {
            // Random project owner
            $owner = User::inRandomOrder()->first();
            $project->company_id = $owner->id;
            $project->save();

            // Random skills needed
            $randomSkills = Skill::inRandomOrder()->take(rand(2, 4))->pluck('id');
            $project->skills()->attach($randomSkills);
        });
    }
}