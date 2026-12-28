<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Registered Twist Panels
    |--------------------------------------------------------------------------
    */
    'panels' => ['obelaw'],

    /*
    |--------------------------------------------------------------------------
    | Multi-Tenancy Integration (Database-per-Tenant)
    |--------------------------------------------------------------------------
    |
    | Default middleware used by TwistPanel::tenancy() when obelaw/ium-tenancy
    | is installed. Applied persistently to both HTTP and Livewire requests.
    |
    */
    'tenancy' => [
        'middleware' => \Obelaw\Ium\Tenancy\Http\Middleware\InitializeTenancy::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Verticals
    |--------------------------------------------------------------------------
    |
    | A product for one industry, built over the shared modules. Its package
    | adds itself here from its service provider, by the module that marks a
    | workspace as that industry's:
    |
    |   'verticals.blend' => [
    |       'requires' => ['accounting', 'sales'],  // it does not work without them
    |       'optional' => ['shipping'],             // it also adapts these when they are on
    |   ]
    |
    */
    'verticals' => [],
];
