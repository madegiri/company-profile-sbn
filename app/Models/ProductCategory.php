<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ProductCategory extends Model
{
    //
    use SoftDeletes;

    protected $fillable = ['brand_id', 'slug', 'category_name'];

    protected static function booted(): void
    {
        static::deleting(function (ProductCategory $category) {
            $products = $category->isForceDeleting()
                ? $category->products()->withTrashed()
                : $category->products();

            if ($products->exists()) {
                return false;
            }
        });
    }

    public function setCategoryNameAttribute($value)
    {
        $this->attributes['category_name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'product_category_id');
    }
}
