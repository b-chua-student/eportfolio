<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('me')->insert([
            'name' => 'Bernard Chua',
            'email' => 'chuabernard0527@gmail.com',
            'education' => 'University of St. La Salle',
            'description' => 'I want to create amazing things excellently.'
        ]);
    }
}
