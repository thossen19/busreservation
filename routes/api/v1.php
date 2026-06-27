<?php

use App\Http\Controllers\Api\V1\AgentController;
use App\Http\Controllers\Api\V1\AIController;
use App\Http\Controllers\Api\V1\BalanceSheetController;
use App\Http\Controllers\Api\V1\CashBookController;
use App\Http\Controllers\Api\V1\ExpenseController;
use App\Http\Controllers\Api\V1\JournalEntryController;
use App\Http\Controllers\Api\V1\ProfitLossController;
use App\Http\Controllers\Api\V1\RevenueController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\BranchController;
use App\Http\Controllers\Api\V1\BusController;
use App\Http\Controllers\Api\V1\CityController;
use App\Http\Controllers\Api\V1\CompanyController;
use App\Http\Controllers\Api\V1\DistrictController;
use App\Http\Controllers\Api\V1\DivisionController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\DocumentationController;
use App\Http\Controllers\Api\V1\DriverController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\PermissionController;
use App\Http\Controllers\Api\V1\RoleController;
use App\Http\Controllers\Api\V1\SavedPassengerController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\OnlinePaymentController;
use App\Http\Controllers\Api\V1\RouteController;
use App\Http\Controllers\Api\V1\SeatHoldController;
use App\Http\Controllers\Api\V1\SeatLayoutController;
use App\Http\Controllers\Api\V1\MenuController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\SettingsController;
use App\Http\Controllers\Api\V1\TicketController;
use App\Http\Controllers\Api\V1\TripController;
use App\Http\Controllers\Api\V1\TripScheduleController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Public auth routes
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('auth/reset-password', [AuthController::class, 'resetPassword']);
    Route::post('auth/verify-email/{id}', [AuthController::class, 'verifyEmail']);
    Route::post('auth/otp/send', [AuthController::class, 'sendOtp']);
    Route::post('auth/otp/login', [AuthController::class, 'verifyOtpLogin']);

    // Public routes
    Route::get('trips/search', [TripController::class, 'search']);
    Route::post('chatbot/message', [App\Http\Controllers\Api\V1\ChatbotController::class, 'message']);
    Route::get('cities', [CityController::class, 'index']);
    Route::get('cities/{id}', [CityController::class, 'show']);
    Route::get('cities/{id}/terms', [CityController::class, 'terms']);
    Route::get('routes', [RouteController::class, 'index']);
    Route::get('routes/{route}', [RouteController::class, 'show']);
    Route::post('bookings', [BookingController::class, 'store']);
    Route::post('seats/hold', [SeatHoldController::class, 'hold']);
    Route::post('seats/release', [SeatHoldController::class, 'release']);
    Route::post('seats/check', [SeatHoldController::class, 'check']);

    // Authenticated routes
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::post('auth/refresh', [AuthController::class, 'refresh']);
        Route::get('profile', [AuthController::class, 'profile']);
        Route::put('profile', [AuthController::class, 'updateProfile']);
        Route::post('auth/change-password', [AuthController::class, 'changePassword']);

        // Dashboard
        Route::get('dashboard/summary', [DashboardController::class, 'summary']);
        Route::get('dashboard/revenue-chart', [DashboardController::class, 'revenueChart']);
        Route::get('dashboard/top-routes', [DashboardController::class, 'topRoutes']);

        // Companies
        Route::apiResource('companies', CompanyController::class);

        // Branches
        Route::apiResource('branches', BranchController::class);
        Route::get('branch-managers', [BranchController::class, 'managers']);

        // Routes (write only — read is public)
        Route::post('routes', [RouteController::class, 'store']);
        Route::put('routes/{route}', [RouteController::class, 'update']);
        Route::delete('routes/{route}', [RouteController::class, 'destroy']);

        // Buses
        Route::apiResource('buses', BusController::class);
        Route::get('bus-types', [BusController::class, 'types']);
        Route::get('bus-categories', [BusController::class, 'categories']);

        // Seat Layouts
        Route::apiResource('seat-layouts', SeatLayoutController::class);
        Route::post('seat-layouts/{id}/generate-seats', [SeatLayoutController::class, 'generateSeats']);
        Route::put('seat-layouts/{id}/seats', [SeatLayoutController::class, 'updateSeats']);
        Route::get('layout-types', [SeatLayoutController::class, 'layoutTypes']);
        Route::get('layout-buses', [SeatLayoutController::class, 'buses']);

        // Trips
        Route::get('trips', [TripController::class, 'index']);
        Route::post('trips', [TripController::class, 'store']);
        Route::get('trips/{trip}', [TripController::class, 'show']);
        Route::put('trips/{trip}', [TripController::class, 'update']);
        Route::delete('trips/{trip}', [TripController::class, 'destroy']);

        // Trip Schedules
        Route::apiResource('trip-schedules', TripScheduleController::class);
        Route::get('schedule-routes', [TripScheduleController::class, 'routes']);
        Route::get('schedule-buses', [TripScheduleController::class, 'buses']);

        // Bookings
        Route::get('bookings', [BookingController::class, 'index']);
        Route::get('bookings/{booking}', [BookingController::class, 'show']);
        Route::put('bookings/{booking}', [BookingController::class, 'update']);
        Route::post('bookings/cancel', [BookingController::class, 'cancel']);
        Route::post('bookings/{booking}/generate-tickets', [BookingController::class, 'generateTickets']);
        Route::get('bookings/{booking}/print', [BookingController::class, 'printPdf']);

        // Payments
        Route::post('payments/initiate', [PaymentController::class, 'initiate']);
        Route::post('payments/verify', [PaymentController::class, 'verify']);
        Route::post('payments/refund', [PaymentController::class, 'refund']);

        // Seat Holds (pre-booking temporary hold)
        // (hold/release/check are public for guest checkout)

        // Cities
        Route::post('cities', [CityController::class, 'store']);
        Route::put('cities/{id}', [CityController::class, 'update']);
        Route::delete('cities/{id}', [CityController::class, 'destroy']);
        Route::get('districts-list', [CityController::class, 'districts']);

        // Districts
        Route::apiResource('districts', DistrictController::class);
        Route::get('divisions-list', [DistrictController::class, 'divisions']);

        // Divisions
        Route::apiResource('divisions', DivisionController::class);
        Route::get('countries-list', [DivisionController::class, 'countries']);

        // Agents
        Route::apiResource('agents', AgentController::class);

        // Drivers
        Route::apiResource('drivers', DriverController::class);

        // Saved Passengers
        Route::apiResource('saved-passengers', SavedPassengerController::class);

        // Users
        Route::apiResource('users', UserController::class);

        // Roles
        Route::apiResource('roles', RoleController::class);

        // Permissions
        Route::apiResource('permissions', PermissionController::class);
        Route::get('permission-groups', [PermissionController::class, 'groups']);

        // Ticketing
        Route::get('tickets/stats', [TicketController::class, 'stats']);
        Route::get('tickets/bookings', [TicketController::class, 'bookings']);
        Route::get('tickets', [TicketController::class, 'index']);
        Route::get('tickets/{id}', [TicketController::class, 'show']);
        Route::put('tickets/{id}', [TicketController::class, 'update']);
        Route::get('tickets/{id}/layout', [TicketController::class, 'layout']);
        Route::put('tickets/{id}/status', [TicketController::class, 'updateStatus']);
        Route::post('tickets/bulk-status', [TicketController::class, 'bulkStatus']);
        Route::post('tickets/generate-from-booking', [TicketController::class, 'generateFromBooking']);
        Route::post('tickets/{id}/pdf', [TicketController::class, 'generatePdf']);
        Route::get('tickets/{id}/download-pdf', [TicketController::class, 'downloadPdf']);

        // Online Payments
        Route::get('online-payments/stats', [OnlinePaymentController::class, 'stats']);
        Route::get('online-payments/payments', [OnlinePaymentController::class, 'payments']);
        Route::get('online-payments/payments/{id}', [OnlinePaymentController::class, 'showPayment']);
        Route::post('online-payments/payments/{id}/verify', [OnlinePaymentController::class, 'verifyPayment']);
        Route::post('online-payments/payments/{id}/fail', [OnlinePaymentController::class, 'markFailed']);
        Route::get('online-payments/refunds', [OnlinePaymentController::class, 'refunds']);
        Route::get('online-payments/refunds/{id}', [OnlinePaymentController::class, 'showRefund']);
        Route::post('online-payments/refunds/initiate', [OnlinePaymentController::class, 'initiateRefund']);
        Route::post('online-payments/refunds/{id}/process', [OnlinePaymentController::class, 'processRefund']);
        Route::post('online-payments/refunds/{id}/reject', [OnlinePaymentController::class, 'rejectRefund']);
        Route::post('online-payments/webhook/{gateway}', [OnlinePaymentController::class, 'webhook']);
        Route::get('online-payments/gateways', [OnlinePaymentController::class, 'gateways']);
        Route::put('online-payments/gateways/{id}', [OnlinePaymentController::class, 'updateGateway']);
        Route::get('online-payments/transactions', [OnlinePaymentController::class, 'transactions']);

        // Accounting - Revenue
        Route::get('accounting/revenue', [RevenueController::class, 'index']);

        // Accounting - Cash Book
        Route::get('accounting/cashbook', [CashBookController::class, 'index']);

        // Accounting - Profit & Loss
        Route::get('accounting/profitloss', [ProfitLossController::class, 'index']);

        // Accounting - Balance Sheet
        Route::get('accounting/balancesheet', [BalanceSheetController::class, 'index']);

        // Accounting - Expenses
        Route::get('accounting/expenses', [ExpenseController::class, 'index']);
        Route::post('accounting/expenses', [ExpenseController::class, 'store']);
        Route::get('accounting/expenses/{id}', [ExpenseController::class, 'show']);
        Route::put('accounting/expenses/{id}', [ExpenseController::class, 'update']);
        Route::delete('accounting/expenses/{id}', [ExpenseController::class, 'destroy']);
        Route::get('accounting/expense-categories', [ExpenseController::class, 'categories']);

        // Accounting - Journal Entries
        Route::get('accounting/journal', [JournalEntryController::class, 'index']);
        Route::post('accounting/journal', [JournalEntryController::class, 'store']);
        Route::get('accounting/journal/{id}', [JournalEntryController::class, 'show']);
        Route::put('accounting/journal/{id}', [JournalEntryController::class, 'update']);
        Route::delete('accounting/journal/{id}', [JournalEntryController::class, 'destroy']);
        Route::get('accounting/accounts', [JournalEntryController::class, 'accounts']);

        // AI Features
        Route::get('ai/seat-demand', [AIController::class, 'seatDemand']);
        Route::get('ai/revenue-prediction', [AIController::class, 'revenuePrediction']);
        Route::post('ai/fraud-detection', [AIController::class, 'fraudDetection']);

        // Menus
        Route::apiResource('menus', MenuController::class);
        Route::post('menus/reorder', [MenuController::class, 'reorder']);

        // Notifications
        Route::get('notifications', [NotificationController::class, 'index']);
        Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount']);
        Route::get('notifications/recent', [NotificationController::class, 'recent']);
        Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead']);
        Route::delete('notifications/{id}', [NotificationController::class, 'destroy']);

        // Settings / Preferences
        Route::get('settings/preferences', [SettingsController::class, 'index']);
        Route::put('settings/preferences', [SettingsController::class, 'update']);
        Route::post('settings/upload', [SettingsController::class, 'upload']);
        Route::post('settings/delete-image', [SettingsController::class, 'deleteImage']);
    });
});
