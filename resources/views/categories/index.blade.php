@extends('layouts.app')

@section('title', 'Categories - MSK COMPUTERS')
@section('description', 'Browse our computer hardware categories including gaming PCs, laptops, monitors, and components at MSK COMPUTERS.')

@section('content')
<!-- Compact Header -->
<section class="bg-black py-6 md:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-2">Product Categories</h1>
            <p class="text-base md:text-lg text-gray-300">Explore our comprehensive range of computer hardware and technology solutions</p>
        </div>
    </div>
</section>

<!-- Categories List -->
<section class="py-8 md:py-12 bg-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-5">
            <label for="category-search" class="sr-only">Search categories</label>
            <input
                id="category-search"
                type="text"
                placeholder="Search categories or subcategories..."
                class="w-full rounded-xl border border-gray-800/60 bg-gray-900/60 px-4 py-3 text-sm text-white placeholder-gray-500 focus:border-primary-500/60 focus:outline-none"
            >
        </div>

        <div class="space-y-4">
            @foreach($categories as $category)
                @php($subcategories = $subcategoriesByParent[$category->id] ?? collect())
                <div class="category-item rounded-xl border border-gray-800/40 bg-gray-900/40 p-4 md:p-5" data-category-name="{{ strtolower($category->name) }}">
                    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                        <div>
                            <a href="{{ route('categories.show', $category->id) }}" class="text-base md:text-lg font-semibold text-white hover:text-primary-400 transition-colors">
                                        {{ $category->name }}
                            </a>
                            <p class="mt-1 text-xs md:text-sm text-gray-400">
                                {{ number_format($category->active_products_count ?? 0) }} products
                            </p>
                                    </div>
                                </div>
                                
                    @if($subcategories->isNotEmpty())
                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 md:gap-3">
                            @foreach($subcategories as $subcategory)
                                <a href="{{ route('categories.show', $subcategory->id) }}"
                                   class="subcategory-item rounded-lg border border-gray-800/50 bg-black/30 px-3 py-2 text-sm text-gray-200 hover:border-primary-500/40 hover:text-primary-300 transition-colors"
                                   data-subcategory-name="{{ strtolower($subcategory->name) }}">
                                    <span class="font-medium">{{ $subcategory->name }}</span>
                                    <span class="ml-2 text-xs text-gray-500">({{ number_format($subcategory->active_products_count ?? 0) }})</span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-3 text-xs text-gray-500">No subcategories listed.</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Quick Actions Section -->
<section class="py-12 bg-gray-900/50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">Need Help Finding Something?</h2>
        <p class="text-gray-300 mb-6">Our expert team can help you find the perfect computer solution</p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('products.index') }}" class="btn-primary px-6 py-3">Browse All Products</a>
            <a href="{{ route('contact-us.index') }}" class="btn-outline px-6 py-3">Contact Support</a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('category-search');
    const categoryItems = Array.from(document.querySelectorAll('.category-item'));

    if (!searchInput || categoryItems.length === 0) {
        return;
    }

    searchInput.addEventListener('input', function () {
        const query = searchInput.value.trim().toLowerCase();

        categoryItems.forEach((item) => {
            const categoryName = item.dataset.categoryName || '';
            const subcategoryItems = Array.from(item.querySelectorAll('.subcategory-item'));

            // Show/hide subcategory links by search
            let hasVisibleSubcategory = false;
            subcategoryItems.forEach((subItem) => {
                const subName = subItem.dataset.subcategoryName || '';
                const subMatch = query === '' || subName.includes(query);
                subItem.style.display = subMatch ? '' : 'none';
                if (subMatch) {
                    hasVisibleSubcategory = true;
                }
            });

            const categoryMatch = query === '' || categoryName.includes(query);
            const shouldShowCategory = categoryMatch || hasVisibleSubcategory;
            item.style.display = shouldShowCategory ? '' : 'none';
        });
    });
});
</script>
@endpush
