<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Business / contact details
    |--------------------------------------------------------------------------
    */
    'name'        => 'Frank Ibrahim',
    'agency'      => 'Farmers Insurance',
    'phone'       => '(248) 767-6887',
    'phone_link'  => '+12487676887',
    'address'     => '305 N Pontiac Trail, Walled Lake, MI 48390',
    'license'     => 'MI License #19353044',
    'public_email'=> 'Frank.Pyasso@FarmersAgency.com',

    /*
    |--------------------------------------------------------------------------
    | Where new-lead admin notifications are delivered (Frank's business inbox)
    |--------------------------------------------------------------------------
    */
    'notify_email' => env('FRANK_NOTIFY_EMAIL', 'Frank.Pyasso@FarmersAgency.com'),

    /*
    |--------------------------------------------------------------------------
    | Private dashboard login (single admin — Frank)
    |--------------------------------------------------------------------------
    */
    'admin_email'    => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),

];
