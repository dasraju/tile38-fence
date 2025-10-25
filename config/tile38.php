<?php
return [
    'host' => env('TILE38_HOST', 'tile38'),
    'port' => (int) env('TILE38_PORT', 9851),
    // optional AUTH if you set one in tile38: 'auth' => env('TILE38_AUTH', null),
];
