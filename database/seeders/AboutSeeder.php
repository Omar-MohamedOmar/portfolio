<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('abouts')->insert([
            'name' => 'John Doe',
            'home_image' => 'home.jpg',
            'banner_image' => 'banner.jpg',
            'phone' => '123-456-7890',
            'email' => 'john.doe@example.com',
            'address' => '123 Main Street, City, Country',
            'description' => 'John Doe is a professional web developer with over 10 years of experience.',
            'summary' => 'Experienced in full-stack development and project management.',
            'tagline' => 'Building digital experiences that matter.',
            'cv' => 'john_doe_cv.pdf'
        ]);
    }
}
