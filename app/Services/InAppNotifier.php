<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Support\Str;

/** Mencatat notifikasi ke kotak masuk di dalam aplikasi (ikon lonceng). */
class InAppNotifier
{
    public function notify(User|int $user, string $title, string $body, ?string $url = null, string $type = 'info'): UserNotification
    {
        return UserNotification::query()->create([
            'user_id' => $user instanceof User ? $user->id : $user,
            'type' => $type,
            'title' => Str::limit($title, 120, ''),
            'body' => Str::limit($body, 300, ''),
            'url' => $url,
        ]);
    }

    public function notifyAdmins(string $title, string $body, ?string $url = null, string $type = 'info'): void
    {
        User::query()->where('role', 'admin')->pluck('id')->each(
            fn (int $id) => $this->notify($id, $title, $body, $url, $type)
        );
    }
}
