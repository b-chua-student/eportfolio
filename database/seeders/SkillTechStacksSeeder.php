<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillTechStacksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('skill_tech_stacks')->insert([
            ['skills_id' => '1', 'tech_stacks_id' => '1'],
            ['skills_id' => '2', 'tech_stacks_id' => '2'],
            ['skills_id' => '3', 'tech_stacks_id' => '3'],
            ['skills_id' => '3', 'tech_stacks_id' => '4'],
        ]);
    }
}
