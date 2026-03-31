<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('education')->insert([
            [
                'institution' => 'University of Example',
                'period' => '2015 - 2019',
                'degree' => 'Bachelor of Science',
                'department' => 'Computer Science',
            ],
            [
                'institution' => 'Example High School',
                'period' => '2011 - 2015',
                'degree' => 'High School Diploma',
                'department' => null,
            ]
        ]);
    }
}
