<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FavoriteQuoteController extends Controller
{
    /**
     * Display the user's favorite quotes.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'book_id' => ['nullable', 'integer', 'min:1'],
            'sort' => [
                'nullable',
                Rule::in(['newest', 'oldest']),
            ],
        ]);

        $query = trim($validated['q'] ?? '');
        $bookId = $validated['book_id'] ?? null;
        $sort = $validated['sort'] ?? 'newest';

        /*
        |--------------------------------------------------------------------------
        | Retrieve Personal Library
        |--------------------------------------------------------------------------
        */

        $personalBooks = $user->userBooks()
            ->with('book')
            ->get()
            ->keyBy('book_id');

        /*
        |--------------------------------------------------------------------------
        | Quote Statistics
        |--------------------------------------------------------------------------
        */

        $totalQuotes = $user->favoriteQuotes()->count();

        $booksWithQuotes = $user->favoriteQuotes()
            ->distinct()
            ->count('book_id');

        /*
        |--------------------------------------------------------------------------
        | Books Available for Filtering
        |--------------------------------------------------------------------------
        */

        $filterBooks = $user->favoriteQuotes()
            ->with('book')
            ->get()
            ->unique('book_id')
            ->map(function ($quote) use ($personalBooks) {

                $personalBook = $personalBooks->get(
                    $quote->book_id
                );

                return [
                    'id' => $quote->book_id,

                    'title' => $personalBook?->display_title
                        ?? $quote->book->title,
                ];
            })
            ->sortBy('title', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Retrieve Favorite Quotes
        |--------------------------------------------------------------------------
        */

        $quotesQuery = $user->favoriteQuotes()
            ->with('book');

        /*
        |--------------------------------------------------------------------------
        | Search Quotes
        |--------------------------------------------------------------------------
        */

        if ($query !== '') {

            $searchTerm = '%' . $query . '%';

            $matchingBookIds = $personalBooks
                ->filter(function ($personalBook) use ($query) {

                    return mb_stripos(
                        (string) $personalBook->display_title,
                        $query
                    ) !== false

                    || mb_stripos(
                        (string) $personalBook->display_author,
                        $query
                    ) !== false;
                })
                ->keys()
                ->all();

            $quotesQuery->where(function ($builder) use (
                $searchTerm,
                $matchingBookIds
            ) {

                $builder->where('quote', 'like', $searchTerm)

                    ->orWhere('notes', 'like', $searchTerm)

                    ->orWhereHas('book', function ($bookQuery) use (
                        $searchTerm
                    ) {

                        $bookQuery
                            ->where('title', 'like', $searchTerm)
                            ->orWhere('author', 'like', $searchTerm);
                    });

                if (!empty($matchingBookIds)) {

                    $builder->orWhereIn(
                        'book_id',
                        $matchingBookIds
                    );
                }
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filter by Book
        |--------------------------------------------------------------------------
        */

        if ($bookId !== null) {

            $quotesQuery->where('book_id', $bookId);
        }

        /*
        |--------------------------------------------------------------------------
        | Sort Quotes
        |--------------------------------------------------------------------------
        */

        if ($sort === 'oldest') {

            $quotesQuery
                ->oldest('created_at')
                ->orderBy('id');

        } else {

            $quotesQuery
                ->latest('created_at')
                ->orderByDesc('id');
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $quotes = $quotesQuery
            ->paginate(12)
            ->withQueryString();

        return view('quotes.index', compact(
            'quotes',
            'query',
            'bookId',
            'sort',
            'totalQuotes',
            'booksWithQuotes',
            'filterBooks',
            'personalBooks'
        ));
    }

    /**
     * Show the form for creating a favorite quote.
     */
    public function create(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'book_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $selectedBookId = $validated['book_id'] ?? null;

        $books = $user->userBooks()
            ->with('book')
            ->get()
            ->sortBy(
                'display_title',
                SORT_NATURAL | SORT_FLAG_CASE
            )
            ->values();

        // Only allow preselection of a book in the user's library.
        if (
            $selectedBookId !== null
            && !$books->contains('book_id', $selectedBookId)
        ) {
            abort(404);
        }

        return view('quotes.create', compact(
            'books',
            'selectedBookId'
        ));
    }

    /**
     * Store a new favorite quote.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([

            'book_id' => [
                'required',
                'integer',
                'min:1',
            ],

            'quote' => [
                'required',
                'string',
                'max:5000',
            ],

            'page_number' => [
                'nullable',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Verify Book Ownership
        |--------------------------------------------------------------------------
        */

        $personalBook = $user->userBooks()
            ->with('book')
            ->where('book_id', $validated['book_id'])
            ->first();

        if (!$personalBook) {

            return back()
                ->withInput()
                ->withErrors([
                    'book_id' => 'Please select a book from your personal library.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Page Number
        |--------------------------------------------------------------------------
        */

        $totalPages = $personalBook->display_total_pages;

        $pageNumber = $validated['page_number'] ?? null;

        if (
            $pageNumber !== null
            && $totalPages > 0
            && $pageNumber > $totalPages
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'page_number' =>
                        'The page number cannot exceed the recorded total pages of this book.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Save Favorite Quote
        |--------------------------------------------------------------------------
        */

        $user->favoriteQuotes()->create([

            'book_id' => $validated['book_id'],

            'quote' => trim($validated['quote']),

            'page_number' => $pageNumber,

            'notes' => filled($validated['notes'] ?? null)
                ? trim($validated['notes'])
                : null,

        ]);

        return redirect()
            ->route('quotes.index')
            ->with(
                'success',
                'Your favorite quote has been saved!'
            );
    }

    /**
     * Show the form for editing a favorite quote.
     */
    public function edit(Request $request, int $id)
    {
        $user = $request->user();

        $favoriteQuote = $user->favoriteQuotes()
            ->with('book')
            ->findOrFail($id);

        $books = $user->userBooks()
            ->with('book')
            ->get()
            ->sortBy(
                'display_title',
                SORT_NATURAL | SORT_FLAG_CASE
            )
            ->values();

        $personalBook = $books->firstWhere(
            'book_id',
            $favoriteQuote->book_id
        );

        return view('quotes.edit', compact(
            'favoriteQuote',
            'books',
            'personalBook'
        ));
    }

    /**
     * Update an existing favorite quote.
     */
    public function update(Request $request, int $id)
    {
        $user = $request->user();

        $favoriteQuote = $user->favoriteQuotes()
            ->with('book')
            ->findOrFail($id);

        $validated = $request->validate([

            'book_id' => [
                'required',
                'integer',
                'min:1',
            ],

            'quote' => [
                'required',
                'string',
                'max:5000',
            ],

            'page_number' => [
                'nullable',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Verify Selected Book
        |--------------------------------------------------------------------------
        */

        $selectedBookId = (int) $validated['book_id'];

        $personalBook = $user->userBooks()
            ->with('book')
            ->where('book_id', $selectedBookId)
            ->first();

        /*
         * Allow the original associated book even if it
         * has already been removed from My Library.
         */

        if (
            !$personalBook
            && $selectedBookId !== (int) $favoriteQuote->book_id
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'book_id' => 'Please select a book from your personal library.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Page Number
        |--------------------------------------------------------------------------
        */

        $totalPages = $personalBook
            ? $personalBook->display_total_pages
            : $favoriteQuote->book->total_pages;

        $pageNumber = $validated['page_number'] ?? null;

        if (
            $pageNumber !== null
            && $totalPages > 0
            && $pageNumber > $totalPages
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'page_number' =>
                        'The page number cannot exceed the recorded total pages of this book.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Update Favorite Quote
        |--------------------------------------------------------------------------
        */

        $favoriteQuote->update([

            'book_id' => $selectedBookId,

            'quote' => trim($validated['quote']),

            'page_number' => $pageNumber,

            'notes' => filled($validated['notes'] ?? null)
                ? trim($validated['notes'])
                : null,

        ]);

        return redirect()
            ->route('quotes.index')
            ->with(
                'success',
                'Your favorite quote has been updated!'
            );
    }

    /**
     * Delete a favorite quote.
     */
    public function destroy(Request $request, int $id)
    {
        $favoriteQuote = $request->user()
            ->favoriteQuotes()
            ->findOrFail($id);

        $favoriteQuote->delete();

        return redirect()
            ->route('quotes.index')
            ->with(
                'success',
                'Your favorite quote has been removed.'
            );
    }
}