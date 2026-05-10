<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'confirmation_code',
        'property_id',
        'property_name',
        'check_in',
        'check_out',
        'total_price',
        'status',
        'rooms_data',
        'booker_data',
    ];

    protected $casts = [
        'rooms_data' => 'array',
        'booker_data' => 'array',
        'check_in' => 'date',
        'check_out' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
