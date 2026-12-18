<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $year = now()->year;

        $totalBooks = $user->userBooks()->count();

        $readingBooks = $user->userBooks()
            ->where('status', 'reading')
            ->count();

        $completedBooks = $user->userBooks()
            ->where('status', 'completed')
            ->count();

        $currentlyReading = $user->userBooks()
            ->with('book')
            ->where('status', 'reading')
            ->latest('updated_at')
            ->take(4)
            ->get();

        $readingGoal = $user->readingGoals()
            ->where('year', $year)
            ->first();

        $completedThisYear = $user->userBooks()
            ->where('status', 'completed')
            ->whereYear('finished_at', $year)
            ->count();

        $goalProgress = $readingGoal && $readingGoal->target_books > 0
            ? min(100, round(
                ($completedThisYear / $readingGoal->target_books) * 100
            ))
            : 0;

        return view('dashboard', compact(
            'user',
            'year',
            'totalBooks',
            'readingBooks',
            'completedBooks',
            'currentlyReading',
            'readingGoal',
            'completedThisYear',
            'goalProgress'
        ));
    }
}