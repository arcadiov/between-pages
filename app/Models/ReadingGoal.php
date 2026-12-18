<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingGoal extends Model
{
    protected $fillable = [
        'user_id',
        'year',
        'target_books',
    ];

    protected $casts = [
        'year' => 'integer',
        'target_books' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}