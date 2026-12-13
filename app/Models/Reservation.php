<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'package_id',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'travel_date',
        'travelers',
        'notes',
        'status',
        'total_amount',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'travelers' => 'integer',
            'total_amount' => 'decimal:2',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
