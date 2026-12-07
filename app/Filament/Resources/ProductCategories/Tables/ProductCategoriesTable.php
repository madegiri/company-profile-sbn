<?php

namespace App\Filament\Resources\ProductCategories\Tables;

use App\Models\ProductCategory;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProductCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                //
                TextColumn::make('brand.brand_name')
                    ->label('Nama Brand')
                    ->searchable(),

                TextColumn::make('category_name')
                    ->label('Nama Kategori')
                    ->searchable(),

                TextColumn::make('products_count')
                    ->label('Jumlah Produk')
                    ->counts('products'),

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
            ->defaultSort('category_name')
            ->filters([
                SelectFilter::make('brand_id')
                    ->label('Brand')
                    ->relationship('brand', 'brand_name'),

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
            ->before(function (DeleteAction $action, ProductCategory $record) {
                $count = $record->products()->count();

                if ($count > 0) {
                    Notification::make()
                        ->danger()
                        ->title('Kategori tidak dapat dihapus')
                        ->body("Kategori \"{$record->category_name}\" masih memiliki {$count} produk aktif. Hapus produknya terlebih dahulu.")
                        ->send();

                    $action->cancel();
                }
            });
    }

    public static function forceDeleteAction()
    {
        return ForceDeleteAction::make()
            ->before(function (ForceDeleteAction $action, ProductCategory $record) {
                $count = $record->products()->withTrashed()->count();

                if ($count > 0) {
                    Notification::make()
                        ->danger()
                        ->title('Kategori tidak dapat dihapus permanen')
                        ->body("Kategori \"{$record->category_name}\" masih memiliki {$count} produk (termasuk yang ada di Trashed). Hapus permanen produknya terlebih dahulu.")
                        ->send();

                    $action->cancel();
                }
            });
    }
}
