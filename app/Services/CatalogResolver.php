<?php

namespace App\Services;

use App\Models\LaptopExpertCategory;
use App\Models\LaptopExpertProduct;
use App\Models\SmaCategory;
use App\Models\SmaProduct;
use Illuminate\Http\Request;

class CatalogResolver
{
    public const SOURCE_MSK = 'msk';

    public const SOURCE_LAPTOPEXPERT = 'laptopexpert';

    /**
     * Resolve category + product model for category listing.
     *
     * @return array{category: SmaCategory|LaptopExpertCategory, productModel: class-string, isLaptopExpert: bool}
     */
    public static function resolveCategory(string $categoryKey, ?Request $request = null): array
    {
        $preferLe = self::preferLaptopExpert($request);

        $msk = SmaCategory::where('slug', $categoryKey)->orWhere('id', $categoryKey)->first();
        $lp = LaptopExpertCategory::where('slug', $categoryKey)->orWhere('id', $categoryKey)->first();

        if ($preferLe && $lp) {
            return [
                'category' => $lp,
                'productModel' => LaptopExpertProduct::class,
                'isLaptopExpert' => true,
            ];
        }

        if ($msk) {
            return [
                'category' => $msk,
                'productModel' => SmaProduct::class,
                'isLaptopExpert' => false,
            ];
        }

        if ($lp) {
            return [
                'category' => $lp,
                'productModel' => LaptopExpertProduct::class,
                'isLaptopExpert' => true,
            ];
        }

        abort(404);
    }

    /**
     * Resolve category + product for product detail within a category context.
     *
     * @return array{category: SmaCategory|LaptopExpertCategory, product: SmaProduct|LaptopExpertProduct, productModelClass: class-string}
     */
    public static function resolveProductInCategory(string $categoryKey, string $productKey, ?Request $request = null): array
    {
        $preferLe = self::preferLaptopExpert($request);

        $mskCategory = SmaCategory::where('slug', $categoryKey)->orWhere('id', $categoryKey)->first();
        $lpCategory = LaptopExpertCategory::where('slug', $categoryKey)->orWhere('id', $categoryKey)->first();

        if ($preferLe && $lpCategory) {
            $product = self::findProductInCategory(LaptopExpertProduct::class, $lpCategory->id, $productKey);

            return [
                'category' => $lpCategory,
                'product' => $product,
                'productModelClass' => LaptopExpertProduct::class,
            ];
        }

        if ($mskCategory) {
            $product = self::findProductInCategory(SmaProduct::class, $mskCategory->id, $productKey);

            return [
                'category' => $mskCategory,
                'product' => $product,
                'productModelClass' => SmaProduct::class,
            ];
        }

        if ($lpCategory) {
            $product = self::findProductInCategory(LaptopExpertProduct::class, $lpCategory->id, $productKey);

            return [
                'category' => $lpCategory,
                'product' => $product,
                'productModelClass' => LaptopExpertProduct::class,
            ];
        }

        abort(404);
    }

    public static function preferLaptopExpert(?Request $request): bool
    {
        if (! $request) {
            return false;
        }

        $catalog = strtolower(trim((string) $request->query('catalog', '')));

        return in_array($catalog, ['laptopexpert', 'laptop-expert', 'le'], true);
    }

    /**
     * @param  class-string<SmaProduct|LaptopExpertProduct>  $productModelClass
     */
    private static function findProductInCategory(string $productModelClass, int $categoryId, string $productKey)
    {
        return $productModelClass::query()
            ->where(function ($q) use ($productKey) {
                $q->where('id', $productKey)->orWhere('slug', $productKey);
            })
            ->where(function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId)
                    ->orWhere('subcategory_id', $categoryId);
            })
            ->firstOrFail();
    }
}
