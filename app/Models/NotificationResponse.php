<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationResponse extends Model
{
    protected $fillable = ['campaign_id', 'user_id', 'response', 'responded_at', 'response_token', 'whatsapp_status', 'whatsapp_sent_at'];

    protected function casts(): array
    {
        return ['responded_at' => 'datetime', 'whatsapp_sent_at' => 'datetime'];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(NotificationCampaign::class, 'campaign_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
