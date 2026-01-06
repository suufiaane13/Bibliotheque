<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        
        $totalBooks = $user->books()->count();
        $booksRead = $user->books()->where('status', 'lu')->count();
        $booksInProgress = $user->books()->where('status', 'en_cours')->count();
        $booksNotRead = $user->books()->where('status', 'non_lu')->count();
        
        $recentBooks = $user->books()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalBooks',
            'booksRead',
            'booksInProgress',
            'booksNotRead',
            'recentBooks'
        ));
    }
}
