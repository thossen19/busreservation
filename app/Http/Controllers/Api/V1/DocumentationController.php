<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DocumentationController extends Controller
{
    public function openapi(): JsonResponse
    {
        $config = config('swagger');

        return response()->json([
            'openapi' => '3.0.3',
            'info' => $config['api'],
            'servers' => $config['servers'],
            'tags' => $config['tags'],
            'paths' => $this->getPaths(),
            'components' => [
                'securitySchemes' => [
                    'bearerAuth' => [
                        'type' => 'http',
                        'scheme' => 'bearer',
                        'bearerFormat' => 'sanctum',
                    ],
                ],
                'schemas' => $this->getSchemas(),
            ],
        ]);
    }

    private function getPaths(): array
    {
        return [
            '/v1/auth/register' => [
                'post' => [
                    'tags' => ['Authentication'],
                    'summary' => 'Register a new user',
                    'requestBody' => [
                        'required' => true,
                        'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/RegisterRequest']]],
                    ],
                    'responses' => [
                        '201' => ['description' => 'User registered successfully'],
                        '422' => ['description' => 'Validation error'],
                    ],
                ],
            ],
            '/v1/auth/login' => [
                'post' => [
                    'tags' => ['Authentication'],
                    'summary' => 'Login with email and password',
                    'requestBody' => [
                        'required' => true,
                        'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/LoginRequest']]],
                    ],
                    'responses' => [
                        '200' => ['description' => 'Login successful'],
                        '401' => ['description' => 'Invalid credentials'],
                    ],
                ],
            ],
            '/v1/auth/logout' => [
                'post' => [
                    'tags' => ['Authentication'],
                    'summary' => 'Logout (requires auth)',
                    'security' => [['bearerAuth' => []]],
                    'responses' => [
                        '200' => ['description' => 'Logged out successfully'],
                    ],
                ],
            ],
            '/v1/auth/refresh' => [
                'post' => [
                    'tags' => ['Authentication'],
                    'summary' => 'Refresh token (requires auth)',
                    'security' => [['bearerAuth' => []]],
                    'responses' => [
                        '200' => ['description' => 'Token refreshed'],
                    ],
                ],
            ],
            '/v1/auth/otp/send' => [
                'post' => [
                    'tags' => ['Authentication'],
                    'summary' => 'Send OTP to phone',
                    'requestBody' => [
                        'content' => ['application/json' => ['schema' => [
                            'type' => 'object',
                            'properties' => ['phone' => ['type' => 'string', 'example' => '+8801700000000']],
                        ]]],
                    ],
                    'responses' => ['200' => ['description' => 'OTP sent']],
                ],
            ],
            '/v1/auth/otp/login' => [
                'post' => [
                    'tags' => ['Authentication'],
                    'summary' => 'Login with OTP',
                    'requestBody' => [
                        'content' => ['application/json' => ['schema' => [
                            'type' => 'object',
                            'properties' => [
                                'phone' => ['type' => 'string'],
                                'otp' => ['type' => 'string'],
                            ],
                        ]]],
                    ],
                    'responses' => ['200' => ['description' => 'OTP login successful']],
                ],
            ],
            '/v1/routes' => [
                'get' => [
                    'tags' => ['Routes'],
                    'summary' => 'List all routes',
                    'security' => [['bearerAuth' => []]],
                    'parameters' => [
                        ['name' => 'per_page', 'in' => 'query', 'schema' => ['type' => 'integer', 'default' => 15]],
                        ['name' => 'status', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['active', 'inactive']]],
                    ],
                    'responses' => ['200' => ['description' => 'List of routes']],
                ],
                'post' => [
                    'tags' => ['Routes'],
                    'summary' => 'Create a new route',
                    'security' => [['bearerAuth' => []]],
                    'requestBody' => ['required' => true, 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/RouteRequest']]]],
                    'responses' => ['201' => ['description' => 'Route created']],
                ],
            ],
            '/v1/routes/{id}' => [
                'get' => ['tags' => ['Routes'], 'summary' => 'Get route details', 'security' => [['bearerAuth' => []]], 'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]], 'responses' => ['200' => ['description' => 'Route details']]],
                'put' => ['tags' => ['Routes'], 'summary' => 'Update route', 'security' => [['bearerAuth' => []]], 'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]], 'responses' => ['200' => ['description' => 'Route updated']]],
                'delete' => ['tags' => ['Routes'], 'summary' => 'Delete route', 'security' => [['bearerAuth' => []]], 'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]], 'responses' => ['200' => ['description' => 'Route deleted']]],
            ],
            '/v1/buses' => [
                'get' => ['tags' => ['Buses'], 'summary' => 'List all buses', 'security' => [['bearerAuth' => []]], 'parameters' => [['name' => 'per_page', 'in' => 'query', 'schema' => ['type' => 'integer']]], 'responses' => ['200' => ['description' => 'List of buses']]],
                'post' => ['tags' => ['Buses'], 'summary' => 'Register a new bus with seat layout', 'security' => [['bearerAuth' => []]], 'responses' => ['201' => ['description' => 'Bus created']]],
            ],
            '/v1/buses/{id}' => [
                'get' => ['tags' => ['Buses'], 'summary' => 'Get bus details with seats', 'security' => [['bearerAuth' => []]], 'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]], 'responses' => ['200' => ['description' => 'Bus details']]],
                'put' => ['tags' => ['Buses'], 'summary' => 'Update bus', 'security' => [['bearerAuth' => []]], 'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]], 'responses' => ['200' => ['description' => 'Bus updated']]],
                'delete' => ['tags' => ['Buses'], 'summary' => 'Delete bus', 'security' => [['bearerAuth' => []]], 'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]], 'responses' => ['200' => ['description' => 'Bus deleted']]],
            ],
            '/v1/trips/search' => [
                'get' => [
                    'tags' => ['Trips'],
                    'summary' => 'Search available trips',
                    'parameters' => [
                        ['name' => 'source_city_id', 'in' => 'query', 'required' => true, 'schema' => ['type' => 'integer']],
                        ['name' => 'destination_city_id', 'in' => 'query', 'required' => true, 'schema' => ['type' => 'integer']],
                        ['name' => 'date', 'in' => 'query', 'schema' => ['type' => 'string', 'format' => 'date']],
                        ['name' => 'bus_type_id', 'in' => 'query', 'schema' => ['type' => 'integer']],
                    ],
                    'responses' => ['200' => ['description' => 'Available trips']],
                ],
            ],
            '/v1/trips' => [
                'get' => ['tags' => ['Trips'], 'summary' => 'List all trips', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'List of trips']]],
                'post' => ['tags' => ['Trips'], 'summary' => 'Create a new trip', 'security' => [['bearerAuth' => []]], 'responses' => ['201' => ['description' => 'Trip created']]],
            ],
            '/v1/trips/{id}' => [
                'get' => ['tags' => ['Trips'], 'summary' => 'Get trip details with seat availability', 'security' => [['bearerAuth' => []]], 'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]], 'responses' => ['200' => ['description' => 'Trip details']]],
            ],
            '/v1/bookings' => [
                'get' => ['tags' => ['Bookings'], 'summary' => 'List user bookings', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'List of bookings']]],
                'post' => ['tags' => ['Bookings'], 'summary' => 'Create a new booking', 'security' => [['bearerAuth' => []]], 'responses' => ['201' => ['description' => 'Booking created']]],
            ],
            '/v1/bookings/{id}' => [
                'get' => ['tags' => ['Bookings'], 'summary' => 'Get booking details', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Booking details']]],
            ],
            '/v1/bookings/cancel' => [
                'post' => ['tags' => ['Bookings'], 'summary' => 'Cancel a booking', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Booking cancelled']]],
            ],
            '/v1/payments/initiate' => [
                'post' => ['tags' => ['Payments'], 'summary' => 'Initiate payment', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Payment initiated']]],
            ],
            '/v1/payments/verify' => [
                'post' => ['tags' => ['Payments'], 'summary' => 'Verify payment', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Payment verified']]],
            ],
            '/v1/payments/refund' => [
                'post' => ['tags' => ['Payments'], 'summary' => 'Process refund', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Refund processed']]],
            ],
            '/v1/cities' => [
                'get' => ['tags' => ['Cities'], 'summary' => 'List all cities', 'responses' => ['200' => ['description' => 'List of cities']]],
            ],
            '/v1/cities/{id}/terms' => [
                'get' => ['tags' => ['Cities'], 'summary' => 'Get city terminals', 'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]], 'responses' => ['200' => ['description' => 'City terminals']]],
            ],
            '/v1/companies' => [
                'get' => ['tags' => ['Companies'], 'summary' => 'List companies', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'List of companies']]],
                'post' => ['tags' => ['Companies'], 'summary' => 'Create company', 'security' => [['bearerAuth' => []]], 'responses' => ['201' => ['description' => 'Company created']]],
            ],
            '/v1/dashboard/summary' => [
                'get' => ['tags' => ['Dashboard'], 'summary' => 'Get dashboard summary', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Dashboard data']]],
            ],
            '/v1/dashboard/revenue-chart' => [
                'get' => ['tags' => ['Dashboard'], 'summary' => 'Get revenue chart data', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Revenue chart']]],
            ],
            '/v1/dashboard/top-routes' => [
                'get' => ['tags' => ['Dashboard'], 'summary' => 'Get top performing routes', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Top routes']]],
            ],
            '/v1/ai/seat-demand' => [
                'get' => ['tags' => ['AI'], 'summary' => 'Predict seat demand for route/date', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Demand prediction']]],
            ],
            '/v1/ai/revenue-prediction' => [
                'get' => ['tags' => ['AI'], 'summary' => 'Predict future revenue', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Revenue prediction']]],
            ],
            '/v1/ai/fraud-detection' => [
                'post' => ['tags' => ['AI'], 'summary' => 'Detect fraudulent booking', 'security' => [['bearerAuth' => []]], 'responses' => ['200' => ['description' => 'Fraud analysis']]],
            ],
        ];
    }

    private function getSchemas(): array
    {
        return [
            'RegisterRequest' => [
                'type' => 'object',
                'required' => ['name', 'email', 'password', 'password_confirmation'],
                'properties' => [
                    'name' => ['type' => 'string', 'example' => 'John Doe'],
                    'email' => ['type' => 'string', 'format' => 'email', 'example' => 'john@example.com'],
                    'phone' => ['type' => 'string', 'example' => '+8801700000000'],
                    'password' => ['type' => 'string', 'format' => 'password', 'example' => 'password'],
                    'password_confirmation' => ['type' => 'string', 'example' => 'password'],
                ],
            ],
            'LoginRequest' => [
                'type' => 'object',
                'required' => ['password'],
                'properties' => [
                    'email' => ['type' => 'string', 'format' => 'email', 'example' => 'admin@busticket.com'],
                    'phone' => ['type' => 'string', 'example' => '+8801700000000'],
                    'password' => ['type' => 'string', 'format' => 'password', 'example' => 'password'],
                ],
            ],
            'RouteRequest' => [
                'type' => 'object',
                'required' => ['name', 'source_city_id', 'destination_city_id'],
                'properties' => [
                    'name' => ['type' => 'string'],
                    'source_city_id' => ['type' => 'integer'],
                    'destination_city_id' => ['type' => 'integer'],
                    'distance_km' => ['type' => 'number'],
                    'estimated_duration_minutes' => ['type' => 'integer'],
                    'description' => ['type' => 'string'],
                    'status' => ['type' => 'string', 'enum' => ['active', 'inactive']],
                ],
            ],
            'BookingRequest' => [
                'type' => 'object',
                'required' => ['trip_id', 'contact_name', 'contact_phone', 'seats', 'passengers'],
                'properties' => [
                    'trip_id' => ['type' => 'integer'],
                    'contact_name' => ['type' => 'string'],
                    'contact_phone' => ['type' => 'string'],
                    'seats' => [
                        'type' => 'array',
                        'items' => [
                            'type' => 'object',
                            'properties' => [
                                'seat_id' => ['type' => 'integer'],
                                'price' => ['type' => 'number'],
                            ],
                        ],
                    ],
                    'passengers' => [
                        'type' => 'array',
                        'items' => [
                            'type' => 'object',
                            'properties' => [
                                'name' => ['type' => 'string'],
                                'age' => ['type' => 'integer'],
                                'gender' => ['type' => 'string'],
                            ],
                        ],
                    ],
                ],
            ],
            'PaymentRequest' => [
                'type' => 'object',
                'required' => ['booking_id', 'amount', 'payment_method'],
                'properties' => [
                    'booking_id' => ['type' => 'integer'],
                    'amount' => ['type' => 'number'],
                    'payment_method' => ['type' => 'string', 'enum' => ['bkash', 'nagad', 'rocket', 'sslcommerz', 'stripe', 'paypal', 'cash']],
                ],
            ],
        ];
    }
}
