<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Book extends Model
{
    protected $fillable = [
        'open_library_key',
        'title',
        'author',
        'description',
        'cover_url',
        'publication_year',
        'total_pages',
        'genre',
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'total_pages' => 'integer',
    ];

    public function userBooks(): HasMany
    {
        return $this->hasMany(UserBook::class);
    }

    public function readingLists(): BelongsToMany
    {
        return $this->belongsToMany(
            ReadingList::class,
            'reading_list_books',
            'book_id',
            'reading_list_id'
        )->withTimestamps();
    }

    public function favoriteQuotes(): HasMany
    {
        return $this->hasMany(FavoriteQuote::class);
    }
}