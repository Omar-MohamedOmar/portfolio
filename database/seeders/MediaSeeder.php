<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('media')->insert([
            [
                'link' => 'https://www.facebook.com',
                'icon' => 'uil uil-facebook-f',
            ],
            [
                'link' => 'https://www.linkedin.com',
                'icon' => 'uil uil-linkedin-in',
            ],
            [
                'link' => 'https://www.github.com',
                'icon' => 'uil uil-github',
            ],
            [
                'link' => 'https://www.twitter.com',
                'icon' => 'uil uil-twitter',
            ],
        ]);
    }
}
