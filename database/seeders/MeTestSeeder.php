<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MeTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('me')->insert([
            'name' => 'Example Name',
            'email' => 'sample@email.com',
            'education' => 'Example School',
            'description' => 'Example Description.'
        ]);
    }
}
