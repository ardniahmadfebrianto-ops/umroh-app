<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppService
{
    public function enabled(): bool
    {
        return filled(config('services.fonnte.token'));
    }

    /** Ubah 08xx / +62xx / 62xx menjadi 62xx, atau null jika bukan nomor ponsel yang masuk akal. */
    public static function normalize(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        return preg_match('/^62\d{8,13}$/', $digits) ? $digits : null;
    }

    public function send(?string $phone, string $message): bool
    {
        $target = self::normalize($phone);
        if (! $this->enabled() || ! $target) {
            return false;
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders(['Authorization' => config('services.fonnte.token')])
                ->asForm()
                ->post(config('services.fonnte.url'), [
                    'target' => $target,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

            if (! $response->successful() || $response->json('status') === false) {
                Log::warning('WhatsApp gagal dikirim.', ['reason' => $response->json('reason') ?? $response->status()]);

                return false;
            }

            return true;
        } catch (Throwable $exception) {
            Log::error('Pengiriman WhatsApp mengalami kesalahan.', ['message' => $exception->getMessage()]);

            return false;
        }
    }
}
