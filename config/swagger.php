<?php

return [
    'api' => [
        'title' => 'Bus Ticket Reservation System API',
        'version' => '1.0.0',
        'description' => 'Enterprise-grade bus ticket reservation API with multi-company support, real-time seat availability, and AI-powered features.',
    ],
    'servers' => [
        ['url' => env('APP_URL', 'http://localhost:8000') . '/api', 'description' => 'API Server'],
    ],
    'security' => [
        ['bearerAuth' => []],
    ],
    'tags' => [
        ['name' => 'Authentication', 'description' => 'Auth endpoints (login, register, OTP, password reset)'],
        ['name' => 'Routes', 'description' => 'Route management'],
        ['name' => 'Buses', 'description' => 'Bus fleet management with seat layouts'],
        ['name' => 'Trips', 'description' => 'Trip search and management'],
        ['name' => 'Bookings', 'description' => 'Booking management and seat reservation'],
        ['name' => 'Payments', 'description' => 'Payment processing (bKash, Nagad, SSLCommerz, etc.)'],
        ['name' => 'Cities', 'description' => 'City and terminal management'],
        ['name' => 'Companies', 'description' => 'Multi-company management'],
        ['name' => 'Dashboard', 'description' => 'Analytics and dashboard data'],
        ['name' => 'AI', 'description' => 'AI-powered predictions and analytics'],
    ],
];
