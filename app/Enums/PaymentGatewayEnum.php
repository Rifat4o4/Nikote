<?php

namespace App\Enums;

enum PaymentGatewayEnum: string
{
    case BKASH = 'bkash';
    case NAGAD = 'nagad';
    case SSLCOMMERZ = 'sslcommerz';
    case MOCK = 'mock';

    public function label(): string
    {
        return match ($this) {
            self::BKASH => 'bKash Tokenized',
            self::NAGAD => 'Nagad PGW',
            self::SSLCOMMERZ => 'Cards & NetBanking (SSLCommerz)',
            self::MOCK => 'Demo Simulator (Dev/Test)',
        };
    }
}
