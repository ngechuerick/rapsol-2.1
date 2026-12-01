<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Social Profiles
    |--------------------------------------------------------------------------
    |
    | PLACEHOLDERS: these three currently point at each network's home page.
    | Replace each one with the full address of your own profile, for example
    | 'https://www.linkedin.com/company/your-page'. The icons in the footer
    | and on the contact page link to these.
    |
    | To hide an icon, leave its address empty: ''.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Google Analytics
    |--------------------------------------------------------------------------
    |
    | Your GA4 Measurement ID (it looks like G-AB12CD34EF), set with
    | GOOGLE_ANALYTICS_ID in .env. While it is empty the site loads nothing
    | from Google. When it is set, Analytics still only loads for visitors
    | who accept analytics cookies in the banner.
    |
    */

    'google_analytics_id' => env('GOOGLE_ANALYTICS_ID', ''),

    'socials' => [
        'twitter'  => 'https://x.com/',
        'facebook' => 'https://www.facebook.com/',
        'linkedin' => 'https://www.linkedin.com/',
    ],

];
