<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReadingGoalController extends Controller
{
    /**
     * Display the user's reading goals.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $year = now()->year;

        // Current annual reading goal
        $currentGoal = $user->readingGoals()
            ->where('year', $year)
            ->first();

        // Count books completed during the current year
        $completedThisYear = $user->userBooks()
            ->where('status', 'completed')
            ->whereYear('finished_at', $year)
            ->count();

        $targetBooks = $currentGoal?->target_books ?? 0;

        $remainingBooks = max(
            0,
            $targetBooks - $completedThisYear
        );

        $goalProgress = $targetBooks > 0
            ? min(100, (int) round(
                ($completedThisYear / $targetBooks) * 100
            ))
            : 0;

        $goalAchieved = $currentGoal !== null
            && $completedThisYear >= $targetBooks;

        // Retrieve completed book counts grouped by year
        $completedByYear = $user->userBooks()
            ->where('status', 'completed')
            ->whereNotNull('finished_at')
            ->selectRaw('YEAR(finished_at) as completion_year, COUNT(*) as total')
            ->groupByRaw('YEAR(finished_at)')
            ->pluck('total', 'completion_year');

        // Retrieve previous reading goals
        $previousGoals = $user->readingGoals()
            ->where('year', '<', $year)
            ->orderByDesc('year')
            ->get()
            ->map(function ($goal) use ($completedByYear) {

                $completed = (int) $completedByYear->get(
                    $goal->year,
                    0
                );

                $goal->completed_books = $completed;

                $goal->remaining_books = max(
                    0,
                    $goal->target_books - $completed
                );

                $goal->progress = $goal->target_books > 0
                    ? min(100, (int) round(
                        ($completed / $goal->target_books) * 100
                    ))
                    : 0;

                $goal->is_achieved =
                    $completed >= $goal->target_books;

                return $goal;
            });

        // Overall goal statistics
        $totalGoals = $user->readingGoals()->count();

        $achievedGoals = $previousGoals
            ->where('is_achieved', true)
            ->count();

        if ($goalAchieved) {
            $achievedGoals++;
        }

        // Recently completed books for the current year
        $recentlyCompleted = $user->userBooks()
            ->with('book')
            ->where('status', 'completed')
            ->whereYear('finished_at', $year)
            ->orderByDesc('finished_at')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        return view('goals.index', compact(
            'year',
            'currentGoal',
            'completedThisYear',
            'targetBooks',
            'remainingBooks',
            'goalProgress',
            'goalAchieved',
            'previousGoals',
            'totalGoals',
            'achievedGoals',
            'recentlyCompleted'
        ));
    }

    /**
     * Show the form for creating a reading goal.
     */
    public function create(Request $request)
    {
        $user = $request->user();
        $year = now()->year;

        $existingGoal = $user->readingGoals()
            ->where('year', $year)
            ->first();

        // Prevent duplicate annual goals
        if ($existingGoal) {
            return redirect()
                ->route('goals.edit', $existingGoal->id)
                ->with(
                    'success',
                    'You already have a reading goal for this year. You can update it here.'
                );
        }

        $completedThisYear = $user->userBooks()
            ->where('status', 'completed')
            ->whereYear('finished_at', $year)
            ->count();

        return view('goals.create', compact(
            'year',
            'completedThisYear'
        ));
    }

    /**
     * Store a new reading goal.
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $year = now()->year;

        $validated = $request->validate([
            'year' => [
                'required',
                'integer',
                Rule::in([$year]),
                Rule::unique('reading_goals', 'year')
                    ->where('user_id', $user->id),
            ],

            'target_books' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],
        ], [
            'year.unique' =>
                'You already have a reading goal for this year.',

            'year.in' =>
                'You can only create a reading goal for the current year.',

            'target_books.required' =>
                'Please enter your target number of books.',

            'target_books.min' =>
                'Your reading goal must be at least one book.',

            'target_books.max' =>
                'Your reading goal cannot exceed 10,000 books.',
        ]);

        $goal = $user->readingGoals()->firstOrCreate(
            [
                'year' => $validated['year'],
            ],
            [
                'target_books' => $validated['target_books'],
            ]
        );

        if (!$goal->wasRecentlyCreated) {
            return redirect()
                ->route('goals.edit', $goal->id)
                ->with('success', 'Your reading goal already exists.');
        }

        return redirect()
            ->route('goals.index')
            ->with(
                'success',
                'Your annual reading goal has been created successfully!'
            );
    }

    /**
     * Show the form for editing a reading goal.
     */
    public function edit(Request $request, int $id)
    {
        $user = $request->user();

        $goal = $user->readingGoals()
            ->findOrFail($id);

        $completedBooks = $user->userBooks()
            ->where('status', 'completed')
            ->whereYear('finished_at', $goal->year)
            ->count();

        $goalProgress = $goal->target_books > 0
            ? min(100, (int) round(
                ($completedBooks / $goal->target_books) * 100
            ))
            : 0;

        $remainingBooks = max(
            0,
            $goal->target_books - $completedBooks
        );

        return view('goals.edit', compact(
            'goal',
            'completedBooks',
            'goalProgress',
            'remainingBooks'
        ));
    }

    /**
     * Update an existing reading goal.
     */
    public function update(Request $request, int $id)
    {
        $goal = $request->user()
            ->readingGoals()
            ->findOrFail($id);

        $validated = $request->validate([
            'target_books' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],
        ], [
            'target_books.required' =>
                'Please enter your target number of books.',

            'target_books.min' =>
                'Your reading goal must be at least one book.',

            'target_books.max' =>
                'Your reading goal cannot exceed 10,000 books.',
        ]);

        $goal->update([
            'target_books' => $validated['target_books'],
        ]);

        return redirect()
            ->route('goals.index')
            ->with(
                'success',
                'Your reading goal has been updated successfully!'
            );
    }

    /**
     * Delete a reading goal.
     */
    public function destroy(Request $request, int $id)
    {
        $goal = $request->user()
            ->readingGoals()
            ->findOrFail($id);

        $goal->delete();

        return redirect()
            ->route('goals.index')
            ->with(
                'success',
                'Your reading goal has been deleted successfully.'
            );
    }
}