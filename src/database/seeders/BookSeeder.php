<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Laravel: Up & Running',
                'author' => 'Matt Stauffer',
                'description' => 'A comprehensive guide to Laravel framework development, covering everything from basics to advanced concepts.',
                'pages' => 504,
                'price' => 450000,
                'publisher' => "O'Reilly Media",
                'published_year' => 2019,
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'description' => 'A handbook of agile software craftsmanship that teaches principles of writing clean, readable code.',
                'pages' => 464,
                'price' => 520000,
                'publisher' => 'Prentice Hall',
                'published_year' => 2008,
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'David Thomas & Andrew Hunt',
                'description' => 'Your journey to mastery in software development with practical advice and timeless principles.',
                'pages' => 352,
                'price' => 480000,
                'publisher' => 'Addison-Wesley',
                'published_year' => 2019,
            ],
            [
                'title' => 'PHP: The Right Way',
                'author' => 'Josh Lockhart',
                'description' => 'Modern PHP development best practices, covering PSR standards, dependency management, and more.',
                'pages' => 280,
                'price' => 380000,
                'publisher' => "O'Reilly Media",
                'published_year' => 2017,
            ],
            [
                'title' => 'Design Patterns',
                'author' => 'Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides',
                'description' => 'Elements of reusable object-oriented software design patterns explained with practical examples.',
                'pages' => 395,
                'price' => 550000,
                'publisher' => 'Addison-Wesley',
                'published_year' => 1994,
            ]
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}