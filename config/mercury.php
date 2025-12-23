<?php

return [
    'api_key' => env('MERCURY_API_KEY'),
    'base_url' => env('MERCURY_BASE_URL', 'https://api.mercury.com'),
    'timeout' => env('MERCURY_TIMEOUT', 30),
];