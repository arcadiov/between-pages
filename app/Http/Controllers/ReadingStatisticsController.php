<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReadingStatisticsController extends Controller
{
    /**
     * Display the user's reading statistics.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $currentYear = now()->year;

        $validated = $request->validate([
            'year' => [
                'nullable',
                'integer',
                'min:1900',
                'max:' . $currentYear,
            ],
        ]);

        $year = (int) ($validated['year'] ?? $currentYear);

        // Retrieve the user's personal library
        $library = $user->userBooks()
            ->with('book')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Overall Library Statistics
        |--------------------------------------------------------------------------
        */

        $totalBooks = $library->count();

        $totalCopies = $library->sum(function ($userBook) {
            return $userBook->quantity ?? 1;
        });

        $completedBooks = $library
            ->where('status', 'completed')
            ->count();

        $readingBooks = $library
            ->where('status', 'reading')
            ->count();

        $favoriteBooks = $library
            ->where('is_favorite', true)
            ->count();

        $totalPagesRead = $library->sum(function ($userBook) {
            return (int) $userBook->current_page;
        });

        $ratedBooks = $library
            ->whereNotNull('rating');

        $averageRating = $ratedBooks->isNotEmpty()
            ? round($ratedBooks->avg('rating'), 1)
            : null;

        $totalReviews = $library
            ->filter(function ($userBook) {
                return filled($userBook->review);
            })
            ->count();

        $completionRate = $totalBooks > 0
            ? round(($completedBooks / $totalBooks) * 100, 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Book Spending Statistics
        |--------------------------------------------------------------------------
        */

        $purchasedBooks = $library
            ->where('acquisition_type', 'purchased');

        $totalSpending = round(
            $purchasedBooks->sum('purchase_price'),
            2
        );

        $purchasedCopies = $purchasedBooks
            ->sum('quantity');

        /*
        |--------------------------------------------------------------------------
        | Reading Status Distribution
        |--------------------------------------------------------------------------
        */

        $statusLabels = [
            'want_to_read' => 'Want to Read',
            'reading' => 'Reading',
            'completed' => 'Completed',
            'on_hold' => 'On Hold',
            'dropped' => 'Dropped',
        ];

        $statusDistribution = [];

        foreach ($statusLabels as $status => $label) {
            $statusDistribution[$label] = $library
                ->where('status', $status)
                ->count();
        }

        /*
        |--------------------------------------------------------------------------
        | Genre Distribution
        |--------------------------------------------------------------------------
        */

        $genreDistribution = $library
            ->groupBy(function ($userBook) {
                $genre = trim(
                    (string) $userBook->display_genre
                );

                return $genre !== ''
                    ? mb_convert_case(
                        $genre,
                        MB_CASE_TITLE,
                        'UTF-8'
                    )
                    : 'Unspecified';
            })
            ->map(function ($books) {
                return $books->count();
            })
            ->sortDesc();

        // Display the five most common genres
        $topGenres = $genreDistribution->take(5);

        $remainingGenres = $genreDistribution
            ->slice(5)
            ->sum();

        if ($remainingGenres > 0) {
            $topGenres->put(
                'Other Genres',
                $topGenres->get('Other Genres', 0)
                    + $remainingGenres
            );
        }

        $favoriteGenre = $genreDistribution
            ->except(['Unspecified'])
            ->keys()
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Book Format Distribution
        |--------------------------------------------------------------------------
        */

        $formatLabels = [
            'paperback' => 'Paperback',
            'hardcover' => 'Hardcover',
            'ebook' => 'eBook',
            'kindle' => 'Kindle',
            'audiobook' => 'Audiobook',
            'other' => 'Other',
        ];

        $formatDistribution = [];

        foreach ($formatLabels as $format => $label) {
            $formatDistribution[$label] = $library
                ->where('book_format', $format)
                ->sum('quantity');
        }

        $formatDistribution['Unspecified'] = $library
            ->whereNull('book_format')
            ->sum('quantity');

        /*
        |--------------------------------------------------------------------------
        | Rating Distribution
        |--------------------------------------------------------------------------
        */

        $ratingDistribution = [];

        for ($rating = 1; $rating <= 5; $rating++) {
            $ratingDistribution[$rating] = $library
                ->where('rating', $rating)
                ->count();
        }

        /*
        |--------------------------------------------------------------------------
        | Acquisition Type Distribution
        |--------------------------------------------------------------------------
        */

        $acquisitionLabels = [
            'purchased' => 'Purchased',
            'gift' => 'Gift',
            'borrowed' => 'Borrowed',
            'free' => 'Free',
            'other' => 'Other',
        ];

        $acquisitionDistribution = [];

        foreach ($acquisitionLabels as $type => $label) {
            $acquisitionDistribution[$label] = $library
                ->where('acquisition_type', $type)
                ->sum('quantity');
        }

        $acquisitionDistribution['Unspecified'] = $library
            ->whereNull('acquisition_type')
            ->sum('quantity');

        /*
        |--------------------------------------------------------------------------
        | Monthly Reading Activity
        |--------------------------------------------------------------------------
        */

        $monthLabels = [
            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'May',
            'Jun',
            'Jul',
            'Aug',
            'Sep',
            'Oct',
            'Nov',
            'Dec',
        ];

        $monthlyCompleted = array_fill(0, 12, 0);

        $completedInSelectedYear = $library
            ->filter(function ($userBook) use ($year) {
                return $userBook->status === 'completed'
                    && $userBook->finished_at !== null
                    && $userBook->finished_at->year === $year;
            });

        foreach ($completedInSelectedYear as $userBook) {
            $monthIndex = $userBook->finished_at->month - 1;

            $monthlyCompleted[$monthIndex]++;
        }

        $yearlyCompleted = $completedInSelectedYear->count();

        /*
        |--------------------------------------------------------------------------
        | Monthly Book Spending
        |--------------------------------------------------------------------------
        */

        $monthlySpending = array_fill(0, 12, 0);

        $purchasesInSelectedYear = $purchasedBooks
            ->filter(function ($userBook) use ($year) {
                return $userBook->purchase_date !== null
                    && $userBook->purchase_date->year === $year;
            });

        foreach ($purchasesInSelectedYear as $userBook) {
            $monthIndex = $userBook->purchase_date->month - 1;

            $monthlySpending[$monthIndex] +=
                (float) ($userBook->purchase_price ?? 0);
        }

        $monthlySpending = array_map(function ($amount) {
            return round($amount, 2);
        }, $monthlySpending);

        $yearlySpending = round(
            array_sum($monthlySpending),
            2
        );

        $yearlyPurchasedCopies = $purchasesInSelectedYear
            ->sum('quantity');

        /*
        |--------------------------------------------------------------------------
        | Reading Goal Statistics
        |--------------------------------------------------------------------------
        */

        $readingGoal = $user->readingGoals()
            ->where('year', $year)
            ->first();

        $goalTarget = $readingGoal?->target_books ?? 0;

        $goalProgress = $goalTarget > 0
            ? min(
                100,
                (int) round(
                    ($yearlyCompleted / $goalTarget) * 100
                )
            )
            : 0;

        $remainingGoalBooks = max(
            0,
            $goalTarget - $yearlyCompleted
        );

        $goalAchieved = $readingGoal !== null
            && $yearlyCompleted >= $goalTarget;

        /*
        |--------------------------------------------------------------------------
        | Most Productive Reading Month
        |--------------------------------------------------------------------------
        */

        $highestMonthlyCompleted = max($monthlyCompleted);

        $bestReadingMonth = null;

        if ($highestMonthlyCompleted > 0) {
            $bestMonthIndex = array_search(
                $highestMonthlyCompleted,
                $monthlyCompleted,
                true
            );

            $bestReadingMonth = $monthLabels[$bestMonthIndex];
        }

        /*
        |--------------------------------------------------------------------------
        | Available Years
        |--------------------------------------------------------------------------
        */

        $availableYears = collect([$currentYear, $year])
            ->merge(
                $library
                    ->whereNotNull('finished_at')
                    ->map(function ($userBook) {
                        return $userBook->finished_at->year;
                    })
            )
            ->merge(
                $library
                    ->whereNotNull('purchase_date')
                    ->map(function ($userBook) {
                        return $userBook->purchase_date->year;
                    })
            )
            ->merge(
                $user->readingGoals()->pluck('year')
            )
            ->map(function ($value) {
                return (int) $value;
            })
            ->filter(function ($value) use ($currentYear) {
                return $value >= 1900
                    && $value <= $currentYear;
            })
            ->unique()
            ->sortDesc()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Prepare Chart.js Datasets
        |--------------------------------------------------------------------------
        */

        $chartData = [

            'monthlyReading' => [
                'labels' => $monthLabels,
                'data' => $monthlyCompleted,
            ],

            'monthlySpending' => [
                'labels' => $monthLabels,
                'data' => $monthlySpending,
            ],

            'readingStatus' => [
                'labels' => array_keys($statusDistribution),
                'data' => array_values($statusDistribution),
            ],

            'genres' => [
                'labels' => $topGenres->keys()->values()->all(),
                'data' => $topGenres->values()->all(),
            ],

            'formats' => [
                'labels' => array_keys($formatDistribution),
                'data' => array_values($formatDistribution),
            ],

            'ratings' => [
                'labels' => [
                    '1 Star',
                    '2 Stars',
                    '3 Stars',
                    '4 Stars',
                    '5 Stars',
                ],
                'data' => array_values($ratingDistribution),
            ],

            'acquisition' => [
                'labels' => array_keys($acquisitionDistribution),
                'data' => array_values($acquisitionDistribution),
            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | Return Statistics Page
        |--------------------------------------------------------------------------
        */

        return view('statistics.index', compact(
            'year',
            'currentYear',
            'availableYears',
            'totalBooks',
            'totalCopies',
            'completedBooks',
            'readingBooks',
            'favoriteBooks',
            'totalPagesRead',
            'averageRating',
            'totalReviews',
            'completionRate',
            'totalSpending',
            'purchasedCopies',
            'favoriteGenre',
            'yearlyCompleted',
            'yearlySpending',
            'yearlyPurchasedCopies',
            'readingGoal',
            'goalTarget',
            'goalProgress',
            'remainingGoalBooks',
            'goalAchieved',
            'bestReadingMonth',
            'highestMonthlyCompleted',
            'chartData'
        ));
    }
}