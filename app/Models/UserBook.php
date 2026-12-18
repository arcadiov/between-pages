<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class UserBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'status',
        'current_page',
        'rating',
        'review',
        'is_favorite',
        'favorited_at',
        'started_at',
        'finished_at',

        // Personalized Book Information
        'custom_title',
        'custom_author',
        'custom_description',
        'custom_cover_url',
        'cover_image',
        'custom_publication_year',
        'custom_total_pages',
        'custom_genre',

        // Edition Information
        'edition',
        'publisher',
        'isbn',

        // Personal Collection Information
        'book_format',
        'quantity',
        'acquisition_type',
        'purchase_date',
        'purchase_price',
        'purchased_from',
        'personal_notes',
    ];

    protected function casts(): array
    {
        return [
            'current_page' => 'integer',
            'rating' => 'integer',
            'is_favorite' => 'boolean',
            'favorited_at' => 'datetime',
            'started_at' => 'date',
            'finished_at' => 'date',
            'custom_publication_year' => 'integer',
            'custom_total_pages' => 'integer',
            'quantity' => 'integer',
            'purchase_date' => 'date',
            'purchase_price' => 'decimal:2',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Personalized Book Information
    |--------------------------------------------------------------------------
    */

    public function getDisplayTitleAttribute()
    {
        return $this->custom_title
            ?? $this->book->title;
    }

    public function getDisplayAuthorAttribute()
    {
        return $this->custom_author
            ?? $this->book->author
            ?? 'Unknown author';
    }

    public function getDisplayDescriptionAttribute()
    {
        return $this->custom_description
            ?? $this->book->description;
    }

    public function getDisplayCoverUrlAttribute()
    {
        // Priority 1: Uploaded book cover
        if (
            $this->cover_image &&
            Storage::disk('public')->exists($this->cover_image)
        ) {
            return Storage::disk('public')->url($this->cover_image);
        }

        // Priority 2: Personalized image URL
        if ($this->custom_cover_url) {
            return $this->custom_cover_url;
        }

        // Priority 3: Original Open Library cover
        return $this->book->cover_url;
    }

    public function getDisplayPublicationYearAttribute()
    {
        return $this->custom_publication_year
            ?? $this->book->publication_year;
    }

    public function getDisplayTotalPagesAttribute()
    {
        return $this->custom_total_pages
            ?? $this->book->total_pages;
    }

    public function getDisplayGenreAttribute()
    {
        return $this->custom_genre
            ?? $this->book->genre;
    }

    /*
    |--------------------------------------------------------------------------
    | Uploaded Cover Information
    |--------------------------------------------------------------------------
    */

    public function getHasUploadedCoverAttribute(): bool
    {
        return !empty($this->cover_image)
            && Storage::disk('public')->exists($this->cover_image);
    }

    public function getUploadedCoverUrlAttribute(): ?string
    {
        if (!$this->has_uploaded_cover) {
            return null;
        }

        return Storage::disk('public')->url($this->cover_image);
    }

    /*
    |--------------------------------------------------------------------------
    | Reading Progress
    |--------------------------------------------------------------------------
    */

    public function getProgressPercentageAttribute(): ?int
    {
        if ($this->status === 'completed') {
            return 100;
        }

        if ($this->status === 'want_to_read') {
            return 0;
        }

        $totalPages = $this->display_total_pages;

        if (!$totalPages || $totalPages <= 0) {
            return null;
        }

        return max(
            0,
            min(
                100,
                (int) round(
                    ($this->current_page / $totalPages) * 100
                )
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Display Labels
    |--------------------------------------------------------------------------
    */

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'want_to_read' => 'Want to Read',
            'reading' => 'Reading',
            'completed' => 'Completed',
            'on_hold' => 'On Hold',
            'dropped' => 'Dropped',
            default => 'Unknown',
        };
    }

    public function getFormatLabelAttribute(): string
    {
        return match ($this->book_format) {
            'paperback' => 'Paperback',
            'hardcover' => 'Hardcover',
            'ebook' => 'E-book',
            'kindle' => 'Kindle',
            'audiobook' => 'Audiobook',
            'other' => 'Other',
            default => 'Not specified',
        };
    }

    public function getAcquisitionLabelAttribute(): string
    {
        return match ($this->acquisition_type) {
            'purchased' => 'Purchased',
            'gift' => 'Gift',
            'borrowed' => 'Borrowed',
            'free' => 'Free',
            'other' => 'Other',
            default => 'Not specified',
        };
    }
}