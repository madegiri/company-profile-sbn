<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Brand;
use App\Models\Product;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProductForm
{
    private const RICH_EDITOR_TOOLBAR = [
        'blockquote',
        'bold',
        'bulletList',
        'codeBlock',
        'h2',
        'h3',
        'italic',
        'link',
        'orderedList',
        'redo',
        'strike',
        'underline',
        'undo',
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                Wizard::make()
                    ->columnSpanFull()
                    ->steps([
                        Step::make('Informasi Produk')
                            ->schema([
                                Select::make('brand_id')
                                    ->label('Nama Brand')
                                    ->options(fn () => Brand::query()->orderBy('brand_name')->pluck('brand_name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateHydrated(function (Select $component, ?Model $record): void {

                                        $brandId = $record?->productCategory?->brand_id;

                                        if ($brandId) {
                                            $component->state($brandId);
                                        }
                                    })
                                    ->afterStateUpdated(fn (Set $set) => $set('product_category_id', null))
                                    ->dehydrated(false),

                                Select::make('product_category_id')
                                    ->label('Nama Kategori Produk')
                                    ->relationship(
                                        name: 'productCategory',
                                        titleAttribute: 'category_name',
                                        modifyQueryUsing: fn ($query, Get $get) => $query
                                            ->when(
                                                $get('brand_id'),
                                                fn ($query, $brandId) => $query->where('brand_id', $brandId),
                                                fn ($query) => $query->whereRaw('1 = 0'),
                                            ),
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->required()
                                    ->disabled(fn (Get $get) => ! $get('brand_id')),

                                TextInput::make('product_name')
                                    ->label('Nama Produk')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->validationMessages([
                                        'unique' => 'Nama produk sudah dipakai. Jika produk ini pernah dihapus, buka filter "Trashed" lalu Restore atau Force Delete datanya.',
                                    ])

                                    ->rule(fn (?Model $record) => function (string $attribute, mixed $value, Closure $fail) use ($record) {
                                        $exists = Product::withTrashed()
                                            ->where('slug', Str::slug($value))
                                            ->when($record, fn ($q) => $q->whereKeyNot($record->getKey()))
                                            ->exists();

                                        if ($exists) {
                                            $fail('Nama ini menghasilkan slug yang sama dengan produk lain (termasuk yang sudah dihapus). Gunakan nama yang berbeda.');
                                        }
                                    }),

                                FileUpload::make('product_thumbnail')
                                    ->label('Thumbnail Produk')
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->directory('product-thumbnails')
                                    ->maxSize(1024),

                                RichEditor::make('product_desc')
                                    ->label('Deskripsi Produk')
                                    ->columnSpanFull()
                                    ->toolbarButtons(self::RICH_EDITOR_TOOLBAR),

                                TextInput::make('rim_size')->label('Rim Size'),
                                TextInput::make('aspect_ratio')->label('Aspect Ratio'),
                                TextInput::make('section_width')->label('Section Width'),
                                TextInput::make('speed_rating')->label('Speed Rating'),
                            ])->columns(2),

                        Step::make('Fitur & Manfaat Produk')
                            ->schema([
                                RichEditor::make('product_features')
                                    ->label('Fitur Produk')
                                    ->helperText('Gunakan bullet list untuk menampilkan fitur produk dengan rapi.')
                                    ->toolbarButtons(self::RICH_EDITOR_TOOLBAR),
                                RichEditor::make('product_benefits')
                                    ->label('Manfaat Produk')
                                    ->helperText('Gunakan bullet list untuk menampilkan manfaat produk dengan rapi.')
                                    ->toolbarButtons(self::RICH_EDITOR_TOOLBAR),
                            ]),

                        Step::make('Spesifikasi Produk')
                            ->schema([
                                Repeater::make('product_specifications')
                                    ->label('Spesifikasi Produk')
                                    ->schema([
                                        TextInput::make('tire_size')->label('Tire Size'),
                                        TextInput::make('pr')->label('PR'),
                                        TextInput::make('load_index')->label('Load Index'),
                                        TextInput::make('speed_rating')->label('Speed Rating'),
                                        TextInput::make('approved_rim')->label('Approved Rim'),
                                        TextInput::make('outer_diameter')->label('Outer Diameter')->suffix('mm'),
                                        TextInput::make('tread_depth')->label('Tread Depth')->suffix('mm'),
                                        TextInput::make('max_load')->label('Max Load')->suffix('kg'),
                                        TextInput::make('max_pressure_kpa')->label('Max Pressure kPA'),
                                        TextInput::make('max_pressure_psi')->label('Max Pressure PSI'),
                                    ])
                                    ->defaultItems(1)
                                    ->addActionLabel('Tambah Spesifikasi Produk')
                                    ->reorderable()
                                    ->columns(2)
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
