<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::create([
            'title' => 'First Blog Post',
            'content' => 'This is the content of the first post.'
        ]);

        Post::create([
            'title' => 'Learning Laravel',
            'content' => 'Laravel makes backend development easier.'
        ]);

        Post::create([
            'title' => 'Internship Experience',
            'content' => 'I am learning many new things during my internship.'
        ]);
    }
}