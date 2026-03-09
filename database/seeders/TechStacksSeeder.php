<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TechStacksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tech_stacks')->insert([
            [
                'name' => 'C',
                'badge_url' => 'https://img.shields.io/badge/C-A8B9CC?style=for-the-badge&logo=c&logoColor=white',
                'website_url' => 'https://en.cppreference.com/w/c',
            ],
            [
                'name' => 'Laravel',
                'badge_url' => 'https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white',
                'website_url' => 'https://laravel.com',
            ],
            [
                'name' => 'Bootstrap',
                'badge_url' => 'https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white',
                'website_url' => 'https://getbootstrap.com',
            ],
            [
                'name' => 'Tailwind',
                'badge_url' => 'https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white',
                'website_url' => 'https://tailwindcss.com',
            ],
        ]);
    }
}
