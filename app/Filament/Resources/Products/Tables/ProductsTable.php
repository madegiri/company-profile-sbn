<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Brand;
use App\Models\ProductCategory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('productCategory.brand'))
            ->columns([
                //
                TextColumn::make('product_name')
                    ->label('Nama Produk')
                    ->searchable(),

                ImageColumn::make('product_thumbnail')
                    ->label('Gambar Produk')
                    ->disk('public')
                    ->visibility('public'),

                TextColumn::make('productCategory.brand.brand_name')
                    ->label('Nama Brand'),

                TextColumn::make('productCategory.category_name')
                    ->label('Nama Kategori Produk'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('product_name')
            ->filters([
                SelectFilter::make('brand')
                    ->label('Brand')
                    ->options(fn () => Brand::query()->orderBy('brand_name')->pluck('brand_name', 'id'))
                    ->query(fn (Builder $query, array $data) => $query->when(
                        $data['value'] ?? null,
                        fn (Builder $q, $brandId) => $q->whereHas(
                            'productCategory',
                            fn (Builder $c) => $c->where('brand_id', $brandId),
                        ),
                    )),

                // Nama kategori bisa sama di brand berbeda, jadi label memuat nama brand.
                SelectFilter::make('product_category_id')
                    ->label('Kategori')
                    ->options(fn () => ProductCategory::query()
                        ->with('brand')
                        ->orderBy('category_name')
                        ->get()
                        ->mapWithKeys(fn ($category) => [
                            $category->id => ($category->brand?->brand_name ?? '-') . ' - ' . $category->category_name,
                        ])
                        ->all())
                    ->searchable(),

                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
