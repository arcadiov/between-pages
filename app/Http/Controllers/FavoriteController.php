<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FavoriteController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Favorite Books
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],

            'status' => [
                'nullable',
                Rule::in([
                    'all',
                    'want_to_read',
                    'reading',
                    'completed',
                    'on_hold',
                    'dropped',
                ]),
            ],

            'sort' => [
                'nullable',
                Rule::in([
                    'recent',
                    'title_asc',
                    'title_desc',
                    'highest_rated',
                ]),
            ],
        ]);

        $user = $request->user();

        $query = trim($validated['q'] ?? '');
        $status = $validated['status'] ?? 'all';
        $sort = $validated['sort'] ?? 'recent';

        /*
        |--------------------------------------------------------------------------
        | Favorite Books Query
        |--------------------------------------------------------------------------
        */

        $favoritesQuery = $user->userBooks()
            ->with('book')
            ->where('is_favorite', true);

        /*
        |--------------------------------------------------------------------------
        | Search by Title or Author
        |--------------------------------------------------------------------------
        */

        if ($query !== '') {

            $favoritesQuery->where(function ($builder) use ($query) {

                $builder
                    ->where('custom_title', 'like', '%' . $query . '%')

                    ->orWhere('custom_author', 'like', '%' . $query . '%')

                    ->orWhere(function ($subQuery) use ($query) {

                        $subQuery
                            ->whereNull('custom_title')
                            ->whereHas('book', function ($bookQuery) use ($query) {

                                $bookQuery->where(
                                    'title',
                                    'like',
                                    '%' . $query . '%'
                                );

                            });

                    })

                    ->orWhere(function ($subQuery) use ($query) {

                        $subQuery
                            ->whereNull('custom_author')
                            ->whereHas('book', function ($bookQuery) use ($query) {

                                $bookQuery->where(
                                    'author',
                                    'like',
                                    '%' . $query . '%'
                                );

                            });

                    });

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Filter by Reading Status
        |--------------------------------------------------------------------------
        */

        if ($status !== 'all') {

            $favoritesQuery->where('status', $status);

        }

        /*
        |--------------------------------------------------------------------------
        | Sorting Options
        |--------------------------------------------------------------------------
        */

        switch ($sort) {

            case 'title_asc':

                $favoritesQuery->orderByRaw(
                    'COALESCE(user_books.custom_title, (
                        SELECT books.title
                        FROM books
                        WHERE books.id = user_books.book_id
                    )) ASC'
                );

                break;

            case 'title_desc':

                $favoritesQuery->orderByRaw(
                    'COALESCE(user_books.custom_title, (
                        SELECT books.title
                        FROM books
                        WHERE books.id = user_books.book_id
                    )) DESC'
                );

                break;

            case 'highest_rated':

                $favoritesQuery
                    ->orderByRaw('rating IS NULL ASC')
                    ->orderByDesc('rating')
                    ->orderByDesc('favorited_at');

                break;

            default:

                $favoritesQuery
                    ->orderByRaw('favorited_at IS NULL ASC')
                    ->orderByDesc('favorited_at');

                break;

        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $favorites = $favoritesQuery
            ->orderByDesc('user_books.id')
            ->paginate(12)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Favorites Summary
        |--------------------------------------------------------------------------
        */

        $totalFavorites = $user->userBooks()
            ->where('is_favorite', true)
            ->count();

        $completedFavorites = $user->userBooks()
            ->where('is_favorite', true)
            ->where('status', 'completed')
            ->count();

        $readingFavorites = $user->userBooks()
            ->where('is_favorite', true)
            ->where('status', 'reading')
            ->count();

        $ratedFavorites = $user->userBooks()
            ->where('is_favorite', true)
            ->whereNotNull('rating')
            ->count();

        $averageRating = $user->userBooks()
            ->where('is_favorite', true)
            ->whereNotNull('rating')
            ->avg('rating');

        $averageRating = $averageRating !== null
            ? round((float) $averageRating, 1)
            : null;

        /*
        |--------------------------------------------------------------------------
        | Reading Status Counts
        |--------------------------------------------------------------------------
        */

        $counts = [
            'all' => $totalFavorites,
        ];

        foreach ([
            'want_to_read',
            'reading',
            'completed',
            'on_hold',
            'dropped',
        ] as $readingStatus) {

            $counts[$readingStatus] = $user->userBooks()
                ->where('is_favorite', true)
                ->where('status', $readingStatus)
                ->count();

        }

        /*
        |--------------------------------------------------------------------------
        | Return Favorites Interface
        |--------------------------------------------------------------------------
        */

        return view('favorites.index', compact(
            'favorites',
            'query',
            'status',
            'sort',
            'totalFavorites',
            'completedFavorites',
            'readingFavorites',
            'ratedFavorites',
            'averageRating',
            'counts'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Add or Remove Favorite
    |--------------------------------------------------------------------------
    */

    public function toggle(Request $request, int $id)
    {
        $userBook = $request->user()
            ->userBooks()
            ->with('book')
            ->findOrFail($id);

        $isFavorite = !$userBook->is_favorite;

        $userBook->update([
            'is_favorite' => $isFavorite,

            'favorited_at' => $isFavorite
                ? now()
                : null,
        ]);

        $message = $isFavorite
            ? 'Book added to your favorites!'
            : 'Book removed from your favorites!';

        return back()->with('success', $message);
    }

    /*
    |--------------------------------------------------------------------------
    | Remove Book from Favorites
    |--------------------------------------------------------------------------
    */

    public function destroy(Request $request, int $id)
    {
        $userBook = $request->user()
            ->userBooks()
            ->findOrFail($id);

        $userBook->update([
            'is_favorite' => false,
            'favorited_at' => null,
        ]);

        return redirect()
            ->route('favorites.index')
            ->with(
                'success',
                'Book removed from your favorites!'
            );
    }
}