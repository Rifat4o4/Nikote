<?php

return [
    'provider' => env('MAP_PROVIDER', 'google'), // google or leaflet

    'google' => [
        'browser_key' => env('GOOGLE_MAPS_BROWSER_KEY', ''),
        'server_key' => env('GOOGLE_MAPS_SERVER_KEY', ''),
        'map_id' => env('GOOGLE_MAPS_MAP_ID', 'NIKOTE_DARK_NAVY_MAP'),
        'default_center' => [
            'lat' => 23.7925, // Gulshan 1, Dhaka
            'lng' => 90.4078,
        ],
        'default_zoom' => 14,
        'region' => 'bd',
    ],

    'leaflet' => [
        'tile_url' => 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        'attribution' => '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    ],
];
