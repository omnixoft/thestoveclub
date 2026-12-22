<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MetaConversionsApi
{
    public function sendPurchase(Order $order, Request $request): bool
    {
        return $this->sendEvent(
            'Purchase',
            $order->meta_event_id,
            $this->userData(
                $request,
                $request->input('delivery_email'),
                $request->input('delivery_phone')
            ),
            [
                'currency' => 'PKR',
                'value' => (float) $order->total_amount,
            ],
            $request->headers->get('referer', $request->fullUrl())
        );
    }

    public function sendPageView(Request $request, string $eventId, string $eventSourceUrl): bool
    {
        return $this->sendEvent(
            'PageView',
            $eventId,
            $this->userData($request),
            [],
            $eventSourceUrl
        );
    }

    private function sendEvent(
        string $eventName,
        string $eventId,
        array $userData,
        array $customData,
        string $eventSourceUrl
    ): bool {
        $pixelId = config('services.facebook.pixel_id');
        $accessToken = config('services.facebook.access_token');

        if (! $pixelId || ! $accessToken) {
            Log::warning('Meta Conversions API is not configured.', [
                'event_name' => $eventName,
                'event_id' => $eventId,
            ]);

            return false;
        }

        $event = [
            'event_name' => $eventName,
            'event_time' => now()->timestamp,
            'event_id' => $eventId,
            'action_source' => 'website',
            'event_source_url' => $eventSourceUrl,
            'user_data' => $userData,
        ];

        if ($customData !== []) {
            $event['custom_data'] = $customData;
        }

        $url = sprintf(
            'https://graph.facebook.com/v19.0/%s/events?access_token=%s',
            rawurlencode($pixelId),
            rawurlencode($accessToken)
        );

        try {
            $response = Http::timeout(5)->post($url, ['data' => [$event]]);
        } catch (ConnectionException $exception) {
            Log::error('Meta Conversions API connection failed.', [
                'event_name' => $eventName,
                'event_id' => $eventId,
                'message' => $exception->getMessage(),
            ]);

            return false;
        }

        if (! $response->successful()) {
            Log::error('Meta Conversions API rejected an event.', [
                'event_name' => $eventName,
                'event_id' => $eventId,
                'status' => $response->status(),
            ]);

            return false;
        }

        return true;
    }

    private function userData(Request $request, ?string $email = null, ?string $phone = null): array
    {
        $userData = [
            'client_ip_address' => $request->ip(),
            'client_user_agent' => $request->userAgent(),
        ];

        if ($email !== null && trim($email) !== '') {
            $userData['em'] = [hash('sha256', mb_strtolower(trim($email)))];
        }

        if ($phone !== null) {
            $normalizedPhone = preg_replace('/\D+/', '', $phone);
            if ($normalizedPhone !== '') {
                $userData['ph'] = [hash('sha256', $normalizedPhone)];
            }
        }

        return array_filter($userData, static fn ($value) => $value !== null);
    }
}
