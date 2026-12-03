{{-- Structured data describing the organisation and the website, in the
     format search engines read (schema.org JSON-LD). Visitors never see it.

     Only facts that are stated elsewhere on the site are included. Social
     profiles appear once real addresses replace the placeholders in
     config/site.php. --}}
@php
    use App\Support\Site;

    $organization = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Organization',
        '@id'         => Site::url() . '/#organization',
        'name'        => 'Rapsoltech Integrated Solutions Limited',
        'alternateName' => ['Rapsoltech', 'Rapsoltech Integrated Solutions'],
        'slogan'      => 'Integrated Solutions. Reliable Results.',
        'url'         => Site::url(),
        'logo'        => asset('android-chrome-512x512.png'),
        'image'       => asset('images/rapsoltech.jpg'),
        'description' => 'A Kenyan company that looks after the technology and day-to-day operations of businesses, NGOs and public institutions: technology and digital services, business consulting, procurement and supply, logistics and corporate support.',
        'email'       => 'info@rapsoltechconsulting.co.ke',
        'telephone'   => '+254103184092',
        'address'     => [
            '@type'           => 'PostalAddress',
            'addressLocality' => 'Ruiru',
            'addressRegion'   => 'Kiambu County',
            'addressCountry'  => 'KE',
        ],
        'areaServed'  => ['Kenya', 'East Africa'],
        'contactPoint' => [
            '@type'             => 'ContactPoint',
            'contactType'       => 'customer service',
            'telephone'         => '+254103184092',
            'email'             => 'info@rapsoltechconsulting.co.ke',
            'availableLanguage' => ['English', 'Swahili'],
        ],
    ];

    if ($profiles = Site::socialProfiles()) {
        $organization['sameAs'] = $profiles;
    }

    $website = [
        '@context'  => 'https://schema.org',
        '@type'     => 'WebSite',
        '@id'       => Site::url() . '/#website',
        'url'       => Site::url(),
        'name'      => 'Rapsoltech Integrated Solutions',
        'publisher' => ['@id' => Site::url() . '/#organization'],
        'inLanguage' => 'en-KE',
    ];

    $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG;
@endphp
<script type="application/ld+json">{!! json_encode($organization, $flags) !!}</script>
<script type="application/ld+json">{!! json_encode($website, $flags) !!}</script>
