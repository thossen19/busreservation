<?php
namespace App\Enums;

enum PaymentGateway: string
{
    case Bkash = 'bkash';
    case Nagad = 'nagad';
    case Rocket = 'rocket';
    case Sslcommerz = 'sslcommerz';
    case Stripe = 'stripe';
    case Paypal = 'paypal';

    public function label(): string
    {
        return match ($this) {
            self::Bkash => 'bKash',
            self::Nagad => 'Nagad',
            self::Rocket => 'Rocket',
            self::Sslcommerz => 'SSLCommerz',
            self::Stripe => 'Stripe',
            self::Paypal => 'PayPal',
        };
    }
}
