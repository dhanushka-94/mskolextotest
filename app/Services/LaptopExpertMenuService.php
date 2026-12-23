<?php

namespace App\Services;

use App\Models\LaptopExpertCategory;
use App\Models\LaptopExpertProduct;
use Illuminate\Support\Collection;

class LaptopExpertMenuService
{
    /**
     * Categories for the dedicated "Laptops" navigation block.
     * Tries config IDs, then slugs, then main categories that have visible products.
     */
    public static function menuCategories(): Collection
    {
        $lpConfig = config('category-ordering.laptopexpert', []);
        $lpMainOrder = self::parseIdList($lpConfig['main_category_order'] ?? []);
        $lpSubOrder = $lpConfig['subcategory_order'] ?? [];
        $slugOrder = self::parseSlugList($lpConfig['main_category_slugs'] ?? []);

        $categories = collect();

        if (! empty($lpMainOrder)) {
            $categories = self::loadByIds($lpMainOrder, $lpSubOrder);
        }

        if ($categories->isEmpty() && ! empty($slugOrder)) {
            $categories = self::loadBySlugs($slugOrder, $lpSubOrder);
        }

        if ($categories->isEmpty()) {
            $categories = self::loadMainCategoriesWithProducts();
        }

        return $categories->map(function ($category) use ($lpSubOrder) {
            $orderedIds = $lpSubOrder[(int) $category->id] ?? [];
            if (! empty($orderedIds) && $category->relationLoaded('subcategories')) {
                $category->setRelation(
                    'subcategories',
                    $category->subcategories->sortBy(function ($sub) use ($orderedIds) {
                        $index = array_search((int) $sub->id, $orderedIds, true);

                        return $index === false ? 9999 : $index;
                    })->values()
                );
            }
            $category->source = 'laptopexpert';

            return $category;
        })->values();
    }

    public static function categoryShowUrl(LaptopExpertCategory $category): string
    {
        return route('categories.show', [
            'category' => $category->slug ?: $category->id,
            'catalog' => 'laptopexpert',
        ]);
    }

    /**
     * @param  array<int|string>  $ids
     */
    private static function parseIdList(array $ids): array
    {
        $env = env('LAPTOPEXPERT_MENU_CATEGORY_IDS');
        if (is_string($env) && trim($env) !== '') {
            $ids = array_map('intval', array_filter(array_map('trim', explode(',', $env))));
        }

        return array_values(array_filter(array_map('intval', $ids)));
    }

    /**
     * @param  array<int|string>  $slugs
     * @return array<int, string>
     */
    private static function parseSlugList(array $slugs): array
    {
        $env = env('LAPTOPEXPERT_MENU_CATEGORY_SLUGS');
        if (is_string($env) && trim($env) !== '') {
            $slugs = array_filter(array_map('trim', explode(',', $env)));
        }

        return array_values(array_filter(array_map('strtolower', $slugs)));
    }

    /**
     * @param  array<int>  $ids
     */
    private static function loadByIds(array $ids, array $lpSubOrder): Collection
    {
        return LaptopExpertCategory::query()
            ->whereIn('id', $ids)
            ->with('subcategories')
            ->get()
            ->sortBy(function ($category) use ($ids) {
                $index = array_search((int) $category->id, $ids, true);

                return $index === false ? 9999 : $index;
            })
            ->values();
    }

    /**
     * @param  array<int, string>  $slugs
     */
    private static function loadBySlugs(array $slugs, array $lpSubOrder): Collection
    {
        $rows = LaptopExpertCategory::query()
            ->where(function ($q) use ($slugs) {
                foreach ($slugs as $slug) {
                    $q->orWhere('slug', $slug);
                }
            })
            ->with('subcategories')
            ->get();

        return collect($slugs)
            ->map(fn (string $slug) => $rows->first(fn ($c) => strtolower((string) $c->slug) === $slug))
            ->filter()
            ->values();
    }

    /**
     * Main LE categories (and laptop subcategories) that have at least one visible product.
     */
    private static function loadMainCategoriesWithProducts(): Collection
    {
        $prioritySlugs = ['brand-new-laptop', 'used-laptop', 'laptop', 'laptop-accessories'];

        $all = LaptopExpertCategory::query()
            ->with('subcategories')
            ->get();

        $withProducts = $all->filter(function (LaptopExpertCategory $cat) {
            return self::visibleProductCount($cat) > 0;
        });

        $main = $withProducts->filter(function (LaptopExpertCategory $cat) {
            $pid = $cat->parent_id;

            return $pid === null || $pid === '' || $pid === 0 || $pid === '0';
        });

        $laptopParentIds = $all
            ->filter(function (LaptopExpertCategory $cat) {
                $pid = $cat->parent_id;

                return ($pid === null || $pid === '' || $pid === 0 || $pid === '0')
                    && stripos($cat->name, 'laptop') !== false;
            })
            ->pluck('id')
            ->all();

        $laptopSubs = $withProducts->filter(function (LaptopExpertCategory $cat) use ($laptopParentIds) {
            return $cat->parent_id && in_array((int) $cat->parent_id, array_map('intval', $laptopParentIds), true);
        });

        $merged = $laptopSubs->isNotEmpty()
            ? $laptopSubs->merge($main)->unique('id')
            : $main;

        if ($merged->isEmpty()) {
            $merged = $withProducts;
        }

        return $merged->sortBy(function (LaptopExpertCategory $cat) use ($prioritySlugs) {
            $slug = strtolower((string) ($cat->slug ?? ''));
            $idx = array_search($slug, $prioritySlugs, true);

            return $idx === false ? 100 + ord(substr($cat->name, 0, 1)) : $idx;
        })->values();
    }

    private static function visibleProductCount(LaptopExpertCategory $cat): int
    {
        return (int) LaptopExpertProduct::query()
            ->where('hide', 0)
            ->where(function ($q) use ($cat) {
                $q->where('category_id', $cat->id)
                    ->orWhere('subcategory_id', $cat->id);
            })
            ->count();
    }
}
