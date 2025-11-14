<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Movie;
class MovieTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $movies = [
            [
                'name'=>'The Shawshank down',
                'slug'=>'slug The Shawshank down',
                'category'=>'drama',
                'video_url'=>'https://m.youtube.com/',
                'thumbnail'=>'https://m.youtube.com/thumbnail',
                'rating'=>9.3,
                'is_featured'=>true

            ],
            [
                'name'=>'The Shawshank down',
                'slug'=>'slug The Shawshank down',
                'category'=>'drama',
                'video_url'=>'https://m.youtube.com/',
                'thumbnail'=>'https://m.youtube.com/thumbnail',
                'rating'=>9.3,
                'is_featured'=>true

            ],
        ];

        Movie::insert($movies);


    }
}
