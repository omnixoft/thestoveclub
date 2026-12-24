<?php

namespace App\Support;

use App\Models\RestaurantIntegration;
use Stripe\StripeClient;

/** Card payments with the restaurant's own Stripe key (Integrations screen), or the one in .env. */
class StripeGateway
{
    private function __construct(private StripeClient $stripe) {}

    public static function for(string $restaurantId): self
    {
        $key = RestaurantIntegration::where('restaurant_id', $restaurantId)->value('stripe_secret') ?: config('services.stripe.secret');
        abort_if(! $key, 422, 'Card payment is not set up. Please choose cash on delivery.');

        return new self(new StripeClient($key));
    }

    /** @return string Stripe's payment id. Stops with a 422 message unless the money was really taken. */
    public function charge(float $rupees, string $token, string $orderId): string
    {
        $method = str_starts_with($token, 'pm_')
            ? ['payment_method' => $token]
            : ['payment_method_data' => ['type' => 'card', 'card' => ['token' => $token]]];

        try {
            $intent = $this->stripe->paymentIntents->create([
                'amount' => (int) round($rupees * 100),
                'currency' => 'pkr',
                'automatic_payment_methods' => ['enabled' => true, 'allow_redirects' => 'never'],
                'confirm' => true,
                'metadata' => ['order' => $orderId],
                ...$method,
            ], ['idempotency_key' => $orderId]);
        } catch (\Stripe\Exception\CardException $e) {
            abort(422, $e->getMessage());
        }

        if ($intent->status !== 'succeeded') {
            $this->stripe->paymentIntents->cancel($intent->id);
            abort(422, 'Your bank did not approve this card online. Please use another card or cash on delivery.');
        }

        return $intent->id;
    }

    public function refund(string $paymentId): void
    {
        $this->stripe->refunds->create(['payment_intent' => $paymentId], ['idempotency_key' => 'refund-'.$paymentId]);
    }
}
