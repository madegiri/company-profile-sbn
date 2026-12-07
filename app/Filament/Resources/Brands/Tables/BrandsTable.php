<?php

namespace App\Filament\Resources\Brands\Tables;

use App\Models\Brand;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BrandsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('brand_name')
                    ->label('Nama Brand')
                    ->searchable(),

                ImageColumn::make('brand_logo')
                    ->label('Logo Brand')
                    ->disk('public'),

                TextColumn::make('product_categories_count')
                    ->label('Jumlah Kategori Produk')
                    ->counts('productCategories'),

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
            ->defaultSort('brand_name')
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                static::deleteAction(),
                static::forceDeleteAction(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                    // ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function deleteAction()
    {
        return DeleteAction::make()
            ->before(function (DeleteAction $action, Brand $record) {
                $count = $record->productCategories()->count();

                if ($count > 0) {
                    Notification::make()
                        ->danger()
                        ->title('Brand tidak dapat dihapus')
                        ->body("Brand \"{$record->brand_name}\" masih memiliki {$count} kategori aktif. Hapus kategorinya terlebih dahulu.")
                        ->send();

                    $action->cancel();
                }
            });
    }

    public static function forceDeleteAction()
    {
        return ForceDeleteAction::make()
            ->before(function (ForceDeleteAction $action, Brand $record) {
                $count = $record->productCategories()->withTrashed()->count();

                if ($count > 0) {
                    Notification::make()
                        ->danger()
                        ->title('Brand tidak dapat dihapus permanen')
                        ->body("Brand \"{$record->brand_name}\" masih memiliki {$count} kategori (termasuk yang ada di Trashed). Hapus permanen kategorinya terlebih dahulu.")
                        ->send();

                    $action->cancel();
                }
            });
    }
}
