<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display User Profile
    |--------------------------------------------------------------------------
    */

    public function edit(Request $request): View
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | Personal Reading Statistics
        |--------------------------------------------------------------------------
        */

        $totalBooks = $user->userBooks()->count();

        $totalCopies = $user->userBooks()->sum('quantity');

        $completedBooks = $user->userBooks()
            ->where('status', 'completed')
            ->count();

        $readingBooks = $user->userBooks()
            ->where('status', 'reading')
            ->count();

        $favoriteBooks = $user->userBooks()
            ->where('is_favorite', true)
            ->count();

        $totalReadingLists = $user->readingLists()->count();

        $totalQuotes = $user->favoriteQuotes()->count();

        $totalReviews = $user->userBooks()
            ->whereNotNull('review')
            ->where('review', '!=', '')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Annual Reading Goal
        |--------------------------------------------------------------------------
        */

        $year = now()->year;

        $readingGoal = $user->readingGoals()
            ->where('year', $year)
            ->first();

        $completedThisYear = $user->userBooks()
            ->where('status', 'completed')
            ->whereYear('finished_at', $year)
            ->count();

        $goalProgress = 0;

        if ($readingGoal && $readingGoal->target_books > 0) {

            $goalProgress = min(
                100,
                (int) round(
                    ($completedThisYear / $readingGoal->target_books) * 100
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Available Avatar Colors
        |--------------------------------------------------------------------------
        */

        $avatarColors = [
            '#8B7355' => 'Mocha',
            '#829B87' => 'Sage',
            '#B77D8B' => 'Dusty Rose',
            '#A69BB5' => 'Lavender',
            '#D4A85F' => 'Golden Honey',
            '#708A9E' => 'Dusty Blue',
            '#3E352D' => 'Espresso',
            '#B58B73' => 'Warm Clay',
        ];

        /*
        |--------------------------------------------------------------------------
        | Suggested Favorite Genres
        |--------------------------------------------------------------------------
        */

        $genres = [
            'Romance',
            'Fantasy',
            'Mystery',
            'Thriller',
            'Science Fiction',
            'Historical Fiction',
            'Contemporary Fiction',
            'Literary Fiction',
            'Young Adult',
            'Horror',
            'Adventure',
            'Classics',
            'Poetry',
            'Biography',
            'Memoir',
            'Self-Help',
            'Nonfiction',
            'Graphic Novels',
            'Other',
        ];

        /*
        |--------------------------------------------------------------------------
        | Return Profile Page
        |--------------------------------------------------------------------------
        */

        return view('profile.edit', compact(
            'user',
            'totalBooks',
            'totalCopies',
            'completedBooks',
            'readingBooks',
            'favoriteBooks',
            'totalReadingLists',
            'totalQuotes',
            'totalReviews',
            'year',
            'readingGoal',
            'completedThisYear',
            'goalProgress',
            'avatarColors',
            'genres'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Personal Information
    |--------------------------------------------------------------------------
    */

    public function update(
        ProfileUpdateRequest $request
    ): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Update Profile Fields
        |--------------------------------------------------------------------------
        */

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'bio' => $validated['bio'] ?? null,
            'favorite_genre' => $validated['favorite_genre'] ?? null,
            'avatar_color' => $validated['avatar_color'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Reset Email Verification if Email Changes
        |--------------------------------------------------------------------------
        */

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated')
            ->with(
                'success',
                'Your profile has been updated successfully!'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Permanently Delete User Account
    |--------------------------------------------------------------------------
    */

    public function destroy(Request $request): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | Confirm Current Password
        |--------------------------------------------------------------------------
        */

        $request->validateWithBag('userDeletion', [
            'password' => [
                'required',
                'current_password',
            ],
        ]);

        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | Retrieve Uploaded Book Cover Paths
        |--------------------------------------------------------------------------
        */

        $coverPaths = $user->userBooks()
            ->whereNotNull('cover_image')
            ->pluck('cover_image')
            ->filter()
            ->unique()
            ->values()
            ->all();

        /*
        |--------------------------------------------------------------------------
        | Delete User and Associated Personal Records
        |--------------------------------------------------------------------------
        |
        | Personal records are removed through the database's
        | existing cascading foreign key constraints.
        |
        */

        DB::transaction(function () use ($user) {

            $user->delete();
        });

        /*
        |--------------------------------------------------------------------------
        | Logout and Invalidate Session
        |--------------------------------------------------------------------------
        */

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        /*
        |--------------------------------------------------------------------------
        | Remove Uploaded Book Covers
        |--------------------------------------------------------------------------
        */

        foreach ($coverPaths as $coverPath) {

            try {

                $deleted = Storage::disk('public')
                    ->delete($coverPath);

                if (!$deleted) {
                    report(new \RuntimeException(
                        'An uploaded book cover could not be deleted.'
                    ));
                }

            } catch (\Throwable $exception) {

                report($exception);
            }
        }

        return Redirect::to('/');
    }
}
