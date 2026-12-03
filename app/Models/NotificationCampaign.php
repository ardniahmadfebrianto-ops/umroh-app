<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NotificationCampaign extends Model
{
    protected $fillable = ['created_by', 'package_departure_id', 'automatic_package_departure_id', 'event_type', 'is_automatic', 'title', 'body', 'url'];

    public function responses(): HasMany
    {
        return $this->hasMany(NotificationResponse::class, 'campaign_id');
    }

    public function departure(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(PackageDeparture::class, 'package_departure_id');
    }
}
