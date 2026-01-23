<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

if (!function_exists('setting')) {
    /**
     * Get setting value by key
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting.{$key}", 3600, function () use ($key, $default) {
            return Setting::getValue($key, $default);
        });
    }
}

if (!function_exists('settings')) {
    /**
     * Get all settings by group
     */
    function settings(string $group): array
    {
        return Cache::remember("settings.{$group}", 3600, function () use ($group) {
            return Setting::getByGroup($group);
        });
    }
}

if (!function_exists('clear_setting_cache')) {
    /**
     * Clear setting cache
     */
    function clear_setting_cache(?string $key = null): void
    {
        if ($key) {
            Cache::forget("setting.{$key}");
        } else {
            Cache::flush();
        }
    }
}

if (!function_exists('format_price')) {
    /**
     * Format price to VND
     */
    function format_price(float $price): string
    {
        return number_format($price, 0, ',', '.') . ' ₫';
    }
}

if (!function_exists('format_date')) {
    /**
     * Format date
     */
    function format_date($date, string $format = 'd/m/Y'): string
    {
        if (!$date) {
            return '';
        }

        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }

        return $date->format($format);
    }
}

if (!function_exists('format_datetime')) {
    /**
     * Format datetime
     */
    function format_datetime($date, string $format = 'd/m/Y H:i'): string
    {
        return format_date($date, $format);
    }
}

if (!function_exists('active_class')) {
    /**
     * Return active class if current route matches
     */
    function active_class(string|array $routes, string $class = 'active'): string
    {
        if (is_string($routes)) {
            $routes = [$routes];
        }

        foreach ($routes as $route) {
            if (request()->routeIs($route)) {
                return $class;
            }
        }

        return '';
    }
}

if (!function_exists('is_active_route')) {
    /**
     * Check if current route is active
     */
    function is_active_route(string|array $routes): bool
    {
        if (is_string($routes)) {
            $routes = [$routes];
        }

        foreach ($routes as $route) {
            if (request()->routeIs($route)) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('excerpt')) {
    /**
     * Create excerpt from text
     */
    function excerpt(string $text, int $length = 150): string
    {
        $text = strip_tags($text);
        return Str::limit($text, $length);
    }
}

if (!function_exists('storage_url')) {
    /**
     * Get storage URL
     */
    function storage_url(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return asset('storage/' . $path);
    }
}

if (!function_exists('placeholder_image')) {
    /**
     * Get placeholder image URL
     */
    function placeholder_image(int $width = 300, int $height = 200): string
    {
        return "https://via.placeholder.com/{$width}x{$height}";
    }
}
