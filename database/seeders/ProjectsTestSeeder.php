<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectsTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('projects')->insert([
            ['name' => 'Sample Project 1',
            'description' => 'Sample Description for Project 1',
            'website_url' => 'Sample Website URL for Project 1',
            'github_url' => 'Sample GitHub URL for Project 1'],
            ['name' => 'Sample Project 2',
            'description' => 'Sample Description for Project 2',
            'website_url' => 'Sample Website URL for Project 2',
            'github_url' => 'Sample GitHub URL for Project 2'],
        ]);
    }
}
