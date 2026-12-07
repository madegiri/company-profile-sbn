<?php

namespace App\Filament\Resources\Brands\Schemas;

use App\Models\Brand;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                TextInput::make('brand_name')
                    ->label('Nama Brand')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->validationMessages([
                        'unique' => 'Nama brand sudah dipakai. Jika brand ini pernah dihapus, buka filter "Trashed" lalu Restore atau Force Delete datanya.',
                    ])

                    ->rule(fn (?Model $record) => function (string $attribute, mixed $value, Closure $fail) use ($record) {
                        $exists = Brand::withTrashed()
                            ->where('slug', Str::slug($value))
                            ->when($record, fn ($q) => $q->whereKeyNot($record->getKey()))
                            ->exists();

                        if ($exists) {
                            $fail('Nama ini menghasilkan slug yang sama dengan brand lain (termasuk yang sudah dihapus). Gunakan nama yang berbeda.');
                        }
                    }),

                FileUpload::make('brand_logo')
                    ->label('Logo Brand')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->visibility('public')
                    ->maxSize(1024)
                    ->directory('brands'),
            ]);
    }
}
