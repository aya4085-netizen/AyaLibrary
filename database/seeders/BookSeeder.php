<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            1 => 'Fantasy',
            2 => 'Science Fiction',
            3 => 'Adventure',
            4 => 'Mystery',
            5 => 'Romance',
            6 => 'Horror',
            7 => 'Psychological',
            8 => 'Historical',
            9 => 'Young Adult',
            10 => 'Magical Realism',
        ];

        // عندك 5 صور فقط (هنكررهم على الـ 10 Types)
        $images = [
            'images/book1.jpg',
            'images/book2.jpg',
            'images/book3.jpg',
            'images/book4.jpg',
            'images/book5.jpg',
        ];

        $books = [];
        $counter = 1;

        foreach ($types as $typeId => $typeName) {

            // ✅ اختار صورة بالتكرار
            $imgIndex = ($typeId - 1) % count($images);
            $imgPath  = $images[$imgIndex];

            for ($i = 1; $i <= 5; $i++) {
                $books[] = [
                    'titel' => "{$typeName} Novel {$i}",
                    'Picture' => $imgPath, 
                    'author' => "Author {$counter}",
                    'publisher' => 'Imaginary Press',
                    'description' => "A {$typeName} novel filled with imagination and storytelling.",
                    'quantity' => rand(5, 25),
                    'price' => rand(15, 60),
                    'type_id' => $typeId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $counter++;
            }
        }

        Book::insert($books);
    }
}
