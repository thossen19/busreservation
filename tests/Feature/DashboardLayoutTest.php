<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardLayoutTest extends TestCase
{
    public function test_dashboard_view_renders_within_layout()
    {
        $html = view('dashboard.index', [
            'page' => 'dashboard',
            'title' => 'Dashboard',
            'icon' => 'tachometer-alt',
            'subtitle' => 'Overview & statistics',
        ])->render();

        $docPos = strpos($html, '<!DOCTYPE');
        $this->assertNotFalse($docPos, 'DOCTYPE must be present');
        $this->assertLessThanOrEqual(5, $docPos, 'Content should not escape before DOCTYPE');

        $this->assertStringContainsString('Dashboard', $html);
        $this->assertStringContainsString('Total Bookings', $html);
        $this->assertStringContainsString('Revenue Overview', $html);
        $this->assertStringContainsString('Top Routes', $html);
    }

    public function test_routes_view_renders_within_layout()
    {
        $html = view('routes.index', [
            'page' => 'routes',
            'title' => 'Routes',
            'icon' => 'road',
            'subtitle' => 'Manage routes',
        ])->render();

        $docPos = strpos($html, '<!DOCTYPE');
        $this->assertNotFalse($docPos, 'DOCTYPE must be present');
        $this->assertLessThanOrEqual(5, $docPos, 'Content should not escape before DOCTYPE');

        $this->assertStringContainsString('Add Route', $html);
    }

    public function test_buses_view_renders_within_layout()
    {
        $html = view('buses.index', [
            'page' => 'buses',
            'title' => 'Buses',
            'icon' => 'bus',
            'subtitle' => 'Manage buses',
        ])->render();

        $docPos = strpos($html, '<!DOCTYPE');
        $this->assertNotFalse($docPos);
        $this->assertLessThanOrEqual(5, $docPos);
        $this->assertStringContainsString('Add Bus', $html);
    }

    public function test_all_index_views_render_within_layout()
    {
        $views = ['trips', 'bookings', 'cities', 'companies', 'agents', 'drivers', 'reports', 'settings'];
        foreach ($views as $view) {
            $html = view("{$view}.index", [
                'page' => $view,
                'title' => ucfirst($view),
                'icon' => 'circle',
                'subtitle' => 'Management',
            ])->render();

            $docPos = strpos($html, '<!DOCTYPE');
            $this->assertNotFalse($docPos, "{$view}: DOCTYPE must be present");
            $this->assertLessThanOrEqual(5, $docPos, "{$view}: Content should not escape before DOCTYPE");
        }
    }
}
