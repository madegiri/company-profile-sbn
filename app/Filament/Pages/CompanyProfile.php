<?php

namespace App\Filament\Pages;

use App\Models\AboutCompany;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use UnitEnum;

class CompanyProfile extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static string|UnitEnum|null $navigationGroup = 'Perusahaan';
    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Profil Perusahaan';

    protected static ?string $title = 'Profil Perusahaan';

    protected string $view = 'filament.pages.company-profile';

    private const RICH_EDITOR_TOOLBAR = [
        'blockquote',
        'bold',
        'bulletList',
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

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->getRecord()?->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    Section::make('Informasi Umum Perusahaan')
                        ->schema([
                            TextInput::make('company_name')
                                ->label('Nama Perusahaan')
                                ->required()
                                ->maxLength(255),
                            FileUpload::make('company_logo')
                                ->label('Logo Perusahaan')
                                ->image()
                                ->imageEditor()
                                ->maxSize(1024)
                                ->disk('public')
                                ->visibility('public')
                                ->directory('company'),
                            FileUpload::make('company_gallery')
                                ->label('Galeri Perusahaan')
                                ->image()
                                ->multiple()
                                ->reorderable()
                                ->imageEditor()
                                ->maxSize(1024)
                                ->disk('public')
                                ->visibility('public')
                                ->directory('company-gallery')
                                ->columnSpanFull(),
                        ])
                        ->columns(2),

                    Section::make('Pencapaian Perusahaan')
                        ->schema([
                            Repeater::make('company_achievements')
                                ->label('Daftar Pencapaian')
                                ->schema([
                                    TextInput::make('organizer_achievement')
                                        ->label('Penyelenggara Pencapaian')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('event_achievement')
                                        ->label('Nama Event')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('title_achievement')
                                        ->label('Nama Pencapaian')
                                        ->required()
                                        ->maxLength(255),
                                    Textarea::make('description_achievement')
                                        ->label('Deskripsi Pencapaian')
                                        ->required()
                                        ->rows(3),
                                    FileUpload::make('photo_achievement')
                                        ->label('Foto Pencapaian')
                                        ->image()
                                        ->imageEditor()
                                        ->disk('public')
                                        ->maxSize(1024)
                                        ->visibility('public')
                                        ->directory('company-achievements'),
                                ])
                                ->defaultItems(0)
                                ->addActionLabel('Tambah Pencapaian Perusahaan')
                                ->reorderable()
                                ->columns(2),
                        ]),

                    Section::make('Profil Perusahaan')
                        ->schema([
                            RichEditor::make('company_history')
                                ->label('Sejarah Perusahaan')
                                ->toolbarButtons(self::RICH_EDITOR_TOOLBAR),
                            RichEditor::make('company_vision')
                                ->label('Visi Perusahaan')
                                ->toolbarButtons(self::RICH_EDITOR_TOOLBAR),
                            RichEditor::make('company_mission')
                                ->label('Misi Perusahaan')
                                ->toolbarButtons(self::RICH_EDITOR_TOOLBAR),
                            RichEditor::make('company_value')
                                ->label('Nilai Perusahaan')
                                ->toolbarButtons(self::RICH_EDITOR_TOOLBAR),
                        ]),

                    Section::make('Karyawan')
                        ->schema([
                            Repeater::make('company_employees')
                                ->label('Daftar Karyawan')
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Nama')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('position')
                                        ->label('Jabatan')
                                        ->required()
                                        ->maxLength(255),
                                    FileUpload::make('photo')
                                        ->label('Foto')
                                        ->image()
                                        ->maxSize(1024)
                                        ->imageEditor()
                                        ->disk('public')
                                        ->visibility('public')
                                        ->directory('company-employees'),
                                ])
                                ->defaultItems(0)
                                ->addActionLabel('Tambah Karyawan')
                                ->reorderable()
                                ->columns(2),
                        ]),

                    Section::make('Kontak Perusahaan')
                        ->schema([
                            TextInput::make('company_contact.address')
                                ->label('Alamat Perusahaan')
                                ->maxLength(255)
                                ->columnSpanFull(),
                            TextInput::make('company_contact.phone')
                                ->label('Telepon')
                                ->tel()
                                ->maxLength(255),
                            TextInput::make('company_contact.email')
                                ->label('Email')
                                ->email()
                                ->maxLength(255),
                            TextInput::make('company_contact.whatsapp')
                                ->label('WhatsApp')
                                ->helperText('Format internasional tanpa + dan spasi, contoh: 6281234567890')
                                ->regex('/^[1-9][0-9]{7,14}$/')
                                ->validationMessages([
                                    'regex' => 'Gunakan format internasional tanpa + dan spasi, contoh: 6281234567890.',
                                ]),
                            TextInput::make('company_contact.maps_embed_url')
                                ->label('URL Embed Google Maps')
                                ->helperText('Isi dengan nilai src dari iframe Google Maps.')
                                ->url(),
                            Repeater::make('company_contact.socials')
                                ->label('Media Sosial')
                                ->schema([
                                    Select::make('platform')
                                        ->label('Platform')
                                        ->options([
                                            'instagram' => 'Instagram',
                                            'facebook' => 'Facebook',
                                            'linkedin' => 'LinkedIn',
                                            'youtube' => 'YouTube',
                                            'tiktok' => 'TikTok',
                                            'x' => 'X',
                                        ])
                                        ->required(),
                                    TextInput::make('url')
                                        ->label('URL')
                                        ->url()
                                        ->required(),
                                ])
                                ->defaultItems(0)
                                ->addActionLabel('Tambah Media Sosial')
                                ->columns(2)
                                ->columnSpanFull(),
                        ])
                        ->columns(2),
                ])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Simpan')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ]),
                    ]),
            ])
            ->record($this->getRecord())
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Pastikan kolom JSON tersimpan sebagai list, bukan array ber-key UUID.
        $data['company_gallery'] = array_values($data['company_gallery'] ?? []);
        $data['company_employees'] = array_values($data['company_employees'] ?? []);
        $data['company_contact']['socials'] = array_values($data['company_contact']['socials'] ?? []);
        $data['company_achievements'] = array_values($data['company_achievements'] ?? []);

        $record = $this->getRecord() ?? new AboutCompany();
        $record->fill($data);
        $record->save();

        Notification::make()
            ->success()
            ->title('Profil perusahaan berhasil disimpan')
            ->send();
    }

    public function getRecord(): ?AboutCompany
    {
        return AboutCompany::query()->first();
    }
}
