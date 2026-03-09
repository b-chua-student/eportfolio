<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TechStackTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tech_stacks')->insert([
            ['name' => 'Sample Tech Stack 1',
            'badge_url' => 'Sample Badge URL for Tech Stack 1',
            'website_url' => 'Sample Website URL for Tech Stack 1'],
            ['name' => 'Sample Tech Stack 2',
            'badge_url' => 'Sample Badge URL for Tech Stack 2',
            'website_url' => 'Sample Website URL for Tech Stack 2'],
        ]);
    }
}
