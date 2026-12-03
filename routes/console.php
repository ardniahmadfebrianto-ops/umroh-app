<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('webpush:keys', function () {
    $keys = \Minishlink\WebPush\VAPID::createVapidKeys();
    $this->info('Tambahkan pasangan kunci ini ke file .env dan simpan untuk seterusnya:');
    $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
    $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);
    $this->warn('Jalankan sekali saja. Jangan bagikan VAPID_PRIVATE_KEY.');
})->purpose('Generate pasangan kunci untuk Web Push');

Schedule::command('notifications:departure-reminders')
    ->everyMinute()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping(2);

Schedule::command('notifications:departure-reminders --event-type=manasik')
    ->everyMinute()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping(2);
