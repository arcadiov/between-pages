<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReadingListController extends Controller
{
    /**
     * Display all personal reading lists.
     */
    public function index(Request $request)
    {
        $readingLists = $request->user()
            ->readingLists()
            ->withCount('books')
            ->latest('updated_at')
            ->paginate(12);

        return view('reading-lists.index', compact(
            'readingLists'
        ));
    }

    /**
     * Display the create reading list form.
     */
    public function create()
    {
        return view('reading-lists.create');
    }

    /**
     * Store a new reading list.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $readingList = $request->user()
            ->readingLists()
            ->create($validated);

        return redirect()
            ->route('reading-lists.show', $readingList->id)
            ->with('success', 'Reading list created successfully!');
    }

    /**
     * Display a reading list and its books.
     */
    public function show(Request $request, int $id)
    {
        $user = $request->user();

        $readingList = $user->readingLists()
            ->with('books')
            ->findOrFail($id);

        $existingBookIds = $readingList->books
            ->pluck('id');

        $availableBooks = $user->userBooks()
            ->with('book')
            ->whereNotIn('book_id', $existingBookIds)
            ->latest('updated_at')
            ->get();

        $personalBooks = $user->userBooks()
            ->with('book')
            ->whereIn('book_id', $existingBookIds)
            ->get()
            ->keyBy('book_id');

        return view('reading-lists.show', compact(
            'readingList',
            'availableBooks',
            'personalBooks'
        ));
    }

    /**
     * Display the edit reading list form.
     */
    public function edit(Request $request, int $id)
    {
        $readingList = $request->user()
            ->readingLists()
            ->findOrFail($id);

        return view('reading-lists.edit', compact(
            'readingList'
        ));
    }

    /**
     * Update an existing reading list.
     */
    public function update(Request $request, int $id)
    {
        $readingList = $request->user()
            ->readingLists()
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $readingList->update($validated);

        return redirect()
            ->route('reading-lists.show', $readingList->id)
            ->with('success', 'Reading list updated successfully!');
    }

    /**
     * Delete a personal reading list.
     */
    public function destroy(Request $request, int $id)
    {
        $readingList = $request->user()
            ->readingLists()
            ->findOrFail($id);

        $readingList->delete();

        return redirect()
            ->route('reading-lists.index')
            ->with('success', 'Reading list deleted successfully!');
    }

    /**
     * Add a personal library book to a reading list.
     */
    public function addBook(Request $request, int $id)
    {
        $user = $request->user();

        $readingList = $user->readingLists()
            ->findOrFail($id);

        $validated = $request->validate([
            'book_id' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $userBook = $user->userBooks()
            ->where('book_id', $validated['book_id'])
            ->first();

        if (!$userBook) {
            return back()->withErrors([
                'book_id' => 'Please select a book from your personal library.',
            ]);
        }

        $changes = $readingList->books()
            ->syncWithoutDetaching([
                $userBook->book_id,
            ]);

        if (empty($changes['attached'])) {
            return back()->with(
                'success',
                'This book is already in the reading list.'
            );
        }

        $readingList->touch();

        return back()->with(
            'success',
            'Book added to your reading list!'
        );
    }

    /**
     * Remove a book from a reading list.
     */
    public function removeBook(
        Request $request,
        int $id,
        int $bookId
    ) {
        $readingList = $request->user()
            ->readingLists()
            ->findOrFail($id);

        $removed = $readingList->books()
            ->detach($bookId);

        if (!$removed) {
            return back()->withErrors([
                'book_id' => 'This book is not in the reading list.',
            ]);
        }

        $readingList->touch();

        return back()->with(
            'success',
            'Book removed from the reading list.'
        );
    }
}