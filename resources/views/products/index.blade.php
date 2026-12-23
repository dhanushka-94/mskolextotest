@extends('layouts.app')

@section('title', 'Products - MSK COMPUTERS')
@section('description', 'Browse our extensive collection of computer hardware, gaming PCs, laptops, and accessories at MSK COMPUTERS.')

@section('content')
<!-- Page Header -->
<section class="bg-black py-8 md:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-3 md:mb-4">Our Products</h1>
            <p class="text-base md:text-xl text-gray-300 max-w-3xl mx-auto">Discover premium computer hardware and solutions tailored for your needs</p>
        </div>
    </div>
</section>

<!-- Filters and Products -->
<section class="py-8 md:py-12 bg-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 md:gap-8">
            <!-- Sidebar: Category + Subcategory -->
            <div class="lg:w-1/4">
                <div class="card p-6 sticky top-20">
                    <h3 class="text-lg font-semibold text-white mb-4">Categories</h3>

                    <div class="mb-4">
                        <input
                            id="sidebar-category-search"
                            type="text"
                            placeholder="Search category..."
                            class="input-field w-full"
                        >
                    </div>

                    <div class="mb-6 max-h-[60vh] overflow-y-auto pr-1 space-y-2" id="sidebar-category-tree">
                        <a href="{{ route('products.index') }}"
                           class="block py-2 px-3 rounded text-sm {{ !request('category') ? 'bg-primary-500 text-dark-900' : 'text-gray-300 hover:text-primary-400 hover:bg-gray-800/60' }}">
                            All Products
                        </a>

                        @foreach(($mainCategories ?? collect()) as $category)
                            @php
                                $children = ($subcategories[$category->id] ?? collect());
                                $isMainActive = request('category') == $category->slug || request('category') == (string) $category->id;
                            @endphp

                            <div class="category-tree-item" data-name="{{ strtolower($category->name) }}">
                                <a href="{{ route('products.index', ['category' => $category->slug ?: $category->id, 'search' => request('search')]) }}"
                                   class="block py-2 px-3 rounded text-sm font-medium {{ $isMainActive ? 'bg-primary-500 text-dark-900' : 'text-gray-200 hover:text-primary-400 hover:bg-gray-800/60' }}">
                                    {{ $category->name }}
                                </a>

                                @if($children->isNotEmpty())
                                    <div class="ml-3 mt-1 space-y-1 border-l border-gray-800 pl-2">
                                        @foreach($children as $sub)
                                            @php($isSubActive = request('category') == $sub->slug || request('category') == (string) $sub->id)
                                            <a href="{{ route('products.index', ['category' => $sub->slug ?: $sub->id, 'search' => request('search')]) }}"
                                               class="subcategory-tree-item block py-1.5 px-2 rounded text-xs {{ $isSubActive ? 'bg-primary-500 text-dark-900 font-semibold' : 'text-gray-400 hover:text-primary-300 hover:bg-gray-800/50' }}"
                                               data-name="{{ strtolower($sub->name) }}">
                                                {{ $sub->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>

            <!-- Products Area -->
            <div class="lg:w-3/4">
                <!-- Search Results Info -->
                @if(request('category') || request('search'))
                    <div class="mb-6">
                        <p class="text-gray-300">
                            @if(request('search'))
                                Search results for "<span class="text-primary-400">{{ request('search') }}</span>"
                            @elseif(request('category'))
                                Category: <span class="text-primary-400">{{ $categories->where('slug', request('category'))->first()->name ?? 'Selected Category' }}</span>
                            @endif
                            - {{ $products->total() }} products found
                        </p>
                    </div>
                @endif

                @if($products->count() > 0)
                    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                        @foreach($products as $product)
                            <div class="card overflow-hidden border border-gray-800/40 bg-[#111111]">
                                <div class="flex flex-col sm:flex-row h-full">
                                    <div class="sm:w-1/3 relative">
                                        <a href="{{ route('products.show', ['category' => $product->category->slug ?: $product->category->id, 'product' => $product->slug]) }}">
                                            <img src="{{ $product->images[0] ?? 'https://via.placeholder.com/640x360?text=No+Image' }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-full h-32 sm:h-full object-cover">
                                        </a>

                                        @if($product->is_on_sale)
                                            <div class="absolute top-2 left-2">
                                                <span class="badge-sale">SALE</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="sm:w-2/3 p-3 md:p-4 flex flex-col">
                                        <div class="flex items-start justify-between gap-2 mb-2">
                                            <span class="text-xs text-primary-400 font-medium">{{ $product->category->name }}</span>
                                            @if($product->stock_quantity > 0)
                                                <span class="badge-stock whitespace-nowrap text-[10px]">In Stock</span>
                                            @else
                                                <span class="badge-out-of-stock whitespace-nowrap text-[10px]">Out of Stock</span>
                                            @endif
                                        </div>

                                        <h3 class="text-sm md:text-base font-semibold text-white mb-2 leading-tight">
                                            <a href="{{ route('products.show', ['category' => $product->category->slug ?: $product->category->id, 'product' => $product->slug]) }}"
                                               class="hover:text-primary-400 transition-colors line-clamp-2">
                                                {{ $product->name }}
                                            </a>
                                        </h3>

                                        <div class="mb-2">
                                            @if($product->is_on_sale)
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs text-gray-500 line-through">LKR {{ number_format($product->price, 2) }}</span>
                                                    <span class="text-base font-bold text-[#f59e0b]">LKR {{ number_format($product->promo_price, 2) }}</span>
                                                </div>
                                            @else
                                                @if($product->price > 0)
                                                    <span class="text-base font-bold text-white">LKR {{ number_format($product->price, 2) }}</span>
                                                @else
                                                    <span class="text-sm font-bold text-[#f59e0b]">Contact for Price</span>
                                                @endif
                                            @endif
                                        </div>

                                        <div class="mt-auto pt-2">
                                            @if($product->can_add_to_cart)
                                                <button class="btn-primary px-3 py-1.5 text-xs w-full sm:w-auto" onclick="addToCart({{ $product->id }})">
                                                    Add to Cart
                                                </button>
                                            @else
                                                <button class="btn-secondary px-3 py-1.5 text-xs opacity-50 cursor-not-allowed w-full sm:w-auto" disabled
                                                        title="{{ $product->cart_restriction_reason }}">
                                                    {{ $product->cart_restriction_reason ?: 'Unavailable' }}
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-12">
                        {{ $products->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-16">
                        <svg class="w-24 h-24 text-gray-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.137 0-4.146-.832-5.657-2.343"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-white mb-2">No Products Found</h3>
                        <p class="text-gray-400 mb-6">Sorry, we couldn't find any products matching your criteria.</p>
                        <a href="{{ route('products.index') }}" class="btn-primary">View All Products</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const categorySearchInput = document.getElementById('sidebar-category-search');
    const categoryTreeItems = document.querySelectorAll('.category-tree-item');

    if (categorySearchInput) {
        categorySearchInput.addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();

            categoryTreeItems.forEach((item) => {
                const parentName = item.dataset.name || '';
                const subItems = item.querySelectorAll('.subcategory-tree-item');
                let hasSubMatch = false;

                subItems.forEach((sub) => {
                    const subName = sub.dataset.name || '';
                    const subMatch = query === '' || subName.includes(query);
                    sub.style.display = subMatch ? '' : 'none';
                    if (subMatch) {
                        hasSubMatch = true;
                    }
                });

                const parentMatch = query === '' || parentName.includes(query);
                item.style.display = (parentMatch || hasSubMatch) ? '' : 'none';
            });
        });
    }

    function addToCart(productId) {
        // TODO: Implement add to cart functionality
        alert('Add to cart functionality will be implemented in the next phase!');
    }
</script>
@endpush
