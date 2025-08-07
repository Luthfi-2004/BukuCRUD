<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_pages' => Book::sum('pages'),
            'average_price' => Book::avg('price'),
            'latest_books' => Book::latest()->take(5)->get(),
            'most_expensive' => Book::orderBy('price', 'desc')->first(),
            'oldest_book' => Book::orderBy('published_year', 'asc')->first(),
            'newest_book' => Book::orderBy('published_year', 'desc')->first(),
        ];

        return view('dashboard', compact('stats'));
    }
}