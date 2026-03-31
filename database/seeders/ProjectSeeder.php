<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('projects')->insert([
            [
                'title' => 'Project 1',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                'image' => 'project1.jpg',
                'link' => 'https://example.com/project1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Project 2',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                'image' => 'project2.jpg',
                'link' => 'https://example.com/project2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Project 3',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                'image' => 'project3.jpg',
                'link' => 'https://example.com/project3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
