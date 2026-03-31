<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert([
            [
                'name' => 'Web Development',
                'icon' => 'fas fa-code',
                'description' => 'Building responsive and dynamic websites using modern technologies.',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
