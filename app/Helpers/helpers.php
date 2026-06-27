<?php

use Illuminate\Support\Str;

if (!function_exists('generateUuid')) {
    function generateUuid(): string
    {
        return (string) Str::uuid();
    }
}

if (!function_exists('generateTicketNumber')) {
    function generateTicketNumber(): string
    {
        return 'TKT-' . now()->format('ymd') . '-' . strtoupper(Str::random(6));
    }
}

if (!function_exists('generateBookingNumber')) {
    function generateBookingNumber(): string
    {
        return 'BOK-' . now()->format('ymd') . '-' . strtoupper(Str::random(8));
    }
}

if (!function_exists('formatCurrency')) {
    function formatCurrency(float $amount, string $currency = 'BDT'): string
    {
        $symbols = ['BDT' => '৳', 'USD' => '$', 'EUR' => '€'];
        $symbol = $symbols[$currency] ?? $currency . ' ';
        return $symbol . number_format($amount, 2);
    }
}

if (!function_exists('calculateDistance')) {
    function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        return $dist * 60 * 1.1515 * 1.609344; // Distance in km
    }
}

if (!function_exists('generateSeatLabel')) {
    function generateSeatLabel(int $row, int $col): string
    {
        $rowLetter = chr(65 + $row);
        return $rowLetter . ($col + 1);
    }
}
