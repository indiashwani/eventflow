<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RazorpayService
{
    public function keyId(): ?string
    {
        return Setting::getValue('razorpay_key_id') ?: config('services.razorpay.key');
    }

    public function keySecret(): ?string
    {
        return Setting::getValue('razorpay_key_secret') ?: config('services.razorpay.secret');
    }

    public function webhookSecret(): ?string
    {
        return Setting::getValue('razorpay_webhook_secret') ?: config('services.razorpay.webhook_secret');
    }

    public function isConfigured(): bool
    {
        return ! empty($this->keyId()) && ! empty($this->keySecret());
    }

    public function createOrder(float $amountInInr, string $receipt, array $notes = []): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Razorpay credentials are not configured by Super Admin.');
        }

        $response = Http::withBasicAuth($this->keyId(), $this->keySecret())
            ->timeout(15)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => (int) round($amountInInr * 100),
                'currency' => 'INR',
                'receipt' => $receipt,
                'notes' => $notes,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Razorpay order creation failed: '.$response->body());
        }

        return $response->json();
    }

    public function verifyCheckoutSignature(string $orderId, string $paymentId, string $signature): bool
    {
        $secret = $this->keySecret();
        if (! $secret) {
            return false;
        }

        $expected = hash_hmac('sha256', "{$orderId}|{$paymentId}", $secret);

        return hash_equals($expected, $signature);
    }

    public function verifyWebhookSignature(string $rawPayload, ?string $signature): bool
    {
        $secret = $this->webhookSecret();
        if (! $secret || ! $signature) {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $secret);

        return hash_equals($expected, $signature);
    }
}
