<?php

// Credentials live in .env, never in code.
return [
    'key' => env('PESAPAL_CONSUMER_KEY'),
    'secret' => env('PESAPAL_CONSUMER_SECRET'),
    'env' => env('PESAPAL_ENV', 'sandbox'),           // sandbox | live
    'currency' => env('PESAPAL_CURRENCY', 'UGX'),
    'country' => env('PESAPAL_COUNTRY', 'UG'),
    'ipn_url' => env('PESAPAL_IPN_URL'),               // must be publicly reachable; falls back to this app's /pesapal/ipn
];
