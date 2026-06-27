<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\City;
use App\Models\Route;
use App\Models\Setting;
use App\Models\Trip;
use App\Services\AIService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ChatbotController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private AIService $aiService) {}

    public function message(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message = strtolower(trim($validated['message']));

        $response = match (true) {
            str_contains($message, 'fraud') || str_contains($message, 'suspicious') || str_contains($message, 'scam') => $this->handleFraudDetection($message),
            str_contains($message, 'book') || str_contains($message, 'ticket') || str_contains($message, 'reserve') || str_contains($message, 'seat') => $this->handleBookingAssistance($message),
            str_contains($message, 'route') || str_contains($message, 'trip') || str_contains($message, 'schedule') || str_contains($message, 'city') || str_contains($message, 'destination') || str_contains($message, 'from') || str_contains($message, 'to') || str_contains($message, 'going') || str_contains($message, 'available') || str_contains($message, 'bus') => $this->handleTripInformation($message),
            str_contains($message, 'hello') || str_contains($message, 'hi') || str_contains($message, 'hey') || str_contains($message, 'help') || $message === '' => $this->handleGreeting(),
            default => $this->handleGeneral($message),
        };

        return $this->success($response);
    }

    private function handleGreeting(): array
    {
        $welcome = Setting::where('key', 'ai_chatbot_welcome_message')->value('value') ?? 'Hello! How can I help you today?';
        $suggested = Setting::where('key', 'suggested_replies')->value('value');
        $suggestedReplies = $suggested ? json_decode($suggested, true) : [];

        return [
            'type' => 'text',
            'message' => $welcome,
            'suggested_replies' => $suggestedReplies ?: [
                'I want to book a ticket',
                'Show me available routes',
                'Check a suspicious transaction',
            ],
        ];
    }

    private function handleBookingAssistance(string $message): array
    {
        $cities = Cache::remember('chatbot_cities', 3600, function () {
            return City::select('id', 'name')->orderBy('name')->get()->toArray();
        });

        $cityNames = array_map(fn($c) => $c['name'], $cities);

        return [
            'type' => 'booking',
            'message' => "I can help you book a bus ticket! Here's how it works:\n\n1. Select your departure city\n2. Select your destination\n3. Choose your travel date\n4. Pick a bus and seat\n5. Complete payment\n\nPopular cities: " . implode(', ', array_slice($cityNames, 0, 10)) . ".\n\nWould you like to search for available buses now?",
            'suggested_replies' => [
                'Search buses for me',
                'What cities do you serve?',
                'How do I pay?',
                'Can I cancel my booking?',
            ],
            'cities' => $cities,
        ];
    }

    private function handleTripInformation(string $message): array
    {
        preg_match('/(?:from|to|going to|leaving)\s+([a-z\s]+?)(?:\s+to|\s+from|\s+on|\s*$)/i', $message, $matches);

        $routes = Cache::remember('chatbot_routes', 600, function () {
            return Route::with(['sourceCity', 'destinationCity'])
                ->where('status', 'active')
                ->limit(10)
                ->get()
                ->map(fn($r) => [
                    'from' => $r->sourceCity?->name,
                    'to' => $r->destinationCity?->name,
                    'distance' => $r->distance_km,
                    'duration' => $r->estimated_duration_minutes,
                ])
                ->toArray();
        });

        $message = "Here are our popular routes:\n\n";
        foreach ($routes as $i => $route) {
            $duration = $route['duration'] ? round($route['duration'] / 60, 1) . ' hrs' : 'N/A';
            $message .= ($i + 1) . ". {$route['from']} → {$route['to']}";
            if ($route['distance']) $message .= " ({$route['distance']} km)";
            $message .= "\n";
        }
        $message .= "\nYou can search for specific routes using the search box above!";

        return [
            'type' => 'trips',
            'message' => $message,
            'suggested_replies' => [
                'Book a ticket now',
                'What buses are available?',
                'Check for fraud',
            ],
            'routes' => $routes,
        ];
    }

    private function handleFraudDetection(string $message): array
    {
        preg_match('/booking\s*(?:number|#|id)?\s*:?\s*([A-Z0-9-]+)/i', $message, $bookingMatch);

        if (!empty($bookingMatch[1])) {
            $bookingRef = $bookingMatch[1];
            $booking = Booking::where('booking_number', $bookingRef)->first();

            if ($booking) {
                $result = $this->aiService->detectFraud($booking->id);
                $riskColor = $result['risk_level'] === 'high' ? '🔴' : ($result['risk_level'] === 'medium' ? '🟡' : '🟢');

                $msg = "{$riskColor} Fraud Analysis for Booking #{$bookingRef}:\n\n";
                $msg .= "Risk Level: **" . strtoupper($result['risk_level']) . "**\n";
                $msg .= "Fraud Score: {$result['score']}/100\n";
                $msg .= "Confidence: " . ($result['is_fraud'] ? 'Suspicious activity detected' : 'Looks clean') . "\n\n";

                if (!empty($result['flags'])) {
                    $msg .= "Flags raised:\n";
                    foreach ($result['flags'] as $flag) {
                        $msg .= "- {$flag}\n";
                    }
                }

                if ($result['is_fraud']) {
                    $msg .= "\n⚠️ This booking requires manual review.";
                }

                return [
                    'type' => 'fraud',
                    'message' => $msg,
                    'suggested_replies' => [
                        'What makes a transaction suspicious?',
                        'How to prevent fraud?',
                        'Contact support',
                    ],
                    'fraud_result' => $result,
                ];
            }

            return [
                'type' => 'text',
                'message' => "I couldn't find booking #{$bookingRef}. Please double-check the booking number and try again.",
                'suggested_replies' => ['Check another booking', 'Book a ticket', 'Help'],
            ];
        }

        $recentSuspicious = Booking::whereIn('payment_status', ['pending', 'failed'])
            ->where('created_at', '>=', now()->subDays(7))
            ->where(function ($q) {
                $q->where('net_amount', '>', 50000)
                  ->orWhere('passenger_count', '>', 10);
            })
            ->count();

        $msg = "🔍 **AI Fraud Detection System**\n\n";
        $msg .= "Our system analyzes transactions for suspicious patterns including:\n";
        $msg .= "• Large group bookings (10+ passengers)\n";
        $msg .= "• High-value transactions (over 50,000 BDT)\n";
        $msg .= "• Multiple bookings from same user in short period\n";
        $msg .= "• Suspicious contact information\n\n";

        if ($recentSuspicious > 0) {
            $msg .= "⚠️ Currently there are **{$recentSuspicious}** flagged transactions in the last 7 days that may need review.\n\n";
        }

        $msg .= "To check a specific booking, type:\n";
        $msg .= "`Check booking BOOKING-NUMBER`\n\n";
        $msg .= "Example: `Check booking BKT-12345`";

        return [
            'type' => 'fraud_info',
            'message' => $msg,
            'suggested_replies' => [
                'What is a suspicious transaction?',
                'How to prevent booking fraud?',
                'Book a safe ticket',
            ],
        ];
    }

    private function handleGeneral(string $message): array
    {
        $msg = match (true) {
            str_contains($message, 'cancel') || str_contains($message, 'refund') => "Our cancellation policy:\n\n• 48+ hours before departure: 90% refund\n• 24-48 hours: 75% refund\n• 12-24 hours: 50% refund\n• 6-12 hours: 25% refund\n• 2-6 hours: 10% refund\n• Less than 2 hours: No refund\n\nYou can cancel from your account dashboard.",
            str_contains($message, 'payment') || str_contains($message, 'pay') || str_contains($message, 'bkash') || str_contains($message, 'nagad') || str_contains($message, 'card') => "We accept multiple payment methods:\n\n• bKash\n• Nagad\n• Rocket\n• Visa/Mastercard (debit & credit)\n• Mobile banking\n\nAll payments are SSL encrypted and secure.",
            str_contains($message, 'contact') || str_contains($message, 'support') || str_contains($message, 'phone') || str_contains($message, 'email') => "You can reach us:\n\n📞 Phone: +880 1700-000000\n📧 Email: support@busticket.com\n💬 Live chat: Available 24/7\n\nWe're here to help!",
            str_contains($message, 'thank') || str_contains($message, 'thanks') => "You're welcome! 😊 Is there anything else I can help you with?",
            str_contains($message, 'price') || str_contains($message, 'fare') || str_contains($message, 'cost') || str_contains($message, 'cheap') => "Bus fares vary by route, operator, and seat type. Generally:\n\n• Economy: 500-1,000 BDT\n• Business: 1,000-2,000 BDT\n• Premium: 2,000+ BDT\n\nUse the search box above to check exact fares for your route!",
            default => "I'm here to help with:\n\n🚌 **Booking Assistance** - Book bus tickets\n🗺️ **Trip Information** - Routes, schedules, fares\n🔍 **Fraud Detection** - Check suspicious transactions\nℹ️ **General Info** - Payment, cancellation, support\n\nHow can I assist you today?"
        };

        return [
            'type' => 'text',
            'message' => $msg,
            'suggested_replies' => [
                'Book a ticket',
                'Show popular routes',
                'Check booking fraud',
                'Contact support',
            ],
        ];
    }
}
