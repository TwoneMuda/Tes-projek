<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NewsCategorySeeder extends Seeder
{
    public function run(): void
    {
        // Daftar kategori yang ingin dibuat
        $categories = [
            'Politik',
            'Ekonomi',
            'Olahraga',
            'Teknologi'
        ];

        foreach ($categories as $cat) {
            DB::table('news_categories')->insert([
                'title' => $cat,
                'slug'  => Str::slug($cat), // Otomatis jadi 'politik', 'ekonomi', dst
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}