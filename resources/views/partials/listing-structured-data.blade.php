{{-- Breadcrumb + product list JSON-LD. Expects $listName, $crumbs [name => url], $items [[name, url]] --}}
@php
    $position = 0;
    $breadcrumbLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($crumbs)->map(function ($url, $name) use (&$position) {
            return ['@type' => 'ListItem', 'position' => ++$position, 'name' => $name, 'item' => $url];
        })->values()->all(),
    ];
    $itemListLd = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => $listName,
        'itemListElement' => collect($items)->values()->map(fn ($item, $i) => [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $item['name'],
            'url' => $item['url'],
        ])->all(),
    ];
    $jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG;
@endphp
<script type="application/ld+json">{!! json_encode($breadcrumbLd, $jsonFlags) !!}</script>
@if(count($items))
<script type="application/ld+json">{!! json_encode($itemListLd, $jsonFlags) !!}</script>
@endif
