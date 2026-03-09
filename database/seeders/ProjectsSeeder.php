<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('projects')->insert(
            ['name' => 'E-Portfolio',
            'description' => 'A simple digital portfolio.',
            'website_url' => null,
            'github_url' => null]
        );
    }
}
