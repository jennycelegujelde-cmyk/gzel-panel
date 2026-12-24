<?php

namespace App\Services;

use App\Models\Provider;
use Illuminate\Support\Facades\Http;

class SmmApiService
{
    /**
     * Kumuha ng listahan ng services mula sa API provider (cheaperboostph.com)
     */
    public function getServices(Provider $provider): array
    {
        $response = Http::asForm()->timeout(30)->post($provider->api_url, [
            'key' => $provider->api_key,
            'action' => 'services',
        ]);

        return $response->successful() ? ($response->json() ?? []) : [];
    }

    /**
     * Mag-send ng bagong order sa supplier
     */
    public function placeOrder(Provider $provider, string $serviceId, string $link, int $quantity): array
    {
        $response = Http::asForm()->timeout(30)->post($provider->api_url, [
            'key' => $provider->api_key,
            'action' => 'add',
            'service' => $serviceId,
            'link' => $link,
            'quantity' => $quantity,
        ]);

        return $response->successful() ? ($response->json() ?? []) : ['error' => 'API connection failed'];
    }

    /**
     * I-check ang status ng order sa supplier
     */
    public function getOrderStatus(Provider $provider, string $providerOrderId): array
    {
        $response = Http::asForm()->timeout(30)->post($provider->api_url, [
            'key' => $provider->api_key,
            'action' => 'status',
            'order' => $providerOrderId,
        ]);

        return $response->successful() ? ($response->json() ?? []) : [];
    }

    /**
     * Mag-send ng Telegram alert sa @jzenny kapag may bagong deposit o order
     */
    public static function sendTelegramAlert(string $message): void
    {
        $botToken = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (! $botToken || ! $chatId) {
            return;
        }

        Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'HTML',
        ]);
    }
}
