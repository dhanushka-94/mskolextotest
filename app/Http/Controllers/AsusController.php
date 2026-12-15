<?php

namespace App\Http\Controllers;

use App\Models\SmaProduct;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AsusController extends Controller
{
    /** sma_brands.id for ASUS */
    public const ASUS_BRAND_ID = 3;

    public function index(Request $request): View
    {
        $sort = $request->get('sort', 'featured');
        $stock = $request->get('stock', 'all'); // all|in_stock
        $line = $request->get('line', 'all'); // all|rog|professional

        $query = $this->asusBaseQuery()
            ->with(['category:id,name,slug', 'status:id,status_name'])
            ->select([
                'id', 'name', 'slug', 'code', 'price', 'promo_price', 'promotion',
                'quantity', 'category_id', 'subcategory_id', 'product_status',
                'image', 'brand', 'hide',
            ]);

        if ($stock === 'in_stock') {
            $query->where('quantity', '>', 0);
        }

        if ($line === 'rog') {
            $this->applyRogFilter($query);
        } elseif ($line === 'professional') {
            $this->applyProfessionalFilter($query);
        }

        $query->orderByRaw('CASE WHEN quantity > 0 THEN 0 ELSE 1 END');

        switch ($sort) {
            case 'price_asc':
                $query->orderByRaw('COALESCE(NULLIF(promo_price, 0), price) ASC');
                break;
            case 'price_desc':
                $query->orderByRaw('COALESCE(NULLIF(promo_price, 0), price) DESC');
                break;
            case 'name':
                $query->orderBy('name');
                break;
            case 'featured':
            default:
                $query->orderByRaw('CASE WHEN promotion = 1 AND promo_price > 0 THEN 0 ELSE 1 END')
                    ->orderBy('name');
                break;
        }

        $products = $query->paginate(24)->withQueryString();

        $featuredRog = $this->featuredLine('rog', 4);
        $featuredPro = $this->featuredLine('professional', 4);

        $canonical = route('asus.index');
        $canonicalParams = array_filter([
            'line' => $line !== 'all' ? $line : null,
            'page' => $products->currentPage() > 1 ? $products->currentPage() : null,
        ]);
        if (!empty($canonicalParams)) {
            $canonical = route('asus.index', $canonicalParams);
        }

        return view('brands.asus', compact(
            'products',
            'sort',
            'stock',
            'line',
            'canonical',
            'featuredRog',
            'featuredPro'
        ));
    }

    private function asusBaseQuery(): Builder
    {
        return SmaProduct::active()->where(function ($q) {
            $q->where('brand', self::ASUS_BRAND_ID)
                ->orWhere('name', 'like', '%ASUS%')
                ->orWhere('slug', 'like', '%asus%');
        });
    }

    private function applyRogFilter(Builder $query): void
    {
        $query->where(function ($q) {
            $q->where('name', 'like', '%ROG%')
                ->orWhere('slug', 'like', '%rog%')
                ->orWhere('name', 'like', '%TUF%')
                ->orWhere('slug', 'like', '%tuf%')
                ->orWhere('name', 'like', '%Republic of Gamers%');
        });
    }

    private function applyProfessionalFilter(Builder $query): void
    {
        $query->where('name', 'not like', '%ROG%')
            ->where('slug', 'not like', '%rog%')
            ->where('name', 'not like', '%TUF%')
            ->where('slug', 'not like', '%tuf%')
            ->where('name', 'not like', '%Republic of Gamers%');
    }

    private function featuredLine(string $line, int $limit): Collection
    {
        $query = $this->asusBaseQuery()
            ->with(['category:id,name,slug'])
            ->select([
                'id', 'name', 'slug', 'price', 'promo_price', 'promotion',
                'quantity', 'category_id', 'image', 'brand', 'hide',
            ])
            ->where('quantity', '>', 0);

        if ($line === 'rog') {
            $this->applyRogFilter($query);
        } else {
            $this->applyProfessionalFilter($query);
        }

        return $query
            ->orderByRaw('CASE WHEN promotion = 1 AND promo_price > 0 THEN 0 ELSE 1 END')
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }
}
