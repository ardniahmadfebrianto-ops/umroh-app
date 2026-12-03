<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageDeparture extends Model
{
    protected $fillable = [
        'departure_date',
        'manasik_date',
        'quota',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'manasik_date' => 'date',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
