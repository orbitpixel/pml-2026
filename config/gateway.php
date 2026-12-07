<?php
declare(strict_types=1);
use App\Core\Env;
return [
    'cashfree' => [
        'client_id'     => Env::get('CASHFREE_CLIENT_ID', ''),
        'client_secret' => Env::get('CASHFREE_CLIENT_SECRET', ''),
        'environment'   => Env::get('CASHFREE_ENV', 'sandbox'),
        'api_version'   => Env::get('CASHFREE_API_VERSION', '2026-01-01'),
        'mock'          => Env::bool('CASHFREE_MOCK', false),
    ],
];
