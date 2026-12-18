<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LibraryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Personal Library
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = $request->user();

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
        ]);

        $query = trim($validated['q'] ?? '');
        $status = $validated['status'] ?? 'all';

        $libraryQuery = $user->userBooks()
            ->with('book');

        /*
        |--------------------------------------------------------------------------
        | Search Books
        |--------------------------------------------------------------------------
        */

        if ($query !== '') {
            $searchTerm = '%' . $query . '%';

            $libraryQuery->where(function ($builder) use ($searchTerm) {

                $builder
                    ->where('custom_title', 'like', $searchTerm)
                    ->orWhere('custom_author', 'like', $searchTerm)

                    ->orWhere(function ($titleQuery) use ($searchTerm) {
                        $titleQuery
                            ->whereNull('custom_title')
                            ->whereHas('book', function ($bookQuery) use ($searchTerm) {
                                $bookQuery->where('title', 'like', $searchTerm);
                            });
                    })

                    ->orWhere(function ($authorQuery) use ($searchTerm) {
                        $authorQuery
                            ->whereNull('custom_author')
                            ->whereHas('book', function ($bookQuery) use ($searchTerm) {
                                $bookQuery->where('author', 'like', $searchTerm);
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
            $libraryQuery->where('status', $status);
        }

        /*
        |--------------------------------------------------------------------------
        | Library Statistics
        |--------------------------------------------------------------------------
        */

        $counts = [
            'all' => $user->userBooks()->count(),

            'want_to_read' => $user->userBooks()
                ->where('status', 'want_to_read')
                ->count(),

            'reading' => $user->userBooks()
                ->where('status', 'reading')
                ->count(),

            'completed' => $user->userBooks()
                ->where('status', 'completed')
                ->count(),

            'on_hold' => $user->userBooks()
                ->where('status', 'on_hold')
                ->count(),

            'dropped' => $user->userBooks()
                ->where('status', 'dropped')
                ->count(),
        ];

        $library = $libraryQuery
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('library.index', compact(
            'library',
            'query',
            'status',
            'counts'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Add Book from Open Library
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'open_library_key' => [
                'required',
                'string',
                'regex:~^(?:/works/)?OL[0-9]+W$~',
            ],
        ]);

        $user = $request->user();

        $key = $validated['open_library_key'];

        $discoveredBooks = $request->session()
            ->get('discovered_books', []);

        $bookData = $discoveredBooks[$key] ?? null;

        if (!$bookData) {
            return back()->with(
                'error',
                'Book information is no longer available. Please search for the book again.'
            );
        }

        $publicationYear = filter_var(
            $bookData['publication_year'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 65535,
                ],
            ]
        );

        $totalPages = filter_var(
            $bookData['total_pages'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 4294967295,
                ],
            ]
        );

        $userBook = DB::transaction(function () use (
            $user,
            $key,
            $bookData,
            $publicationYear,
            $totalPages
        ) {

            $book = Book::firstOrCreate(
                [
                    'open_library_key' => $key,
                ],
                [
                    'title' => Str::substr(
                        $bookData['title'] ?? 'Untitled Book',
                        0,
                        255
                    ),

                    'author' => Str::substr(
                        $bookData['author'] ?? 'Unknown author',
                        0,
                        255
                    ),

                    'description' => $bookData['description'] ?? null,

                    'cover_url' => $bookData['cover_url'] ?? null,

                    'publication_year' => $publicationYear !== false
                        ? $publicationYear
                        : null,

                    'total_pages' => $totalPages !== false
                        ? $totalPages
                        : null,

                    'genre' => isset($bookData['genre'])
                        ? Str::substr($bookData['genre'], 0, 255)
                        : null,
                ]
            );

            return $user->userBooks()->firstOrCreate(
                [
                    'book_id' => $book->id,
                ],
                [
                    'status' => 'want_to_read',
                    'current_page' => 0,
                    'is_favorite' => false,
                    'quantity' => 1,
                ]
            );
        });

        if (!$userBook->wasRecentlyCreated) {
            return back()->with(
                'success',
                'This book is already in your personal library.'
            );
        }

        return back()->with(
            'success',
            'The book has been added to your personal library!'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Display Book Details
    |--------------------------------------------------------------------------
    */

    public function show(Request $request, int $id)
    {
        $user = $request->user();

        $userBook = $user->userBooks()
            ->with('book')
            ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Existing Reading Lists
        |--------------------------------------------------------------------------
        */

        $existingReadingLists = $user->readingLists()
            ->whereHas('books', function ($query) use ($userBook) {
                $query->where('books.id', $userBook->book_id);
            })
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Available Reading Lists
        |--------------------------------------------------------------------------
        */

        $availableReadingLists = $user->readingLists()
            ->whereDoesntHave('books', function ($query) use ($userBook) {
                $query->where('books.id', $userBook->book_id);
            })
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Favorite Quotes
        |--------------------------------------------------------------------------
        */

        $favoriteQuotes = $user->favoriteQuotes()
            ->where('book_id', $userBook->book_id)
            ->latest('created_at')
            ->orderByDesc('id')
            ->get();

        return view('library.show', compact(
            'userBook',
            'existingReadingLists',
            'availableReadingLists',
            'favoriteQuotes'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Reading Progress
    |--------------------------------------------------------------------------
    */

    public function edit(Request $request, int $id)
    {
        $userBook = $request->user()
            ->userBooks()
            ->with('book')
            ->findOrFail($id);

        return view('library.edit', compact('userBook'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Reading Progress
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, int $id)
    {
        $userBook = $request->user()
            ->userBooks()
            ->with('book')
            ->findOrFail($id);

        $totalPages = $userBook->display_total_pages;

        $pageRules = [
            'required',
            'integer',
            'min:0',
            'max:4294967295',
        ];

        if ($totalPages > 0) {
            $pageRules[] = 'max:' . $totalPages;
        }

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'want_to_read',
                    'reading',
                    'completed',
                    'on_hold',
                    'dropped',
                ]),
            ],

            'current_page' => $pageRules,
        ]);

        $status = $validated['status'];

        $currentPage = (int) $validated['current_page'];

        $startedAt = $userBook->started_at;

        $finishedAt = $userBook->finished_at;

        /*
        |--------------------------------------------------------------------------
        | Automatically Manage Reading Dates
        |--------------------------------------------------------------------------
        */

        switch ($status) {

            case 'want_to_read':

                $currentPage = 0;
                $startedAt = null;
                $finishedAt = null;

                break;

            case 'reading':

                $startedAt = $startedAt ?? now()->toDateString();
                $finishedAt = null;

                break;

            case 'completed':

                $startedAt = $startedAt ?? now()->toDateString();
                $finishedAt = $finishedAt ?? now()->toDateString();

                if ($totalPages > 0) {
                    $currentPage = (int) $totalPages;
                }

                break;

            case 'on_hold':
            case 'dropped':

                $finishedAt = null;

                break;
        }

        $userBook->update([
            'status' => $status,
            'current_page' => $currentPage,
            'started_at' => $startedAt,
            'finished_at' => $finishedAt,
        ]);

        return redirect()
            ->route('library.show', $userBook->id)
            ->with(
                'success',
                'Your reading progress has been updated!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Personalized Book Details
    |--------------------------------------------------------------------------
    */

    public function editDetails(Request $request, int $id)
    {
        $userBook = $request->user()
            ->userBooks()
            ->with('book')
            ->findOrFail($id);

        return view('library.edit-details', compact('userBook'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Personalized Book Details
    |--------------------------------------------------------------------------
    */

    public function updateDetails(Request $request, int $id)
    {
        $userBook = $request->user()
            ->userBooks()
            ->with('book')
            ->findOrFail($id);

        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Customized Book Information
            |--------------------------------------------------------------------------
            */

            'custom_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'custom_author' => [
                'nullable',
                'string',
                'max:255',
            ],

            'custom_description' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'custom_cover_url' => [
                'nullable',
                'url:http,https',
                'max:2048',
            ],

            'custom_publication_year' => [
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],

            'custom_total_pages' => [
                'nullable',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            'custom_genre' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | Cover Image Upload
            |--------------------------------------------------------------------------
            */

            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:max_width=5000,max_height=5000',
            ],

            'remove_cover' => [
                'nullable',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Edition Information
            |--------------------------------------------------------------------------
            */

            'edition' => [
                'nullable',
                'string',
                'max:255',
            ],

            'publisher' => [
                'nullable',
                'string',
                'max:255',
            ],

            'isbn' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9Xx -]+$/',
            ],

            /*
            |--------------------------------------------------------------------------
            | Personal Copy Information
            |--------------------------------------------------------------------------
            */

            'book_format' => [
                'nullable',
                Rule::in([
                    'paperback',
                    'hardcover',
                    'ebook',
                    'kindle',
                    'audiobook',
                    'other',
                ]),
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],

            'acquisition_type' => [
                'nullable',
                Rule::in([
                    'purchased',
                    'gift',
                    'borrowed',
                    'free',
                    'other',
                ]),
            ],

            /*
            |--------------------------------------------------------------------------
            | Purchase Information
            |--------------------------------------------------------------------------
            */

            'purchase_date' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'purchase_price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
                'decimal:0,2',
            ],

            'purchased_from' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | Personal Notes
            |--------------------------------------------------------------------------
            */

            'personal_notes' => [
                'nullable',
                'string',
                'max:10000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Clear Purchase Information if Not Purchased
        |--------------------------------------------------------------------------
        */

        if (($validated['acquisition_type'] ?? null) !== 'purchased') {

            $validated['purchase_date'] = null;
            $validated['purchase_price'] = null;
            $validated['purchased_from'] = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Prepare Cover Image Changes
        |--------------------------------------------------------------------------
        */

        $oldCoverPath = $userBook->cover_image;

        $newCoverPath = null;

        $removeCover = $request->boolean('remove_cover');

        unset(
            $validated['cover_image'],
            $validated['remove_cover']
        );

        /*
        |--------------------------------------------------------------------------
        | Update Personal Book Information
        |--------------------------------------------------------------------------
        */

        $userBook->fill($validated);

        $totalPages = $userBook->display_total_pages;

        /*
        |--------------------------------------------------------------------------
        | Validate Existing Reading Progress
        |--------------------------------------------------------------------------
        */

        if (
            $userBook->status === 'completed'
            && $totalPages > 0
        ) {

            $userBook->current_page = (int) $totalPages;

        } elseif (
            $totalPages > 0
            && $userBook->current_page > $totalPages
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'custom_total_pages' =>
                        'The total number of pages cannot be lower than your current reading progress.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Upload or Remove Cover Image
        |--------------------------------------------------------------------------
        */

        try {

            if ($request->hasFile('cover_image')) {

                $newCoverPath = $request
                    ->file('cover_image')
                    ->store('book-covers', 'public');

                if (!$newCoverPath) {
                    throw new \RuntimeException(
                        'The cover image could not be uploaded.'
                    );
                }

                $userBook->cover_image = $newCoverPath;

            } elseif ($removeCover) {

                $userBook->cover_image = null;
            }

            $userBook->save();

        } catch (\Throwable $exception) {

            if ($newCoverPath) {
                Storage::disk('public')->delete($newCoverPath);
            }

            throw $exception;
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Previous Cover After Successful Update
        |--------------------------------------------------------------------------
        */

        if (
            $oldCoverPath
            && $oldCoverPath !== $userBook->cover_image
        ) {

            Storage::disk('public')->delete($oldCoverPath);
        }

        return redirect()
            ->route('library.show', $userBook->id)
            ->with(
                'success',
                'Your book details have been updated!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Display Manual Book Entry Form
    |--------------------------------------------------------------------------
    */

    public function createManual()
    {
        return view('library.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Store Manually Added Book
    |--------------------------------------------------------------------------
    */

    public function storeManual(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Basic Book Information
            |--------------------------------------------------------------------------
            */

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'author' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'cover_url' => [
                'nullable',
                'url:http,https',
                'max:2048',
            ],

            'publication_year' => [
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],

            'total_pages' => [
                'nullable',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            'genre' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | Cover Image Upload
            |--------------------------------------------------------------------------
            */

            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:max_width=5000,max_height=5000',
            ],

            /*
            |--------------------------------------------------------------------------
            | Edition Information
            |--------------------------------------------------------------------------
            */

            'edition' => [
                'nullable',
                'string',
                'max:255',
            ],

            'publisher' => [
                'nullable',
                'string',
                'max:255',
            ],

            'isbn' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9Xx -]+$/',
            ],

            /*
            |--------------------------------------------------------------------------
            | Personal Copy Information
            |--------------------------------------------------------------------------
            */

            'book_format' => [
                'nullable',
                Rule::in([
                    'paperback',
                    'hardcover',
                    'ebook',
                    'kindle',
                    'audiobook',
                    'other',
                ]),
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],

            'acquisition_type' => [
                'nullable',
                Rule::in([
                    'purchased',
                    'gift',
                    'borrowed',
                    'free',
                    'other',
                ]),
            ],

            /*
            |--------------------------------------------------------------------------
            | Purchase Information
            |--------------------------------------------------------------------------
            */

            'purchase_date' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'purchase_price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
                'decimal:0,2',
            ],

            'purchased_from' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | Personal Notes
            |--------------------------------------------------------------------------
            */

            'personal_notes' => [
                'nullable',
                'string',
                'max:10000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Clear Unnecessary Purchase Information
        |--------------------------------------------------------------------------
        */

        if (($validated['acquisition_type'] ?? null) !== 'purchased') {

            $validated['purchase_date'] = null;
            $validated['purchase_price'] = null;
            $validated['purchased_from'] = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Upload Book Cover
        |--------------------------------------------------------------------------
        */

        $coverPath = null;

        try {

            if ($request->hasFile('cover_image')) {

                $coverPath = $request
                    ->file('cover_image')
                    ->store('book-covers', 'public');

                if (!$coverPath) {
                    throw new \RuntimeException(
                        'The cover image could not be uploaded.'
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Create Book and Personal Library Record
            |--------------------------------------------------------------------------
            */

            $userBook = DB::transaction(function () use (
                $user,
                $validated,
                $coverPath
            ) {

                $book = Book::create([

                    'open_library_key' => 'manual:' . Str::uuid(),

                    'title' => $validated['title'],

                    'author' => $validated['author'] ?? null,

                    'description' => $validated['description'] ?? null,

                    'publication_year' =>
                        $validated['publication_year'] ?? null,

                    'total_pages' =>
                        $validated['total_pages'] ?? null,

                    'genre' => $validated['genre'] ?? null,
                ]);

                return $user->userBooks()->create([

                    'book_id' => $book->id,

                    'status' => 'want_to_read',

                    'current_page' => 0,

                    'is_favorite' => false,

                    'custom_cover_url' =>
                        $validated['cover_url'] ?? null,

                    'cover_image' => $coverPath,

                    'custom_total_pages' =>
                        $validated['total_pages'] ?? null,

                    'edition' =>
                        $validated['edition'] ?? null,

                    'publisher' =>
                        $validated['publisher'] ?? null,

                    'isbn' =>
                        $validated['isbn'] ?? null,

                    'book_format' =>
                        $validated['book_format'] ?? null,

                    'quantity' =>
                        $validated['quantity'],

                    'acquisition_type' =>
                        $validated['acquisition_type'] ?? null,

                    'purchase_date' =>
                        $validated['purchase_date'] ?? null,

                    'purchase_price' =>
                        $validated['purchase_price'] ?? null,

                    'purchased_from' =>
                        $validated['purchased_from'] ?? null,

                    'personal_notes' =>
                        $validated['personal_notes'] ?? null,
                ]);
            });

        } catch (\Throwable $exception) {

            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('library.show', $userBook->id)
            ->with(
                'success',
                'Your book has been added to your personal library!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Remove Book from Personal Library
    |--------------------------------------------------------------------------
    */

    public function destroy(Request $request, int $id)
    {
        $userBook = $request->user()
            ->userBooks()
            ->findOrFail($id);

        $coverPath = $userBook->cover_image;

        /*
         * Remove only the personal library record.
         *
         * The original book, reading list associations,
         * and previously saved favorite quotes are preserved.
         */

        $userBook->delete();

        if ($coverPath) {
            Storage::disk('public')->delete($coverPath);
        }

        return redirect()
            ->route('library.index')
            ->with(
                'success',
                'The book has been removed from your personal library.'
            );
    }
}
