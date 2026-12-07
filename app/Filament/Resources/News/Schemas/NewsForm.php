<?php

namespace App\Filament\Resources\News\Schemas;

use App\Models\News;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsForm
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
                TextInput::make('news_title')
                    ->label('Judul Berita')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull()
                    ->unique(ignoreRecord: true)
                    ->validationMessages([
                        'unique' => 'Judul berita sudah dipakai. Jika berita ini pernah dihapus, buka filter "Trashed" lalu Restore atau Force Delete datanya.',
                    ])
                    ->rule(fn (?Model $record) => function (string $attribute, mixed $value, Closure $fail) use ($record) {
                        $exists = News::withTrashed()
                            ->where('slug', Str::slug($value))
                            ->when($record, fn ($q) => $q->whereKeyNot($record->getKey()))
                            ->exists();

                        if ($exists) {
                            $fail('Judul ini menghasilkan slug yang sama dengan berita lain (termasuk yang sudah dihapus). Gunakan judul yang berbeda.');
                        }
                    }),

                RichEditor::make('news_desc')
                    ->label('Isi Berita')
                    ->required()
                    ->columnSpanFull()
                    ->toolbarButtons(self::RICH_EDITOR_TOOLBAR),

                FileUpload::make('news_thumbnail')
                    ->label('Thumbnail Berita')
                    ->image()
                    ->disk('public')
                    ->visibility('public')
                    ->directory('news-thumbnails')
                    ->maxSize(1024),

                FileUpload::make('news_gallery')
                    ->label('Galeri Berita')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->disk('public')
                    ->visibility('public')
                    ->directory('news-gallery'),
            ])->columns(2);
    }
}
