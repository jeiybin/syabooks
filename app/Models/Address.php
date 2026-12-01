<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id_users',
    'recipient_name',
    'phone',
    'province',
    'city',
    'district',
    'village',
    'postal_code',
    'street_name',
    'building_name',
    'house_number',
    'rt',
    'rw',
    'note',
    'full_address',
    'is_default',
])]
class Address extends Model
{
    protected $primaryKey = 'id_addresses';

    public $timestamps = false;

    public function getRouteKeyName(): string
    {
        return 'id_addresses';
    }

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }
}
