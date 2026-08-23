<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    public static function isEnabled(): bool
    {
        return (bool) Setting::get('fonnte', 'fonnte_enabled', false);
    }

    public static function sendMessage(string $targetPhone, string $message): bool
    {
        if (! static::isEnabled()) {
            return false;
        }

        $apiUrl = Setting::get('fonnte', 'fonnte_api_url', 'https://api.fonnte.com/send');
        $token = Setting::get('fonnte', 'fonnte_api_token');

        if (empty($token) || empty($targetPhone)) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post($apiUrl, [
                'target' => $targetPhone,
                'message' => $message,
                'countryCode' => '62',
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('Fonnte WhatsApp notification failed', [
                'response' => $response->body(),
                'target' => $targetPhone,
            ]);

            return false;
        } catch (\Throwable $e) {
            Log::error('Fonnte WhatsApp exception', [
                'error' => $e->getMessage(),
                'target' => $targetPhone,
            ]);

            return false;
        }
    }
}
