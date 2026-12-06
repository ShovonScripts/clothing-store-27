<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(string $slug): View
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'variants.color', 'media', 'sizeChart'])
            ->firstOrFail();

        $product->increment('views');

        $relatedProducts = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where(function ($query) use ($product) {
                $query->where('category_id', $product->category_id)
                    ->orWhereHas('category', function ($q) use ($product) {
                        $q->where('parent_id', $product->category?->parent_id);
                    });
            })
            ->with(['media', 'variants.color'])
            ->orderBy('id')
            ->limit(4)
            ->get();

        return view('storefront.product.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public function search(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $sort = (string) $request->query('sort', 'newest');

        if (! in_array($sort, ['newest', 'price_asc', 'price_desc', 'popular'], true)) {
            $sort = 'newest';
        }

        $productsQuery = Product::query()
            ->where('is_active', true)
            ->when($query !== '', function (Builder $builder) use ($query): void {
                $terms = preg_split('/\s+/u', $query, -1, PREG_SPLIT_NO_EMPTY) ?: [];

                foreach ($terms as $term) {
                    $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';

                    $builder->where(function (Builder $q) use ($like): void {
                        $q->whereRaw("name LIKE ? ESCAPE '!'", [$like])
                            ->orWhereRaw("name_bn LIKE ? ESCAPE '!'", [$like])
                            ->orWhereRaw("short_description LIKE ? ESCAPE '!'", [$like])
                            ->orWhereRaw("description LIKE ? ESCAPE '!'", [$like])
                            ->orWhereRaw("fabric LIKE ? ESCAPE '!'", [$like])
                            ->orWhereRaw("sku LIKE ? ESCAPE '!'", [$like])
                            ->orWhereHas('variants', fn (Builder $vq) => $vq->where('is_active', true)->whereRaw("sku LIKE ? ESCAPE '!'", [$like]))
                            ->orWhereHas('category', fn (Builder $cq) => $cq->whereRaw("name LIKE ? ESCAPE '!'", [$like])->orWhereRaw("name_bn LIKE ? ESCAPE '!'", [$like]));
                    });
                }
            })
            ->when($categorySlug !== '', function (Builder $builder) use ($categorySlug): void {
                $category = Category::query()->where('slug', $categorySlug)->where('is_active', true)->first();
                if ($category) {
                    $ids = $category->children()->where('is_active', true)->pluck('id')->push($category->id);
                    $builder->whereIn('category_id', $ids);
                }
            })
            ->with(['category', 'media', 'variants']);

        match ($sort) {
            'price_asc' => $productsQuery->orderBy('price', 'asc'),
            'price_desc' => $productsQuery->orderBy('price', 'desc'),
            'popular' => $productsQuery->orderByDesc('sold_count')->orderByDesc('views'),
            default => $productsQuery->orderByRaw('COALESCE(published_at, created_at) DESC')->orderByDesc('id'),
        };

        $products = $productsQuery
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'name_bn', 'slug', 'parent_id']);

        return view('storefront.search', [
            'query' => $query,
            'categorySlug' => $categorySlug,
            'sort' => $sort,
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function suggestions(Request $request): JsonResponse
    {
        $rateKey = 'search-suggestions:'.sha1((string) $request->ip());
        if (RateLimiter::tooManyAttempts($rateKey, 60)) {
            return response()->json(['error' => 'Too many requests'], 429);
        }
        RateLimiter::hit($rateKey);

        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $query).'%';

        $products = Product::query()
            ->where('is_active', true)
            ->where(function (Builder $q) use ($like): void {
                $q->whereRaw("name LIKE ? ESCAPE '!'", [$like])
                    ->orWhereRaw("name_bn LIKE ? ESCAPE '!'", [$like])
                    ->orWhereRaw("sku LIKE ? ESCAPE '!'", [$like])
                    ->orWhereHas('variants', fn (Builder $vq) => $vq->where('is_active', true)->whereRaw("sku LIKE ? ESCAPE '!'", [$like]))
                    ->orWhereHas('category', fn (Builder $cq) => $cq->whereRaw("name LIKE ? ESCAPE '!'", [$like])->orWhereRaw("name_bn LIKE ? ESCAPE '!'", [$like]));
            })
            ->with('media')
            ->limit(6)
            ->get(['id', 'name', 'name_bn', 'slug', 'price', 'sku']);

        return response()->json($products->map(function (Product $product): array {
            return [
                'id' => $product->id,
                'name' => $product->getDisplayNameAttribute(),
                'slug' => $product->slug,
                'url' => route('product.show', $product->slug),
                'price' => $product->price,
                'price_formatted' => '৳'.number_format($product->price / 100, 2),
                'image' => $product->getFirstImageUrl('thumb'),
                'sku' => $product->sku,
            ];
        }));
    }
}
