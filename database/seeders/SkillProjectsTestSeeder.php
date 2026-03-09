<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillProjectsTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('skill_projects')->insert([
            ['projects_id' => '1', 'skills_id' => '1'],
            ['projects_id' => '1', 'skills_id' => '2']
        ]);
    }
}
