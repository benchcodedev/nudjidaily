<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Nudji Daily Brand Identity (@nudjidaily)
    |--------------------------------------------------------------------------
    | Edit brand name, tagline, Shopee store URL, contact info & nav links here.
    */
    'brand' => [
        'name' => 'Nudji Daily',
        'short_name' => 'nudji',
        'wordmark' => 'nudji daily®',
        'tagline' => 'Your on-the-go practical oatmeal nutrition for busy days.',
        'badge' => 'Practical. Wholesome. Zero fuss.',
        'instagram_handle' => '@nudjidaily',
        'instagram_url' => 'https://instagram.com/nudjidaily',
        'copyright_year' => '2026',
        'trademark' => 'BENCHCODE™',
    ],

    /*
    |--------------------------------------------------------------------------
    | Primary Store URL (All "Shop Now" buttons point here)
    |--------------------------------------------------------------------------
    | TODO: confirm with client — replace with the official Nudji Daily Shopee URL.
    */
    'shop' => [
        'shopee_url' => 'https://shopee.co.id/nudjidaily', // TODO: confirm with client (official Shopee store URL)
        'shopee_label' => 'Shopee Official Store',
        'qr_target_url' => 'https://instagram.com/nudjidaily', // TODO: confirm with client (Shopee or Instagram @nudjidaily)
        'qr_caption' => 'Scan for @nudjidaily / Shopee',
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact Details
    |--------------------------------------------------------------------------
    | TODO: confirm with client — update official email, WhatsApp, address & hours.
    */
    'contact' => [
        'whatsapp_number' => '6281200000000', // TODO: confirm with client (international format without +)
        'whatsapp_display' => '+62 812-0000-0000 (TODO: confirm)',
        'email' => 'hello@nudjidaily.id', // TODO: confirm with client
        'address' => 'Jakarta, Indonesia (TODO: add confirmed operational address)', // TODO: confirm with client
        'hours' => 'Monday – Friday, 09:00 – 17:00 WIB (TODO: confirm)', // TODO: confirm with client
    ],

    /*
    |--------------------------------------------------------------------------
    | Global Marquee Strip Copy
    |--------------------------------------------------------------------------
    */
    'marquee_items' => [
        'ZERO FUSS',
        '14G PROTEIN',
        '9G FIBER',
        'OATMEAL',
        'ON-THE-GO',
    ],

    /*
    |--------------------------------------------------------------------------
    | Verified Nutrition Facts per Sachet (ONLY verified facts)
    |--------------------------------------------------------------------------
    */
    'nutrition_summary' => [
        [
            'label' => 'Energy',
            'value' => '~240',
            'unit' => 'kcal',
            'caption' => 'Balanced nutrition per sachet',
        ],
        [
            'label' => 'Protein',
            'value' => '14',
            'unit' => 'g',
            'caption' => 'High protein per sachet',
        ],
        [
            'label' => 'Fiber',
            'value' => '9',
            'unit' => 'g',
            'caption' => 'Rich in fiber per sachet',
        ],
        [
            'label' => 'Fat',
            'value' => '~1.5',
            'unit' => 'g',
            'caption' => 'Low fat per sachet',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Navbar & Footer Navigation
    |--------------------------------------------------------------------------
    */
    'nav' => [
        ['label' => 'Home', 'route' => 'home', 'match' => ['home']],
        ['label' => 'About', 'route' => 'about', 'match' => ['about']],
        ['label' => 'How It Works', 'route' => 'how-to-use', 'match' => ['how-to-use']],
        ['label' => 'Products', 'route' => 'products.index', 'match' => ['products.index', 'products.show']],
        ['label' => 'Resources', 'route' => 'resources.index', 'match' => ['resources.index', 'resources.show']],
        ['label' => 'Contact', 'route' => 'contact', 'match' => ['contact']],
    ],

    'footer' => [
        'menu' => [
            ['label' => 'Home', 'route' => 'home'],
            ['label' => 'About Us', 'route' => 'about'],
            ['label' => 'How It Works', 'route' => 'how-to-use'],
            ['label' => 'Products', 'route' => 'products.index'],
            ['label' => 'Lifestyle Stories', 'route' => 'lifestyle'],
            ['label' => 'Resources', 'route' => 'resources.index'],
        ],
        'info' => [
            ['label' => 'Reviews', 'route' => 'reviews'],
            ['label' => 'Contact', 'route' => 'contact'],
            ['label' => 'Privacy Policy', 'route' => 'legal.privacy'],
            ['label' => 'Terms & Conditions', 'route' => 'legal.terms'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default SEO & Open Graph
    |--------------------------------------------------------------------------
    */
    'seo' => [
        'title_suffix' => ' | Nudji Daily',
        'default_title' => 'Nudji Daily — Practical On-The-Go Oatmeal Meal Replacement',
        'default_description' => 'Nudji Daily is a practical oatmeal-based meal replacement you can mix or shake with cold or room-temp water — no hot water needed. About 240 kcal, 14g protein, and 9g fiber per sachet.',
        'og_image' => 'hero-product.jpg',
    ],
];
