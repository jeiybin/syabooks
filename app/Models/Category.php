<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_name', 'description'])]
class Category extends Model
{
    protected $primaryKey = 'id_categories';

    public $timestamps = false;

    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'id_categories', 'id_categories');
    }
}
