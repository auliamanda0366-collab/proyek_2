
<?php

use App\Models\Admin;
use App\Models\Pelanggan;

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'pelanggan',
    ],

    'guards' => [
        // Login pelanggan
        'web' => [
            'driver' => 'session',
            'provider' => 'pelanggan',
        ],

        // Login admin
        'admin' => [
            'driver' => 'session',
            'provider' => 'admin',
        ],
    ],

    'providers' => [
        'pelanggan' => [
            'driver' => 'eloquent',
            'model' => Pelanggan::class,
        ],

        'admin' => [
            'driver' => 'eloquent',
            'model' => Admin::class,
        ],
    ],

    'passwords' => [
        'pelanggan' => [
            'provider' => 'pelanggan',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'admin' => [
            'provider' => 'admin',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
