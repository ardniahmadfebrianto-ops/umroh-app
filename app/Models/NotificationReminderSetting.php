<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationReminderSetting extends Model
{
    protected $fillable = [
        'daily_start_day',
        'daily_end_day',
        'daily_time',
        'frequent_start_day',
        'frequent_end_day',
        'frequent_times',
        'package_ids',
        'test_mode_enabled',
        'test_interval_minutes',
        'test_user_id',
        'test_started_at',
        'test_last_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'frequent_times' => 'array',
            'package_ids' => 'array',
            'test_mode_enabled' => 'boolean',
            'test_interval_minutes' => 'integer',
            'test_started_at' => 'datetime',
            'test_last_sent_at' => 'datetime',
        ];
    }
}
