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
        'name'        => 'Rapsoltech Intergrated Solutions',
        'url'         => Site::url(),
        'logo'        => asset('android-chrome-512x512.png'),
        'image'       => asset('images/rapsoltech.jpg'),
        'description' => 'A Kenyan technology and consulting firm that builds business systems and advises the organisations that run on them.',
        'foundingDate' => '2020',
        'email'       => 'info@rapsoltechconsulting.co.ke',
        'telephone'   => '+254103184092',
        'address'     => [
            '@type'           => 'PostalAddress',
            'addressLocality' => 'Ruiru',
            'addressRegion'   => 'Kiambu',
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
        'name'      => 'Rapsoltech Intergrated Solutions',
        'publisher' => ['@id' => Site::url() . '/#organization'],
        'inLanguage' => 'en-KE',
    ];

    $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG;
@endphp
<script type="application/ld+json">{!! json_encode($organization, $flags) !!}</script>
<script type="application/ld+json">{!! json_encode($website, $flags) !!}</script>
