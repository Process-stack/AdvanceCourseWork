<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'title', 'author', 'isbn', 'publisher', 'published_year', 'quantity', 'cover_url'])]
class Book extends Model
{
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // Copies on the shelf = copies owned - copies not yet returned.
    public function availableCopies(): int
    {
        return $this->quantity - $this->loans()->whereNull('returned_at')->count();
    }
}
