<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('skills')->insert([
            [
                'name' => 'Software Design',
                'description' => 'Personal applications in the terminal'
            ],
            [
                'name' => 'Web Development',
                'description' => 'Small, personal websites'
            ],
            [
                'name' => 'Frontend Design',
                'description' => 'Creating human-centric UI & UX'
            ]
        ]);
    }
}
