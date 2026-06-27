<?php

namespace App\View\Composers;

use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingsComposer
{
    public function compose(View $view): void
    {
        $settings = Cache::remember('site_settings', 3600, function () {
            return Setting::pluck('value', 'key')->toArray();
        });

        $headerMenus = Cache::remember('header_menus', 3600, function () {
            return Menu::whereIn('location', ['header', 'both'])
                ->where('is_active', true)
                ->whereNull('parent_id')
                ->with(['children' => function ($q) {
                    $q->where('is_active', true)->orderBy('order');
                }])
                ->orderBy('order')
                ->get()
                ->toArray();
        });

        $footerMenus = Cache::remember('footer_menus', 3600, function () {
            return Menu::whereIn('location', ['footer', 'both'])
                ->where('is_active', true)
                ->whereNull('parent_id')
                ->with(['children' => function ($q) {
                    $q->where('is_active', true)->orderBy('order');
                }])
                ->orderBy('order')
                ->get()
                ->toArray();
        });

        // Normalize image URLs to be absolute paths
        foreach (['site_logo', 'site_favicon'] as $imgKey) {
            if (!empty($settings[$imgKey])) {
                $settings[$imgKey] = '/' . ltrim($settings[$imgKey], '/');
            }
        }

        $view->with('siteSettings', $settings);
        $view->with('headerMenus', $headerMenus);
        $view->with('footerMenus', $footerMenus);

        // Color shorthand variables for all views
        $view->with('primary', $settings['primary_color'] ?? '#023669');
        $view->with('brand', $settings['accent_color'] ?? '#f97316');
        $view->with('secondary', $settings['secondary_color'] ?? '#2563eb');
        $view->with('headerBg', $settings['header_bg'] ?? '#ffffff');
        $view->with('headerTextColor', $settings['header_text_color'] ?? '#1a1a2e');
        $view->with('navbarLinkColor', $settings['navbar_link_color'] ?? '#1a1a2e');
        $view->with('searchBg', $settings['search_bg'] ?? '#ffffff');
        $view->with('searchTextColor', $settings['search_text_color'] ?? '#374151');
        $view->with('buttonBg', $settings['button_bg'] ?? '#f97316');
        $view->with('buttonTextColor', $settings['button_text_color'] ?? '#ffffff');
        $view->with('buttonHoverBg', $settings['button_hover_bg'] ?? '#ea580c');
        $view->with('cardBg', $settings['card_bg'] ?? '#ffffff');
        $view->with('cardBorderColor', $settings['card_border_color'] ?? '#e5e7eb');
        $view->with('sectionHeadingColor', $settings['section_heading_color'] ?? '#111827');
        $view->with('linkColor', $settings['link_color'] ?? '#2563eb');
        $view->with('linkHoverColor', $settings['link_hover_color'] ?? '#1d4ed8');
        $view->with('footerBg', $settings['footer_bg'] ?? '#023669');
        $view->with('footerTextColor', $settings['footer_text_color'] ?? '#ffffff');
        $view->with('footerHeadingColor', $settings['footer_heading_color'] ?? '#ffffff');
        $view->with('footerLinkColor', $settings['footer_link_color'] ?? '#93c5fd');
        $view->with('logo', !empty($settings['site_logo']) ? '/' . ltrim($settings['site_logo'], '/') : null);
        $view->with('favicon', !empty($settings['site_favicon']) ? '/' . ltrim($settings['site_favicon'], '/') : null);
        $view->with('siteName', $settings['site_name'] ?? 'BusTicket');
    }
}
