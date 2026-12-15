<?php

return [
    'mark' => '/home-tk/tamkeen-mark.png',
    'hero_image' => '/home-tk/tamkeen-workshop.jpg',
    'email' => env('TAMKEEN_CONTACT_EMAIL', 'info@tamkeen-training.com'),
    'phone' => env('TAMKEEN_CONTACT_PHONE'),
    'colors' => [
        'primary' => '#125748',
        'primary-border' => '#125748',
        'primary-hover' => '#0d3029',
        'primary-border-hover' => '#0d3029',
        'primary-btn-color' => '#ffffff',
        'primary-btn-color-hover' => '#ffffff',
        'primary-btn-shadow' => 'rgba(18, 87, 72, .16)',
        'primary-btn-shadow-hover' => 'rgba(18, 87, 72, .27)',
        'front_body_background' => '#f7f8f2',
    ],
    'socials' => [
        'x' => env('TAMKEEN_SOCIAL_X'),
        'in' => env('TAMKEEN_SOCIAL_LINKEDIN'),
        'ig' => env('TAMKEEN_SOCIAL_INSTAGRAM'),
        'fb' => env('TAMKEEN_SOCIAL_FACEBOOK'),
        'snap' => env('TAMKEEN_SOCIAL_SNAPCHAT'),
    ],
];
