<?php

namespace App\Models;

use App\Support\Text;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'product_category_id', 'slug', 'product_thumbnail', 'product_name',
        'product_desc', 'rim_size', 'aspect_ratio', 'section_width',
        'speed_rating', 'product_specifications', 'product_features', 'product_benefits',
    ];

    protected function casts(): array
    {
        return ['product_specifications' => 'array'];
    }

    public function setProductNameAttribute($value)
    {
        $this->attributes['product_name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    // Brand diakses lewat kategori: Product::with('productCategory.brand')
    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->whereHas('productCategory.brand');
    }

    public function scopeFilterBy(Builder $query, ?string $brandSlug, ?string $categorySlug): Builder
    {
        return $query
            ->when($brandSlug, fn ($q) => $q->whereHas('productCategory.brand', fn ($b) => $b->where('slug', $brandSlug)))
            ->when($categorySlug, fn ($q) => $q->whereHas('productCategory', fn ($c) => $c->where('slug', $categorySlug)));
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, function ($q) use ($keyword) {
            $escaped = addcslashes($keyword, '\\%_');

            return $q->where('product_name', 'like', "%{$escaped}%");
        });
    }

    public function excerpt(int $limit = 120): string
    {
        return Text::excerpt($this->product_desc, $limit);
    }
}
