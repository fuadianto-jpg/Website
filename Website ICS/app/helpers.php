<?php

if (!function_exists('settings')) {
    function settings($key = null, $default = null) {
        static $settings = null;
        if ($settings === null) {
            $path = storage_path('app/settings.json');
            if (file_exists($path)) {
                $settings = json_decode(file_get_contents($path), true) ?: [];
            } else {
                $settings = [];
            }
        }
        if ($key === null) {
            return $settings;
        }
        return array_key_exists($key, $settings) ? $settings[$key] : $default;
    }
}

if (!function_exists('team_members')) {
    function team_members(): array {
        $saved = \Illuminate\Support\Facades\Storage::disk('local')->get('website-content/team.json');
        $members = $saved ? json_decode($saved, true) : null;
        $defaults = config('team');
        if (!is_array($members)) return $defaults;
        foreach ($defaults as &$member) {
            foreach ($members as $savedMember) {
                if (!is_array($savedMember) || ($savedMember['photo'] ?? null) !== $member['photo']) continue;
                $member['name'] = $savedMember['name'] ?? $member['name'];
                $member['position'] = $savedMember['position'] ?? $member['position'];
                break;
            }
        }
        return $defaults;
    }
}

if (!function_exists('equipment_catalog')) {
    function equipment_catalog(): array {
        $saved = \Illuminate\Support\Facades\Storage::disk('local')->get('website-content/equipment-catalog.json');
        if ($saved !== null && ($decoded = json_decode($saved, true)) && is_array($decoded)) return $decoded;
        $categories = config('equipment-catalog');
        $descriptions = website_content('equipment', 'products', []);
        $images = website_content('equipment', 'product_images', []);
        foreach ($categories as $slug => &$category) {
            foreach ($category['products'] as $index => &$product) {
                $code = $slug.'-'.$index;
                $product['code'] = $code;
                $product['description'] = $descriptions[$code] ?? $product['description'];
                $product['image'] = $images[$code] ?? null;
                $product['source_image'] = config('equipment-images.'.$slug.'.'.$index);
            }
            unset($product);
        }
        return $categories;
    }
}

if (!function_exists('website_content')) {
    function website_content(string $section, string $key, $default = null) {
        $path = 'website-content/'.$section.'.json';
        $data = json_decode(\Illuminate\Support\Facades\Storage::disk('local')->get($path) ?: '{}', true) ?: [];
        return $data[$key] ?? config('website-content.'.$section.'.'.$key, $default);
    }
}
