<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('skills')->insert([
            ['name' => 'Sample Skill 1',
            'description' => 'Sample Description for Skill 1'],
            ['name' => 'Sample Skill 2',
            'description' => 'Sample Description for Skill 2'],
        ]);
    }
}
