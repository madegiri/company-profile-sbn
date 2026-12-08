<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\CompanyBranch;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    //
    private const PER_PAGE = 3;

    public function index(Request $request)
    {
        $q = $this->keyword($request);

        return view('public.products.index', [
            'products' => $this->listing($q),
            'q' => $q,
        ]);
    }

    public function brand(Request $request, Brand $brand)
    {
        return $this->brandPage($request, $brand, null);
    }

    public function category(Request $request, Brand $brand, ProductCategory $category)
    {
        return $this->brandPage($request, $brand, $category);
    }

    public function show(Product $product)
    {
        $product->load('productCategory.brand');

        abort_unless($product->productCategory?->brand, 404);

        [$sameBrand, $otherBrands] = $this->relatedProducts($product);

        return view('public.products.show', [
            'product'  => $product,
            'branches' => CompanyBranch::query()->orderBy('branch_name')->get(),
            'sameBrand'   => $sameBrand,
            'otherBrands' => $otherBrands,
        ]);
    }

    private function relatedProducts(Product $product): array
    {
        $category = $product->productCategory;

        $base = fn () => Product::query()
            ->visible()
            ->with('productCategory.brand')
            ->whereKeyNot($product->getKey())
            ->latest()
            ->limit(3);

        // 1) Brand sama + kategori sama
        $sameBrand = $base()
            ->where('product_category_id', $category->getKey())
            ->get();

        // 2) Kategori sama (slug sama) + brand berbeda
        $otherBrands = $base()
            ->whereNotIn('id', $sameBrand->modelKeys())
            ->whereHas('productCategory', fn ($c) => $c
                ->where('slug', $category->slug)
                ->where('brand_id', '!=', $category->brand_id))
            ->get();

        return [$sameBrand, $otherBrands];
    }

    private function brandPage(Request $request, Brand $brand, ?ProductCategory $category)
    {
        $q = $this->keyword($request);

        return view('public.products.brand', [
            'brand' => $brand,
            'categories' => $brand->productCategories()->orderBy('category_name')->get(),
            'activeCategory' => $category,
            'products' => $this->listing($q, $brand->slug, $category?->slug),
            'q' => $q,
        ]);
    }

    private function listing(?string $q, ?string $brandSlug = null, ?string $categorySlug = null): LengthAwarePaginator
    {
        return Product::query()
            ->visible()
            ->filterBy($brandSlug, $categorySlug)
            ->search($q)
            ->with('productCategory.brand')
            ->latest()
            ->paginate(self::PER_PAGE)

            ->appends(array_filter(['q' => $q]));
    }

    private function keyword(Request $request): ?string
    {
        $q = Str::limit(trim((string) $request->query('q')), 100, '');

        return $q === '' ? null : $q;
    }
}
