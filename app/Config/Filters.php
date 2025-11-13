<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;

class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     */
    public $aliases = [
        'csrf'     => CSRF::class,
        'toolbar'  => DebugToolbar::class,
        'honeypot' => Honeypot::class,
        'auth'     => \App\Filters\AuthFilter::class, // 🔥 PAKE FULL NAMESPACE
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     */
    public $globals = [
    'before' => [
        // 'honeypot',
        // 'csrf', // 🔥 COMMENT INI
    ],
    'after' => [
        'toolbar',
        // 'honeypot',
    ],
];
    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     */
    public $methods = [];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     */
    public $filters = [];
}