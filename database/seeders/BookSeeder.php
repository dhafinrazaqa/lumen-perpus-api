<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        Book::create([
            'title' => 'Book 1',
            'author' => 'Author 1',
            'description' => 'This is Book 1 Description'
        ]);

        Book::create([
            'title' => 'Book 2',
            'author' => 'Author 2',
            'description' => 'This is Book 2 Description'
        ]);
    }
}
