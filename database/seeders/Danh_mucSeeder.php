<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Danh_mucSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Cà phê rang xay',
            'Cà phê hạt',
            'Cà phê hòa tan',
            'Cà phê đặc sản'
        ];

        foreach ($categories as $name) {
            DB::table('danh_muc')->insert([
                'name' => $name,
                'slug' => Str::slug($name),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}