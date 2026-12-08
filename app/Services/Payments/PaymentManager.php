<?php

namespace App\Services\Payments;

use App\Enums\PaymentGatewayEnum;
use InvalidArgumentException;

class PaymentManager
{
    /**
     * Resolve a payment gateway instance.
     */
    public function driver(?string $name = null): PaymentGatewayInterface
    {
        $name = $name ?: config('payments.default', 'sslcommerz');

        // Check if mock is forced or explicitly enabled
        if ($name === 'mock' || ($name === 'mock_simulated')) {
            return app(MockGateway::class);
        }

        return match ($name) {
            'bkash' => app(BkashGateway::class),
            'nagad' => app(NagadGateway::class),
            'sslcommerz' => app(SslcommerzGateway::class),
            'mock' => app(MockGateway::class),
            default => throw new InvalidArgumentException("Unsupported payment gateway: {$name}"),
        };
    }

    /**
     * Get list of active payment methods for the checkout screen.
     */
    public function getAvailableGateways(): array
    {
        $gateways = [
            [
                'id' => 'bkash',
                'name' => 'bKash',
                'subtitle' => 'Pay with bKash wallet',
                'icon' => 'bkash',
                'color' => '#E2136E',
            ],
            [
                'id' => 'nagad',
                'name' => 'Nagad',
                'subtitle' => 'Pay with Nagad wallet',
                'icon' => 'nagad',
                'color' => '#F7941D',
            ],
            [
                'id' => 'sslcommerz',
                'name' => 'Card / Internet Banking',
                'subtitle' => 'Visa, Mastercard, Amex & Banks',
                'icon' => 'card',
                'color' => '#1E90FF',
            ],
        ];

        if (config('payments.mock_enabled', true) || app()->environment('local', 'testing')) {
            $gateways[] = [
                'id' => 'mock',
                'name' => 'Demo Simulator (Instant)',
                'subtitle' => 'Dev/Testing Sandbox Simulator',
                'icon' => 'demo',
                'color' => '#19D3C5',
            ];
        }

        return $gateways;
    }
}
