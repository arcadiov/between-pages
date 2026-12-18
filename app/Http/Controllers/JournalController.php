<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JournalController extends Controller
{
    // Display the user's reading journal
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],

            'rating' => [
                'nullable',
                Rule::in(['all', '1', '2', '3', '4', '5', 'unrated']),
            ],

            'sort' => [
                'nullable',
                Rule::in([
                    'recent',
                    'highest',
                    'lowest',
                ]),
            ],
        ]);

        $user = $request->user();

        $query = trim($validated['q'] ?? '');
        $rating = $validated['rating'] ?? 'all';
        $sort = $validated['sort'] ?? 'recent';

        // Retrieve books with ratings or reviews
        $entries = $user->userBooks()
            ->with('book')
            ->where(function ($builder) {
                $builder->whereNotNull('rating')
                    ->orWhereNotNull('review');
            })

            // Search by customized or original book information
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($search) use ($query) {
                    $search->where('custom_title', 'like', "%{$query}%")
                        ->orWhere('custom_author', 'like', "%{$query}%")

                        ->orWhere(function ($original) use ($query) {
                            $original->whereNull('custom_title')
                                ->whereHas('book', function ($book) use ($query) {
                                    $book->where('title', 'like', "%{$query}%");
                                });
                        })

                        ->orWhere(function ($original) use ($query) {
                            $original->whereNull('custom_author')
                                ->whereHas('book', function ($book) use ($query) {
                                    $book->where('author', 'like', "%{$query}%");
                                });
                        });
                });
            })

            // Filter by rating
            ->when($rating !== 'all', function ($builder) use ($rating) {
                if ($rating === 'unrated') {
                    $builder->whereNull('rating');
                } else {
                    $builder->where('rating', (int) $rating);
                }
            });

        // Sort journal entries
        if ($sort === 'highest') {
            $entries->orderByRaw('rating IS NULL ASC')
                ->orderByDesc('rating');

        } elseif ($sort === 'lowest') {
            $entries->orderByRaw('rating IS NULL ASC')
                ->orderBy('rating');
        }

        $entries = $entries
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        // Journal summary
        $totalEntries = $user->userBooks()
            ->where(function ($builder) {
                $builder->whereNotNull('rating')
                    ->orWhereNotNull('review');
            })
            ->count();

        $reviewedBooks = $user->userBooks()
            ->whereNotNull('review')
            ->count();

        $ratedBooks = $user->userBooks()
            ->whereNotNull('rating')
            ->count();

        $averageRating = $ratedBooks > 0
            ? round(
                (float) $user->userBooks()
                    ->whereNotNull('rating')
                    ->avg('rating'),
                1
            )
            : 0;

        // Rating distribution
        $ratingDistribution = [];

        for ($star = 1; $star <= 5; $star++) {
            $ratingDistribution[$star] = $user->userBooks()
                ->where('rating', $star)
                ->count();
        }

        // Books without journal entries
        $availableBooks = $user->userBooks()
            ->with('book')
            ->whereNull('rating')
            ->whereNull('review')
            ->latest('updated_at')
            ->get();

        return view('journal.index', compact(
            'entries',
            'query',
            'rating',
            'sort',
            'totalEntries',
            'reviewedBooks',
            'ratedBooks',
            'averageRating',
            'ratingDistribution',
            'availableBooks'
        ));
    }

    // Display the journal entry form
    public function edit(Request $request, int $id)
    {
        $userBook = $request->user()
            ->userBooks()
            ->with('book')
            ->findOrFail($id);

        return view('journal.edit', compact('userBook'));
    }

    // Create or update a journal entry
    public function update(Request $request, int $id)
    {
        $userBook = $request->user()
            ->userBooks()
            ->with('book')
            ->findOrFail($id);

        $validated = $request->validate([
            'rating' => [
                'nullable',
                'integer',
                'min:1',
                'max:5',
                'required_without:review',
            ],

            'review' => [
                'nullable',
                'string',
                'max:5000',
                'required_without:rating',
            ],
        ], [
            'rating.required_without' =>
                'Please provide a rating or write a review.',

            'review.required_without' =>
                'Please write a review or provide a rating.',

            'rating.min' =>
                'The rating must be between 1 and 5 stars.',

            'rating.max' =>
                'The rating must be between 1 and 5 stars.',

            'review.max' =>
                'Your review must not exceed 5,000 characters.',
        ]);

        $hasExistingEntry =
            $userBook->rating !== null ||
            $userBook->review !== null;

        $userBook->rating = $validated['rating'] ?? null;

        $userBook->review = isset($validated['review'])
            ? trim($validated['review'])
            : null;

        if ($userBook->review === '') {
            $userBook->review = null;
        }

        $userBook->save();

        return redirect()
            ->route('journal.index')
            ->with(
                'success',
                $hasExistingEntry
                    ? 'Journal entry updated successfully!'
                    : 'Journal entry added successfully!'
            );
    }

    // Delete the journal entry without deleting the book
    public function destroy(Request $request, int $id)
    {
        $userBook = $request->user()
            ->userBooks()
            ->findOrFail($id);

        $userBook->rating = null;
        $userBook->review = null;

        $userBook->save();

        return redirect()
            ->route('journal.index')
            ->with(
                'success',
                'Journal entry removed successfully!'
            );
    }
}