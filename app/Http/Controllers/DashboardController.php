<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private array $pageMeta = [
        'dashboard' => ['title' => 'Dashboard', 'icon' => 'tachometer-alt', 'subtitle' => 'Overview & statistics'],
        'routes'    => ['title' => 'Routes', 'icon' => 'road', 'subtitle' => 'Manage your bus routes'],
        'buses'     => ['title' => 'Buses', 'icon' => 'bus', 'subtitle' => 'Manage your bus fleet'],
        'trips'     => ['title' => 'Trips', 'icon' => 'calendar-alt', 'subtitle' => 'Schedule & manage trips'],
        'bookings'  => ['title' => 'Bookings', 'icon' => 'ticket-alt', 'subtitle' => 'View and manage bookings'],
        'cities'    => ['title' => 'Cities', 'icon' => 'city', 'subtitle' => 'Manage city locations'],
        'districts' => ['title' => 'Districts', 'icon' => 'map-signs', 'subtitle' => 'Manage districts'],
        'divisions' => ['title' => 'Divisions', 'icon' => 'map', 'subtitle' => 'Manage divisions'],
        'companies' => ['title' => 'Companies', 'icon' => 'building', 'subtitle' => 'Manage transport companies'],
        'branches'  => ['title' => 'Branches', 'icon' => 'code-branch', 'subtitle' => 'Manage branch offices & hierarchy'],
        'agents'    => ['title' => 'Agents', 'icon' => 'user-tie', 'subtitle' => 'Manage booking agents'],
        'drivers'   => ['title' => 'Drivers', 'icon' => 'users', 'subtitle' => 'Manage driver records'],
        'reports'   => ['title' => 'Reports', 'icon' => 'chart-bar', 'subtitle' => 'Analytics & insights'],
        'users'      => ['title' => 'Users', 'icon' => 'users', 'subtitle' => 'Manage system users'],
        'roles'      => ['title' => 'Roles', 'icon' => 'user-tag', 'subtitle' => 'Manage user roles & permissions'],
        'permissions' => ['title' => 'Permissions', 'icon' => 'key', 'subtitle' => 'Manage system permissions'],
        'schedule'     => ['title' => 'Schedule', 'icon' => 'clock', 'subtitle' => 'Manage trip schedules & recurring patterns'],
        'seat-layouts' => ['title' => 'Seat Layouts', 'icon' => 'couch', 'subtitle' => 'Design & manage bus seat layouts'],
        'tickets'        => ['title' => 'Ticketing System', 'icon' => 'ticket-alt', 'subtitle' => 'Generate & manage passenger tickets'],
        'online-payments' => ['title' => 'Online Payment', 'icon' => 'credit-card', 'subtitle' => 'Manage payments, refunds & gateways'],
        'payments'         => ['title' => 'Payments', 'icon' => 'money-bill-wave', 'subtitle' => 'All payment transactions & refunds'],
        'customers'        => ['title' => 'Customer Portal', 'icon' => 'id-card', 'subtitle' => 'Manage customer accounts, tickets & refunds'],
        'settings'   => ['title' => 'Settings', 'icon' => 'cog', 'subtitle' => 'System configuration'],
        'settings-preferences' => ['title' => 'Preferences', 'icon' => 'sliders-h', 'subtitle' => 'Site preferences & appearance'],
        'notifications' => ['title' => 'Notifications', 'icon' => 'bell', 'subtitle' => 'System notifications & alerts'],
        'settings-menus' => ['title' => 'Menu Manager', 'icon' => 'bars', 'subtitle' => 'Manage header & footer menus'],
        'settings-ai-chatbot' => ['title' => 'AI Chatbot', 'icon' => 'robot', 'subtitle' => 'Manage AI chatbot configuration'],
        'accounting-revenue'    => ['title' => 'Revenue Tracking', 'icon' => 'money-bill-trend-up', 'subtitle' => 'Track revenue from all sources'],
        'accounting-expenses'   => ['title' => 'Expense Tracking', 'icon' => 'money-bill-wave', 'subtitle' => 'Manage and track expenses'],
        'accounting-journal'    => ['title' => 'Journal Entries', 'icon' => 'book-open', 'subtitle' => 'General journal entries'],
        'accounting-cashbook'   => ['title' => 'Cash Book', 'icon' => 'cash-register', 'subtitle' => 'Cash book management'],
        'accounting-profitloss' => ['title' => 'Profit & Loss', 'icon' => 'chart-line', 'subtitle' => 'Profit and loss statement'],
        'accounting-balancesheet' => ['title' => 'Balance Sheet', 'icon' => 'scale-balanced', 'subtitle' => 'Balance sheet report'],
    ];

    private array $pagePermissions = [
        'routes' => 'view-routes',
        'buses' => 'view-buses',
        'trips' => 'view-trips',
        'bookings' => 'view-bookings',
        'cities' => 'view-routes',
        'districts' => 'view-routes',
        'divisions' => 'view-routes',
        'companies' => 'view-companies',
        'branches' => 'view-branches',
        'agents' => 'view-agents',
        'drivers' => 'view-drivers',
        'users' => 'view-users',
        'roles' => 'view-users',
        'permissions' => 'view-users',
        'reports' => 'view-reports',
        'schedule' => 'view-trips',
        'seat-layouts' => 'view-buses',
        'tickets' => 'view-tickets',
        'online-payments' => 'view-payments',
        'payments' => 'view-payments',
        'customers' => 'view-users',
        'settings' => 'view-settings',
        'notifications' => null,
        'settings-menus' => 'view-settings',
        'settings-ai-chatbot' => 'view-settings',
        'accounting-revenue' => 'view-reports',
        'accounting-expenses' => 'view-reports',
        'accounting-journal' => 'view-reports',
        'accounting-cashbook' => 'view-reports',
        'accounting-profitloss' => 'view-reports',
        'accounting-balancesheet' => 'view-reports',
    ];

    public function index()
    {
        $this->authorizePage('dashboard');
        return view('dashboard.index', [
            'page' => 'dashboard',
            ...$this->pageMeta['dashboard'],
        ]);
    }

    public function page(Request $request, string $page)
    {
        $this->authorizePage($page);

        $view = match ($page) {
            'routes' => 'routes.index',
            'buses' => 'buses.index',
            'trips' => 'trips.index',
            'bookings' => 'bookings.index',
            'cities' => 'cities.index',
            'districts' => 'districts.index',
            'divisions' => 'divisions.index',
            'companies' => 'companies.index',
            'branches' => 'branches.index',
            'agents' => 'agents.index',
            'drivers' => 'drivers.index',
            'users' => 'users.index',
            'roles' => 'roles.index',
            'permissions' => 'permissions.index',
            'schedule' => 'schedule.index',
            'seat-layouts' => 'seat-layouts.index',
            'tickets' => 'tickets.index',
            'online-payments' => 'online-payments.index',
            'payments' => 'payments.index',
            'customers' => 'customers.index',
            'reports' => 'reports.index',
            'notifications' => 'notifications.index',
            'settings' => 'settings.index',
            'settings-preferences' => 'settings.preferences',
            'settings-menus' => 'settings.menus',
            'settings-ai-chatbot' => 'settings.ai-chatbot',
            'accounting-revenue' => 'accounting.revenue',
            'accounting-expenses' => 'accounting.expenses',
            'accounting-journal' => 'accounting.journal',
            'accounting-cashbook' => 'accounting.cashbook',
            'accounting-profitloss' => 'accounting.profitloss',
            'accounting-balancesheet' => 'accounting.balancesheet',
            default => 'dashboard.index',
        };

        $meta = $this->pageMeta[$page] ?? $this->pageMeta['dashboard'];

        return view($view, [
            'page' => $page,
            ...$meta,
        ]);
    }

    private function authorizePage(string $page): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(401);
        }

        $adminTypes = ['super_admin', 'company_admin', 'branch_manager', 'counter_operator', 'supervisor'];

        if (!in_array($user->user_type, $adminTypes)) {
            abort(403, 'Access denied. Admin area only.');
        }

        if (in_array($user->user_type, ['super_admin', 'company_admin'])) {
            return;
        }

        if (isset($this->pagePermissions[$page])) {
            if (!$user->can($this->pagePermissions[$page])) {
                abort(403, 'You do not have permission to access this page.');
            }
        }
    }
}
