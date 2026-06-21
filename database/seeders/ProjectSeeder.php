<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        /** @var list<array<string, mixed>> $projects */
        $projects = require database_path('data/project_defaults.php');

        foreach ($projects as $project) {
            Project::query()->create($project);
        }
    }
}
