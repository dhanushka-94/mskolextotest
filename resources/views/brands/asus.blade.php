@extends('layouts.app')

@section('title', 'Buy ASUS Sri Lanka | ROG Republic of Gamers & Professional Products — MSK Computers Ragama')
@section('description', 'Buy ASUS in Sri Lanka at MSK Computers Ragama — ROG Republic of Gamers gaming laptops, motherboards & TUF gear, plus ASUS professional and consumer laptops, monitors and PC parts. Local stock, warranty help, island-wide delivery.')
@section('keywords', 'buy ASUS Sri Lanka, ASUS Sri Lanka, ASUS dealer Sri Lanka, ASUS ROG Sri Lanka, Republic of Gamers Sri Lanka, ROG laptop Sri Lanka, ASUS motherboard Sri Lanka, ASUS monitor Sri Lanka, ASUS TUF Sri Lanka, ASUS professional Sri Lanka, ASUS consumer laptop, ASUS Ragama, MSK Computers ASUS, ASUS price Sri Lanka')
@section('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')
@section('canonical', $canonical)
@section('og_title', 'ASUS Sri Lanka — ROG & Professional at MSK Computers')
@section('og_description', 'Shop ASUS ROG Republic of Gamers and ASUS professional/consumer products in Sri Lanka. Local stock in Ragama with island-wide delivery.')
@section('og_type', 'website')
@section('og_image_alt', 'ASUS and ROG Republic of Gamers products at MSK Computers Sri Lanka')

