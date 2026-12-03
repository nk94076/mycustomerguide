<?php
/**
 * Copy this file to config/config.php and fill in your values.
 *   cp config/config.sample.php config/config.php
 * config.php is git-ignored, so your passwords never go to GitHub.
 */
return [
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'mycustomerguide',
        'user'    => 'mycustomerguide',
        'pass'    => 'CHANGE_ME',
        'charset' => 'utf8mb4',
    ],

    'site' => [
        'name'        => 'MyCustomerGuide',
        'tagline'     => 'Honest reviews & smart buying guides',
        'description' => 'Independent product reviews, comparisons and buying guides for electronics, home, kitchen, beauty, fashion and fitness products.',
        'url'         => 'https://mycustomerguide.com', // no trailing slash
        'email'       => 'contact@mycustomerguide.com',
        'currency'    => '₹',
        'social'      => [
            'facebook'  => '',
            'instagram' => '',
            'twitter'   => '',
            'youtube'   => '',
        ],
    ],

    // Items per listing page
    'per_page' => 12,

    // New visitor comments need admin approval before they show
    'moderate_comments' => true,

    // Paste your GA4 measurement ID (e.g. G-XXXXXXX) to enable analytics
    'ga4_id' => '',

    // Turn on only while debugging — shows PHP errors on screen
    'debug' => false,

    'timezone' => 'Asia/Kolkata',
];
