<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenLibraryService
{
    private const BASE_URL = 'https://openlibrary.org';

    private const COVER_URL = 'https://covers.openlibrary.org/b/id/';

    public function searchBooks(string $query, int $page = 1): array
    {
        $response = Http::acceptJson()
            ->connectTimeout(5)
            ->timeout(15)
            ->get(self::BASE_URL . '/search.json', [
                'q' => $query,
                'page' => max(1, $page),
                'limit' => 12,
                'fields' => implode(',', [
                    'key',
                    'title',
                    'author_name',
                    'cover_i',
                    'first_publish_year',
                    'number_of_pages_median',
                    'subject',
                ]),
            ]);

        $response->throw();

        $data = $response->json();

        $books = collect($data['docs'] ?? [])
            ->filter(fn ($book) =>
                !empty($book['key']) && !empty($book['title'])
            )
            ->map(fn ($book) => $this->formatBook($book))
            ->values()
            ->all();

        return [
            'books' => $books,
            'total' => (int) ($data['numFound'] ?? 0),
            'page' => $page,
            'per_page' => 12,
        ];
    }

    private function formatBook(array $book): array
    {
        return [
            'open_library_key' => $book['key'],

            'title' => $book['title'],

            'author' => !empty($book['author_name'])
                ? implode(', ', $book['author_name'])
                : 'Unknown author',

            'cover_url' => !empty($book['cover_i'])
                ? self::COVER_URL . $book['cover_i'] . '-M.jpg?default=false'
                : null,

            'publication_year' =>
                $book['first_publish_year'] ?? null,

            'total_pages' =>
                $book['number_of_pages_median'] ?? null,

            'genre' => $book['subject'][0] ?? null,
        ];
    }
}