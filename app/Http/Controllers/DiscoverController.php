<?php

namespace App\Http\Controllers;

use App\Services\OpenLibraryService;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class DiscoverController extends Controller
{
    public function index(Request $request, OpenLibraryService $openLibrary)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = trim($validated['q'] ?? '');
        $page = (int) ($validated['page'] ?? 1);

        $books = [];
        $total = 0;
        $perPage = 12;
        $error = null;

        $libraryKeys = $request->user()
            ->userBooks()
            ->join('books', 'user_books.book_id', '=', 'books.id')
            ->pluck('books.open_library_key')
            ->all();

        if ($query !== '') {
            try {
                $results = $openLibrary->searchBooks($query, $page);

                $books = $results['books'];
                $total = $results['total'];
                $perPage = $results['per_page'];

                $cachedBooks = $request->session()->get(
                    'discovered_books',
                    []
                );

                foreach ($books as $book) {
                    unset($cachedBooks[$book['open_library_key']]);
                    $cachedBooks[$book['open_library_key']] = $book;
                }

                $request->session()->put(
                    'discovered_books',
                    array_slice($cachedBooks, -120, null, true)
                );

            } catch (ConnectionException | RequestException $exception) {
                report($exception);

                $error = 'Unable to connect to Open Library at the moment. Please try again later.';
            }
        }

        $totalPages = min(100, max(1, (int) ceil($total / $perPage)));

        return view('discover.index', compact(
            'query',
            'books',
            'total',
            'page',
            'perPage',
            'totalPages',
            'libraryKeys',
            'error'
        ));
    }
}