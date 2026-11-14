<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'id_categories',
    'title',
    'author',
    'publisher',
    'isbn',
    'price',
    'stock',
    'description',
    'cover_image',
])]
class Book extends Model
{
    protected $primaryKey = 'id_books';

    public $timestamps = false;

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_categories', 'id_categories');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'price' => 'decimal:2',
        ];
    }
}