@push('structured_data')
@php
    $itemListElements = [];
    foreach ($products as $index => $product) {
        if (!$product->category) {
            continue;
        }
        $url = route('products.show', [
            'category' => $product->category->slug ?: $product->category->id,
            'product' => $product->slug,
        ]);
        $price = ($product->is_on_sale && $product->promo_price > 0) ? (float) $product->promo_price : (float) $product->price;
        $isRog = stripos($product->name, 'ROG') !== false
            || stripos($product->name, 'TUF') !== false
            || stripos((string) $product->slug, 'rog') !== false
            || stripos((string) $product->slug, 'tuf') !== false;
        $itemListElements[] = [
            '@type' => 'ListItem',
            'position' => $products->firstItem() + $index,
            'url' => $url,
            'name' => $product->name,
            'item' => [
                '@type' => 'Product',
                'name' => $product->name,
                'url' => $url,
                'image' => $product->main_image,
                'sku' => $product->code,
                'brand' => [
                    '@type' => 'Brand',
                    'name' => $isRog ? 'ASUS ROG' : 'ASUS',
                ],
                'offers' => [
                    '@type' => 'Offer',
                    'priceCurrency' => 'LKR',
                    'price' => number_format($price, 2, '.', ''),
                    'availability' => $product->stock_quantity > 0
                        ? 'https://schema.org/InStock'
                        : 'https://schema.org/OutOfStock',
                    'areaServed' => [
                        '@type' => 'Country',
                        'name' => 'Sri Lanka',
                    ],
                    'seller' => [
                        '@type' => 'Organization',
                        'name' => 'MSK Computers',
                    ],
                ],
            ],
        ];
    }

    $structured = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'ASUS Sri Lanka', 'item' => route('asus.index')],
                ],
            ],
            [
                '@type' => 'CollectionPage',
                '@id' => route('asus.index') . '#webpage',
                'url' => route('asus.index'),
                'name' => 'Buy ASUS Sri Lanka — ROG Republic of Gamers & Professional | MSK Computers',
                'description' => 'ASUS ROG Republic of Gamers and ASUS professional/consumer products for sale in Sri Lanka at MSK Computers, Ragama.',
                'inLanguage' => 'en-LK',
                'isPartOf' => ['@type' => 'WebSite', 'name' => 'MSK Computers', 'url' => url('/')],
                'about' => [
                    ['@type' => 'Brand', 'name' => 'ASUS', 'alternateName' => 'ASUS Professional and Consumer'],
                    ['@type' => 'Brand', 'name' => 'ASUS ROG', 'alternateName' => 'Republic of Gamers'],
                ],
                'mainEntity' => [
                    '@type' => 'ItemList',
                    'name' => 'ASUS products in Sri Lanka at MSK Computers',
                    'numberOfItems' => $products->total(),
                    'itemListElement' => $itemListElements,
                ],
            ],
            [
                '@type' => 'Store',
                'name' => 'MSK Computers',
                'url' => url('/'),
                'telephone' => '+94112959005',
                'priceRange' => '$$',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'No.296/3D, Delpe Junction',
                    'addressLocality' => 'Ragama',
                    'addressRegion' => 'Western Province',
                    'addressCountry' => 'LK',
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => 7.0286,
                    'longitude' => 79.9181,
                ],
                'areaServed' => [
                    '@type' => 'Country',
                    'name' => 'Sri Lanka',
                ],
                'makesOffer' => [
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Product',
                            'name' => 'ASUS ROG Republic of Gamers products in Sri Lanka',
                            'brand' => ['@type' => 'Brand', 'name' => 'ASUS ROG'],
                        ],
                    ],
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Product',
                            'name' => 'ASUS Professional and Consumer products in Sri Lanka',
                            'brand' => ['@type' => 'Brand', 'name' => 'ASUS'],
                        ],
                    ],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Where can I buy ASUS ROG products in Sri Lanka?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'MSK Computers in Ragama stocks ASUS ROG (Republic of Gamers) motherboards, laptops, and gaming components with local support and island-wide delivery across Sri Lanka.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Does MSK Computers sell ASUS professional and consumer products?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Yes. MSK Computers offers ASUS professional and consumer-level products including everyday laptops, motherboards, monitors, and PC components for work, study, and home use in Sri Lanka.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'What is the difference between ASUS ROG and ASUS consumer products?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'ASUS ROG (Republic of Gamers) focuses on high-performance gaming hardware. ASUS professional and consumer lines cover productivity laptops, mainstream motherboards, monitors, and everyday PC components.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Can I get ASUS products delivered anywhere in Sri Lanka?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Yes. MSK Computers offers island-wide delivery in Sri Lanka for ASUS ROG and professional/consumer products purchased online or from the Ragama showroom.',
                        ],
                    ],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($structured, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="asus-brand-page">
    {{-- Hero --}}
    <section class="asus-hero relative overflow-hidden border-b border-[#e31c25]/25" aria-labelledby="asus-hero-heading">
        <div class="asus-hero-glow" aria-hidden="true"></div>
        <div class="asus-hero-grid" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 lg:py-20">
            <nav class="mb-7 text-sm text-gray-500" aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ url('/') }}" class="hover:text-white transition-colors">Home</a></li>
                    <li aria-hidden="true" class="text-gray-700">/</li>
                    <li class="text-[#ff4d57] font-medium" aria-current="page">ASUS Sri Lanka</li>
                </ol>
            </nav>

            <div class="grid lg:grid-cols-[1.15fr_0.85fr] gap-10 lg:gap-14 items-center">
                <div>
                    <div class="flex flex-wrap items-center gap-4 sm:gap-6 mb-7">
                        <img src="{{ asset('images/brands/asus-logo.png') }}"
                             alt="ASUS logo — buy ASUS professional and consumer products in Sri Lanka"
                             class="h-9 sm:h-11 w-auto object-contain asus-logo-fade"
                             width="170" height="44" decoding="async">
                        <span class="hidden sm:block w-px h-10 bg-white/15" aria-hidden="true"></span>
                        <img src="{{ asset('images/brands/asus-rog-logo.png') }}"
                             alt="ASUS ROG Republic of Gamers logo — Sri Lanka"
                             class="h-14 sm:h-16 w-auto object-contain asus-logo-fade"
                             width="150" height="64" decoding="async">
                    </div>

                    <p class="text-[11px] sm:text-xs tracking-[0.3em] uppercase text-[#ff4d57] mb-3 font-semibold">
                        MSK Computers · Ragama · Sri Lanka
                    </p>

                    <h1 id="asus-hero-heading" class="text-3xl sm:text-4xl lg:text-5xl xl:text-[3.35rem] font-black text-white leading-[1.12] mb-5 max-w-3xl">
                        Buy <span class="text-[#ff4d57]">ASUS</span> in Sri Lanka — ROG &amp; Professional
                    </h1>

                    <p class="max-w-2xl text-sm sm:text-base text-gray-300 leading-relaxed mb-7">
                        Official-feel catalogue for <strong class="text-white">ROG — Republic of Gamers｜Sri Lankan ASUS</strong>
                        gaming gear and <strong class="text-white">ASUS Professional &amp; Consumer</strong> products —
                        with showroom advice in Ragama and island-wide delivery.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 mb-8">
                        <a href="#asus-rog"
                           class="asus-btn-primary inline-flex items-center gap-2 px-5 py-3 text-white font-bold rounded-lg">
                            <img src="{{ asset('images/brands/asus-rog-logo.png') }}" alt="" class="h-5 w-auto" width="28" height="20" aria-hidden="true">
                            Explore ROG
                        </a>
                        <a href="#asus-professional"
                           class="inline-flex items-center px-5 py-3 border border-white/25 hover:border-white/60 text-white font-semibold rounded-lg transition-colors">
                            Professional &amp; Consumer
                        </a>
                        <a href="#asus-products"
                           class="inline-flex items-center px-4 py-3 text-[#ff4d57] hover:text-white font-semibold transition-colors text-sm">
                            Browse all ASUS →
                        </a>
                    </div>

                    <ul class="flex flex-wrap gap-2.5" aria-label="Why buy ASUS at MSK Computers Sri Lanka">
                        <li class="asus-chip">Island-wide delivery</li>
                        <li class="asus-chip">Ragama showroom support</li>
                        <li class="asus-chip">Warranty guidance</li>
                        <li class="asus-chip">ROG + everyday ASUS</li>
                    </ul>
                </div>

                <div class="hidden lg:grid grid-cols-1 gap-4">
                    <a href="{{ route('asus.index', ['line' => 'rog']) }}#asus-products" class="asus-quick-card asus-quick-card--rog group">
                        <div class="flex items-center justify-between gap-3 mb-3">
                            <img src="{{ asset('images/brands/asus-rog-logo.png') }}" alt="" class="h-12 w-auto object-contain" width="120" height="48" aria-hidden="true">
                            <span class="text-[10px] font-bold tracking-wider text-[#ff4d57] bg-[#e31c25]/20 border border-[#e31c25]/40 px-2 py-1 rounded">GAMING</span>
                        </div>
                        <h2 class="text-lg font-bold text-white mb-1 group-hover:text-[#ff4d57] transition-colors">ROG｜Sri Lankan ASUS</h2>
                        <p class="text-xs text-gray-400 leading-relaxed">Republic of Gamers laptops, boards &amp; TUF performance builds.</p>
                    </a>
                    <a href="{{ route('asus.index', ['line' => 'professional']) }}#asus-products" class="asus-quick-card group">
                        <div class="flex items-center justify-between gap-3 mb-3">
                            <img src="{{ asset('images/brands/asus-logo.png') }}" alt="" class="h-8 w-auto object-contain" width="120" height="32" aria-hidden="true">
                            <span class="text-[10px] font-bold tracking-wider text-gray-300 bg-white/10 border border-white/15 px-2 py-1 rounded">PRO / HOME</span>
                        </div>
                        <h2 class="text-lg font-bold text-white mb-1 group-hover:text-gray-200 transition-colors">Professional &amp; Consumer</h2>
                        <p class="text-xs text-gray-400 leading-relaxed">Work, study &amp; everyday ASUS laptops, monitors and parts.</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Dual brand pillars --}}
    <section class="py-12 md:py-16 bg-[#070708] border-b border-white/5" aria-label="ASUS product lines in Sri Lanka">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="text-2xl sm:text-3xl font-bold text-white mb-3">Two ASUS lines. One Sri Lankan store.</h2>
                <p class="text-sm sm:text-base text-gray-400 leading-relaxed">
                    Choose high-performance <strong class="text-gray-200">ROG Republic of Gamers</strong> or reliable
                    <strong class="text-gray-200">ASUS Professional &amp; Consumer</strong> — both available at MSK Computers.
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-6 md:gap-8">
                {{-- ROG --}}
                <article id="asus-rog" class="asus-pillar asus-pillar--rog scroll-mt-24">
                    <div class="flex items-start justify-between gap-4 mb-5">
                        <img src="{{ asset('images/brands/asus-rog-logo.png') }}"
                             alt="ROG Republic of Gamers — buy ASUS gaming brand in Sri Lanka"
                             class="h-16 sm:h-20 w-auto object-contain"
                             width="180" height="80" loading="lazy" decoding="async">
                        <span class="text-xs font-bold tracking-wider text-[#ff4d57] bg-[#e31c25]/15 border border-[#e31c25]/30 px-2.5 py-1 rounded">GAMING</span>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-white mb-2">
                        ROG — Republic of Gamers｜Sri Lankan ASUS
                    </h3>
                    <p class="text-[#ff4d57] text-sm font-semibold mb-3">High-performance gaming line</p>
                    <p class="text-gray-400 text-sm sm:text-base leading-relaxed mb-5">
                        High-refresh gaming laptops, ROG / TUF motherboards, power-focused components, and enthusiast gear
                        for competitive play and creator builds — stocked for Sri Lankan gamers.
                    </p>
                    <ul class="text-sm text-gray-300 space-y-2.5 mb-6">
                        <li class="flex gap-2.5"><span class="text-[#e31c25] shrink-0">▸</span> ASUS ROG Strix &amp; gaming motherboards</li>
                        <li class="flex gap-2.5"><span class="text-[#e31c25] shrink-0">▸</span> TUF Gaming series for durable performance</li>
                        <li class="flex gap-2.5"><span class="text-[#e31c25] shrink-0">▸</span> Ideal for FPS, esports, and content creation PCs</li>
                    </ul>

                    @if($featuredRog->count())
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            @foreach($featuredRog as $product)
                                @php
                                    $url = $product->category
                                        ? route('products.show', ['category' => $product->category->slug ?: $product->category->id, 'product' => $product->slug])
                                        : '#';
                                @endphp
                                <a href="{{ $url }}" class="group rounded-xl border border-white/10 bg-black/45 p-3 hover:border-[#e31c25]/55 hover:-translate-y-0.5 transition-all duration-300">
                                    <div class="aspect-square mb-2 bg-white/[0.03] rounded-lg overflow-hidden">
                                        <img src="{{ $product->main_image }}" alt="{{ $product->name }} — ASUS ROG Sri Lanka" class="w-full h-full object-contain p-2 group-hover:scale-105 transition-transform duration-500" loading="lazy" decoding="async" width="200" height="200">
                                    </div>
                                    <p class="text-xs text-white line-clamp-2 group-hover:text-[#ff4d57]">{{ $product->name }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <a href="{{ route('asus.index', ['line' => 'rog']) }}#asus-products"
                       class="asus-btn-primary inline-flex items-center font-bold text-white px-5 py-3 rounded-lg">
                        Shop ROG in Sri Lanka
                    </a>
                </article>

                {{-- Professional / Consumer --}}
                <article id="asus-professional" class="asus-pillar asus-pillar--pro scroll-mt-24">
                    <div class="flex items-start justify-between gap-4 mb-5">
                        <img src="{{ asset('images/brands/asus-logo.png') }}"
                             alt="ASUS professional and consumer products — Sri Lanka"
                             class="h-10 sm:h-12 w-auto object-contain"
                             width="180" height="48" loading="lazy" decoding="async">
                        <span class="text-xs font-bold tracking-wider text-gray-300 bg-white/10 border border-white/15 px-2.5 py-1 rounded">PRO / HOME</span>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-white mb-2">
                        ASUS Professional &amp; Consumer
                    </h3>
                    <p class="text-gray-300 text-sm font-semibold mb-3">Everyday &amp; business ASUS in Sri Lanka</p>
                    <p class="text-gray-400 text-sm sm:text-base leading-relaxed mb-5">
                        Reliable ASUS laptops, Prime / Pro motherboards, eye-care monitors, and components for office,
                        education, and home PCs — with MSK local guidance.
                    </p>
                    <ul class="text-sm text-gray-300 space-y-2.5 mb-6">
                        <li class="flex gap-2.5"><span class="text-gray-400 shrink-0">▸</span> ASUS Vivobook, Zenbook &amp; productivity laptops</li>
                        <li class="flex gap-2.5"><span class="text-gray-400 shrink-0">▸</span> Prime / ProArt-class boards and monitors</li>
                        <li class="flex gap-2.5"><span class="text-gray-400 shrink-0">▸</span> Stable builds for work, study, and family use</li>
                    </ul>

                    @if($featuredPro->count())
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            @foreach($featuredPro as $product)
                                @php
                                    $url = $product->category
                                        ? route('products.show', ['category' => $product->category->slug ?: $product->category->id, 'product' => $product->slug])
                                        : '#';
                                @endphp
                                <a href="{{ $url }}" class="group rounded-xl border border-white/10 bg-black/45 p-3 hover:border-gray-400/50 hover:-translate-y-0.5 transition-all duration-300">
                                    <div class="aspect-square mb-2 bg-white/[0.03] rounded-lg overflow-hidden">
                                        <img src="{{ $product->main_image }}" alt="{{ $product->name }} — ASUS Sri Lanka" class="w-full h-full object-contain p-2 group-hover:scale-105 transition-transform duration-500" loading="lazy" decoding="async" width="200" height="200">
                                    </div>
                                    <p class="text-xs text-white line-clamp-2 group-hover:text-gray-300">{{ $product->name }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <a href="{{ route('asus.index', ['line' => 'professional']) }}#asus-products"
                       class="inline-flex items-center font-bold text-black bg-gray-200 hover:bg-white px-5 py-3 rounded-lg transition-colors">
                        Shop Professional &amp; Consumer
                    </a>
                </article>
            </div>
        </div>
    </section>

    {{-- Full catalogue --}}
    <section id="asus-products" class="py-12 md:py-16 bg-[#070708] scroll-mt-20" aria-labelledby="asus-products-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-8">
                <div>
                    <h2 id="asus-products-heading" class="text-2xl sm:text-3xl font-bold text-white mb-2">
                        ASUS Products for Sale in Sri Lanka
                    </h2>
                    <p class="text-gray-400 text-sm sm:text-base">
                        Live catalogue · Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }}
                        @if($line === 'rog') · ROG / TUF filter
                        @elseif($line === 'professional') · Professional &amp; Consumer filter
                        @endif
                    </p>
                </div>

                <form method="GET" action="{{ route('asus.index') }}" class="asus-filters flex flex-wrap gap-2.5" role="search" aria-label="Filter ASUS products">
                    <label class="sr-only" for="asus-line">Product line</label>
                    <select id="asus-line" name="line" onchange="this.form.submit()"
                            class="asus-select">
                        <option value="all" {{ $line === 'all' ? 'selected' : '' }}>All ASUS lines</option>
                        <option value="rog" {{ $line === 'rog' ? 'selected' : '' }}>ROG / TUF Gaming</option>
                        <option value="professional" {{ $line === 'professional' ? 'selected' : '' }}>Professional &amp; Consumer</option>
                    </select>

                    <label class="sr-only" for="asus-stock">Stock filter</label>
                    <select id="asus-stock" name="stock" onchange="this.form.submit()"
                            class="asus-select">
                        <option value="all" {{ $stock === 'all' ? 'selected' : '' }}>All stock</option>
                        <option value="in_stock" {{ $stock === 'in_stock' ? 'selected' : '' }}>In stock only</option>
                    </select>

                    <label class="sr-only" for="asus-sort">Sort</label>
                    <select id="asus-sort" name="sort" onchange="this.form.submit()"
                            class="asus-select">
                        <option value="featured" {{ $sort === 'featured' ? 'selected' : '' }}>Featured</option>
                        <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>Name A–Z</option>
                        <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>
            </div>

            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 md:gap-6">
                    @foreach($products as $product)
                        @php
                            $productUrl = $product->category
                                ? route('products.show', ['category' => $product->category->slug ?: $product->category->id, 'product' => $product->slug])
                                : '#';
                            $displayPrice = ($product->is_on_sale && $product->promo_price > 0) ? $product->promo_price : $product->price;
                            $isRogCard = stripos($product->name, 'ROG') !== false
                                || stripos($product->name, 'TUF') !== false
                                || stripos((string) $product->slug, 'rog') !== false
                                || stripos((string) $product->slug, 'tuf') !== false;
                        @endphp
                        <article class="asus-product-card group bg-[#121214] rounded-xl border border-white/5 overflow-hidden">
                            <div class="relative overflow-hidden">
                                <a href="{{ $productUrl }}" class="block aspect-square bg-gradient-to-b from-white/[0.04] to-transparent">
                                    <img src="{{ $product->main_image }}"
                                         alt="{{ $product->name }} — {{ $isRogCard ? 'ASUS ROG' : 'ASUS' }} Sri Lanka price at MSK Computers"
                                         class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500"
                                         loading="lazy" decoding="async" width="400" height="400">
                                </a>
                                <div class="absolute top-3 left-3 flex flex-col gap-2 z-10">
                                    @if($isRogCard)
                                        <span class="bg-[#e31c25] text-white text-[10px] font-bold tracking-wider px-2 py-1 rounded shadow-lg shadow-red-900/30">ROG / TUF</span>
                                    @else
                                        <span class="bg-zinc-200 text-black text-[10px] font-bold tracking-wider px-2 py-1 rounded">ASUS</span>
                                    @endif
                                    @if($product->is_on_sale)
                                        <span class="bg-white text-black text-[10px] font-bold px-2 py-1 rounded">SALE</span>
                                    @endif
                                </div>
                                <div class="absolute top-3 right-3 z-10">
                                    @if($product->stock_quantity > 0)
                                        <span class="bg-emerald-600/95 text-white text-[10px] font-semibold px-2 py-1 rounded backdrop-blur-sm">In Stock</span>
                                    @else
                                        <span class="bg-zinc-700/95 text-zinc-200 text-[10px] font-semibold px-2 py-1 rounded backdrop-blur-sm">Out of Stock</span>
                                    @endif
                                </div>
                            </div>
                            <div class="p-4 sm:p-5">
                                @if($product->category)
                                    <p class="text-[11px] uppercase tracking-wide text-[#ff4d57] mb-1.5">{{ $product->category->name }}</p>
                                @endif
                                <h3 class="text-sm sm:text-base font-semibold text-white leading-snug mb-3 line-clamp-2 min-h-[2.5rem]">
                                    <a href="{{ $productUrl }}" class="hover:text-[#ff4d57] transition-colors">{{ $product->name }}</a>
                                </h3>
                                <div class="flex items-end justify-between gap-3">
                                    <div>
                                        @if($product->is_on_sale && $product->promo_price > 0)
                                            <p class="text-xs text-gray-500 line-through">LKR {{ number_format($product->price, 0) }}</p>
                                            <p class="text-lg font-bold text-white">LKR {{ number_format($product->promo_price, 0) }}</p>
                                        @else
                                            <p class="text-lg font-bold text-white">LKR {{ number_format($displayPrice, 0) }}</p>
                                        @endif
                                    </div>
                                    <a href="{{ $productUrl }}" class="shrink-0 text-xs font-bold px-3.5 py-2 rounded-lg bg-[#e31c25]/15 text-[#ff4d57] border border-[#e31c25]/30 hover:bg-[#e31c25] hover:text-white transition-colors">View</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-10 asus-pagination">{{ $products->links() }}</div>
            @else
                <div class="text-center py-16 border border-[#e31c25]/20 rounded-xl bg-[#121214]">
                    <p class="text-gray-300 mb-4">No ASUS products match these filters.</p>
                    <a href="{{ route('asus.index') }}" class="text-[#ff4d57] hover:underline">Clear filters</a>
                </div>
            @endif
        </div>
    </section>

    {{-- SEO + FAQ --}}
    <section class="py-14 md:py-20 border-t border-[#e31c25]/15 bg-gradient-to-b from-[#070708] to-black" aria-labelledby="asus-seo-heading">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div>
                <h2 id="asus-seo-heading" class="text-2xl sm:text-3xl font-bold text-white mb-4">
                    Buy ASUS &amp; ROG in Sri Lanka at MSK Computers
                </h2>
                <p class="text-gray-400 leading-relaxed mb-4">
                    Looking for the best place to <strong class="text-gray-200">buy ASUS in Sri Lanka</strong>?
                    MSK Computers in Ragama is your local destination for
                    <strong class="text-gray-200">ASUS ROG — Republic of Gamers</strong> performance hardware and
                    <strong class="text-gray-200">ASUS professional and consumer-level products</strong> for office and home.
                </p>
                <p class="text-gray-400 leading-relaxed">
                    Compare ASUS gaming motherboards, ROG laptops, TUF build parts, Vivobook / Zenbook-class notebooks,
                    Prime boards, and ASUS monitors with live prices in LKR. Visit our Delpe Junction showroom or order
                    online with island-wide delivery and after-sales support across Sri Lanka.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div class="border border-[#e31c25]/25 rounded-xl p-5 bg-[#121214]/90">
                    <h3 class="text-lg font-bold text-white mb-2">ROG — Republic of Gamers｜Sri Lankan ASUS</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Built for gamers who want higher clocks, better cooling, and RGB-ready platforms.
                        Ask our team for ROG / TUF recommendations matched to your budget and games.
                    </p>
                </div>
                <div class="border border-white/10 rounded-xl p-5 bg-[#121214]/90">
                    <h3 class="text-lg font-bold text-white mb-2">ASUS Professional &amp; Consumer</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Dependable ASUS devices for students, offices, and families — balanced performance,
                        long-term reliability, and easy upgrades with MSK local warranty guidance.
                    </p>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-bold text-white mb-4">ASUS Sri Lanka — frequently asked</h3>
                <div class="space-y-3" itemscope itemtype="https://schema.org/FAQPage">
                    <details class="asus-faq" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <summary class="asus-faq__q" itemprop="name">Where can I buy ASUS ROG products in Sri Lanka?</summary>
                        <div class="asus-faq__a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">MSK Computers in Ragama stocks ASUS ROG (Republic of Gamers) motherboards, laptops, and gaming components with local support and island-wide delivery across Sri Lanka.</p>
                        </div>
                    </details>
                    <details class="asus-faq" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <summary class="asus-faq__q" itemprop="name">Does MSK sell ASUS professional and consumer products?</summary>
                        <div class="asus-faq__a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Yes. We offer ASUS professional and consumer-level products including everyday laptops, motherboards, monitors, and PC components for work, study, and home use.</p>
                        </div>
                    </details>
                    <details class="asus-faq" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <summary class="asus-faq__q" itemprop="name">Do you deliver ASUS products island-wide in Sri Lanka?</summary>
                        <div class="asus-faq__a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Yes. Order online or from our Ragama showroom — MSK Computers delivers ASUS ROG and professional/consumer products across Sri Lanka.</p>
                        </div>
                    </details>
                    <details class="asus-faq" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <summary class="asus-faq__q" itemprop="name">ROG vs ASUS consumer — which should I buy?</summary>
                        <div class="asus-faq__a" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Choose ROG / TUF for high-performance gaming. Choose ASUS professional and consumer lines for productivity laptops, mainstream boards, monitors, and everyday PC builds.</p>
                        </div>
                    </details>
                </div>
            </div>

            <div class="rounded-xl border border-white/10 bg-[#121214]/80 p-5 sm:p-6">
                <h3 class="text-lg font-bold text-white mb-3">Why shop ASUS at MSK Computers?</h3>
                <ul class="grid sm:grid-cols-2 gap-2.5 text-sm text-gray-400">
                    <li class="flex gap-2"><span class="text-[#e31c25]">✓</span> Live ASUS catalogue with LKR prices</li>
                    <li class="flex gap-2"><span class="text-[#e31c25]">✓</span> Showroom at Delpe Junction, Ragama</li>
                    <li class="flex gap-2"><span class="text-[#e31c25]">✓</span> Island-wide delivery &amp; payment options</li>
                    <li class="flex gap-2"><span class="text-[#e31c25]">✓</span> Help choosing ROG vs everyday ASUS</li>
                </ul>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .asus-brand-page {
        --asus-red: #e31c25;
        --asus-red-bright: #ff4d57;
        background: #070708;
        color: #f3f4f6;
    }
    .asus-hero {
        background:
            radial-gradient(ellipse 70% 55% at 80% 10%, rgba(227, 28, 37, 0.22) 0%, transparent 55%),
            radial-gradient(ellipse 50% 40% at 10% 80%, rgba(227, 28, 37, 0.08) 0%, transparent 50%),
            linear-gradient(165deg, #0a0a0b 0%, #12080a 48%, #070708 100%);
    }
    .asus-hero-glow {
        position: absolute; inset: auto -8% -18% 40%; height: 50%;
        background: radial-gradient(circle, rgba(227, 28, 37, 0.28), transparent 70%);
        filter: blur(48px); pointer-events: none;
        animation: asusPulse 7s ease-in-out infinite;
    }
    .asus-hero-grid {
        position: absolute; inset: 0;
        background-image:
            linear-gradient(rgba(255,255,255,0.028) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.028) 1px, transparent 1px);
        background-size: 52px 52px;
        mask-image: linear-gradient(180deg, rgba(0,0,0,.45), transparent 88%);
        pointer-events: none;
    }
    @keyframes asusPulse {
        0%, 100% { opacity: .85; transform: scale(1); }
        50% { opacity: 1; transform: scale(1.06); }
    }
    .asus-logo-fade { animation: asusFadeIn .7s ease both; }
    .asus-logo-fade:nth-child(3) { animation-delay: .12s; }
    @keyframes asusFadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .asus-btn-primary {
        background: #e31c25;
        transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
        box-shadow: 0 8px 24px rgba(227, 28, 37, 0.28);
    }
    .asus-btn-primary:hover {
        background: #c41820;
        transform: translateY(-1px);
        box-shadow: 0 12px 28px rgba(227, 28, 37, 0.38);
    }
    .asus-chip {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .02em;
        color: #d1d5db;
        background: rgba(255,255,255,.04);
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 999px;
        padding: .4rem .75rem;
    }
    .asus-quick-card {
        display: block;
        border-radius: 1rem;
        border: 1px solid rgba(255,255,255,.12);
        background: rgba(0,0,0,.45);
        padding: 1.25rem 1.35rem;
        transition: border-color .25s ease, transform .25s ease, background .25s ease;
    }
    .asus-quick-card:hover {
        border-color: rgba(255,255,255,.28);
        transform: translateY(-2px);
        background: rgba(0,0,0,.6);
    }
    .asus-quick-card--rog {
        border-color: rgba(227, 28, 37, .35);
        background: linear-gradient(145deg, rgba(26,5,7,.75), rgba(0,0,0,.55));
    }
    .asus-quick-card--rog:hover { border-color: rgba(227, 28, 37, .7); }
    .asus-pillar {
        border-radius: 1rem;
        padding: 1.5rem;
        transition: transform .3s ease, box-shadow .3s ease;
    }
    @media (min-width: 768px) {
        .asus-pillar { padding: 2rem; }
    }
    .asus-pillar:hover { transform: translateY(-3px); }
    .asus-pillar--rog {
        border: 1px solid rgba(227, 28, 37, .35);
        background: linear-gradient(155deg, #1a0507 0%, #0d0d0f 45%, #000 100%);
        box-shadow: 0 0 0 0 rgba(227, 28, 37, 0);
    }
    .asus-pillar--rog:hover { box-shadow: 0 20px 48px rgba(227, 28, 37, 0.14); }
    .asus-pillar--pro {
        border: 1px solid rgba(255,255,255,.12);
        background: linear-gradient(155deg, #121214 0%, #0d0d0f 45%, #000 100%);
    }
    .asus-pillar--pro:hover { box-shadow: 0 20px 48px rgba(0, 0, 0, 0.45); }
    .asus-select {
        background: #141416;
        border: 1px solid rgba(227, 28, 37, 0.28);
        color: #fff;
        font-size: .875rem;
        border-radius: .6rem;
        padding: .65rem .85rem;
        outline: none;
        transition: border-color .2s ease;
    }
    .asus-select:focus { border-color: #e31c25; }
    .asus-product-card {
        transition: border-color .3s ease, box-shadow .3s ease, transform .3s ease;
    }
    .asus-product-card:hover {
        border-color: rgba(227, 28, 37, 0.45);
        box-shadow: 0 18px 44px rgba(227, 28, 37, 0.12);
        transform: translateY(-3px);
    }
    .asus-faq {
        border: 1px solid rgba(255,255,255,.1);
        border-radius: .75rem;
        background: #121214;
        overflow: hidden;
    }
    .asus-faq[open] { border-color: rgba(227, 28, 37, .35); }
    .asus-faq__q {
        cursor: pointer;
        list-style: none;
        padding: 1rem 1.15rem;
        font-weight: 600;
        color: #fff;
        font-size: .95rem;
    }
    .asus-faq__q::-webkit-details-marker { display: none; }
    .asus-faq__q::after {
        content: '+';
        float: right;
        color: #ff4d57;
        font-weight: 700;
    }
    .asus-faq[open] .asus-faq__q::after { content: '–'; }
    .asus-faq__a {
        padding: 0 1.15rem 1.1rem;
        color: #9ca3af;
        font-size: .875rem;
        line-height: 1.6;
    }
    .asus-pagination nav [aria-current="page"] span {
        background: #e31c25 !important; border-color: #e31c25 !important; color: #fff !important;
    }
    @media (prefers-reduced-motion: reduce) {
        .asus-hero-glow, .asus-logo-fade { animation: none; }
        .asus-product-card, .asus-pillar, .asus-btn-primary { transition: none; }
    }
</style>
@endpush
