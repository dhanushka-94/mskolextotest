{{-- LaptopExpert block for mobile nav (injected after Ugreen, or at end of category list if Ugreen missing) --}}
@if(isset($laptopExpertMenuCategories) && $laptopExpertMenuCategories->isNotEmpty())
    <div class="space-y-3 pt-2 mt-2 border-t border-blue-900/40">
        <h3 class="text-blue-400 font-semibold text-sm uppercase tracking-wider border-b border-blue-900/40 pb-2">{{ $laptopExpertMenuLabel ?? 'Laptops' }}</h3>
        @foreach($laptopExpertMenuCategories as $category)
            <div class="mb-1">
                <div class="flex items-center">
                    @if($category->subcategories->count() > 0)
                        <div class="flex-1 flex items-center py-2 px-3 cursor-default rounded-lg bg-blue-500/10 border border-blue-500/25 text-blue-100">
                            <svg class="w-4 h-4 mr-3 text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                            </svg>
                            <span class="font-medium text-sm">{{ $category->name }}</span>
                        </div>
                        <button type="button" class="p-2 text-blue-300 hover:text-white transition-colors mobile-category-toggle" data-category="le-{{ $category->id }}">
                            <svg class="w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    @else
                        <a href="{{ route('categories.show', ['category' => $category->slug ?: $category->id, 'catalog' => 'laptopexpert']) }}"
                           class="flex-1 flex items-center py-2 px-3 transition-colors rounded-lg group bg-blue-500/10 border border-blue-500/25 text-blue-100 hover:bg-blue-500/20">
                            <svg class="w-4 h-4 mr-3 text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                            </svg>
                            <span class="font-medium text-sm">{{ $category->name }}</span>
                        </a>
                    @endif
                </div>
                @if($category->subcategories->count() > 0)
                    <div class="mobile-subcategories ml-6 mt-1 space-y-1 hidden" id="mobile-subcategories-le-{{ $category->id }}">
                        @foreach($category->subcategories as $subcategory)
                            <a href="{{ route('categories.show', ['category' => $subcategory->slug ?: $subcategory->id, 'catalog' => 'laptopexpert']) }}"
                               class="flex items-center px-3 py-1.5 text-sm rounded text-blue-200/90 hover:text-blue-100 hover:bg-blue-950/40">
                                <svg class="w-3 h-3 mr-2 text-blue-400/80" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/>
                                </svg>
                                <span>{{ $subcategory->name }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endif
