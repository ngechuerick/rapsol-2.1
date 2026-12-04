<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Social Profiles
    |--------------------------------------------------------------------------
    |
    | X (Twitter) is the company's real profile. Facebook and LinkedIn still
    | point at each network's home page: replace them with the full address of
    | your own profile, for example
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

    'google_analytics_id' => env('GOOGLE_ANALYTICS_ID', 'G-7XDFWVLB1T'),

    /*
    |--------------------------------------------------------------------------
    | WhatsApp
    |--------------------------------------------------------------------------
    |
    | The number the floating WhatsApp button and the contact page open a
    | chat with, in international format without the plus sign, and the
    | message that is pre-filled for the visitor.
    |
    */

    'whatsapp' => [
        'number'  => env('WHATSAPP_NUMBER', '0717733360'),                                                                                                                                        
        'message' => env('WHATSAPP_MESSAGE', 'Hello Rapsoltech, I would like to make an enquiry.'),
    ],

    'socials' => [
        'twitter'  => 'https://x.com/rapsoltechcons',
        'facebook' => 'https://www.facebook.com/',
        'linkedin' => 'https://www.linkedin.com/company/rapsoltech-consulting',
    ],

];
