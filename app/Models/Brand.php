<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Brand extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'slug', 'brand_logo', 'brand_name'
    ];

    protected static function booted(): void
    {
        static::deleting(function (Brand $brand) {
            $categories = $brand->isForceDeleting()
                ? $brand->productCategories()->withTrashed()
                : $brand->productCategories();

            if ($categories->exists()) {
                return false;
            }
        });
    }

    public function setBrandNameAttribute($value)
    {
        $this->attributes['brand_name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function productCategories()
    {
        return $this->hasMany(ProductCategory::class, 'brand_id');
    }

    protected function childRouteBindingRelationshipName($childType)
    {
        return $childType === 'category'
            ? 'productCategories'
            : parent::childRouteBindingRelationshipName($childType);
    }
}
