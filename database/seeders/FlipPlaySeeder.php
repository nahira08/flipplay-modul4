<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Media;
use Illuminate\Support\Facades\Hash;

class FlipPlaySeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'nahira@example.com'],
            [
                'name' => 'Nahira',
                'password' => Hash::make('password123'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'alex@example.com'],
            [
                'name' => 'Alex',
                'password' => Hash::make('password123'),
            ]
        );

        Media::firstOrCreate(
            ['title' => 'Interstellar'],
            [
                'genre' => 'Science Fiction',
                'year' => 2014,
                'type' => 'Movie',
            ]
        );

        Media::firstOrCreate(
            ['title' => 'Your Name'],
            [
                'genre' => 'Romance',
                'year' => 2016,
                'type' => 'Anime',
            ]
        );

        Media::firstOrCreate(
            ['title' => 'Inception'],
            [
                'genre' => 'Thriller',
                'year' => 2010,
                'type' => 'Movie',
            ]
        );
    }
}