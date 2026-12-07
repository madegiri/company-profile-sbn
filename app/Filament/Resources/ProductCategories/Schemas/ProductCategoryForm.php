<?php

namespace App\Filament\Resources\ProductCategories\Schemas;

use App\Models\ProductCategory;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

class ProductCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                Select::make('brand_id')
                    ->label('Nama Brand')
                    ->relationship('brand', 'brand_name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('category_name')
                    ->label('Nama Kategori')
                    ->required()
                    ->maxLength(255)
                    ->unique(
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, Get $get) => $rule->where('brand_id', $get('brand_id')),
                    )
                    ->validationMessages([
                        'unique' => 'Brand ini sudah punya kategori dengan nama tersebut. Jika pernah dihapus, buka filter "Trashed" lalu Restore atau Force Delete datanya.',
                    ])

                    ->rule(function (Get $get, ?Model $record) {
                        $brandId = $get('brand_id');

                        return function (string $attribute, mixed $value, Closure $fail) use ($brandId, $record) {
                            $exists = ProductCategory::withTrashed()
                                ->where('brand_id', $brandId)
                                ->where('slug', Str::slug($value))
                                ->when($record, fn ($q) => $q->whereKeyNot($record->getKey()))
                                ->exists();

                            if ($exists) {
                                $fail('Nama ini menghasilkan slug yang sama dengan kategori lain di brand ini (termasuk yang sudah dihapus). Gunakan nama yang berbeda.');
                            }
                        };
                    }),
            ]);
    }
}
