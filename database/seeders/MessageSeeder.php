<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('messages')->insert([
            [
                'name' => 'Smith',
                'email' => 'example@wx.com',
                'subject' => 'Subject of message ...',
                'description' => 'Description of message ...',
                'status' => 0
            ]
        ]);
    }
}
