<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageOrder extends Model
{
    protected $fillable = ['user_id', 'package_id', 'package_departure_id', 'traveler_count', 'total_price', 'status', 'requirement_answers'];

    protected function casts(): array
    {
        return ['requirement_answers' => 'array', 'total_price' => 'decimal:2'];
    }

    public function package(): BelongsTo { return $this->belongsTo(Package::class); }
    public function departure(): BelongsTo { return $this->belongsTo(PackageDeparture::class, 'package_departure_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
