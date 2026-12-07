<?php

namespace App\Filament\Resources\CompanyBranches\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CompanyBranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                TextInput::make('branch_name')
                    ->label('Nama Cabang')
                    ->required()
                    ->maxLength(255),
                Textarea::make('branch_address')
                    ->label('Alamat Cabang')
                    ->required()
                    ->rows(3),

                TextInput::make('branch_pic_name')
                    ->label('Nama PIC')
                    ->maxLength(255),

                TextInput::make('branch_pic_position')
                    ->label('Jabatan PIC')
                    ->maxLength(255),

                TextInput::make('branch_phone')
                    ->label('Telepon PIC')
                    ->tel()
                    ->helperText('Format internasional tanpa + dan spasi, contoh: 6281234567890')
                    ->maxLength(255),

                TextInput::make('branch_email')
                    ->label('Email Perusahaan/PIC')
                    ->email()
                    ->maxLength(255),

                TextInput::make('branch_map_link')
                    ->label('Link Google Maps')
                    ->url()
                    ->maxLength(255),

                FileUpload::make('branch_photo')
                    ->label('Foto Cabang')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->maxSize(1024)
                    ->visibility('public')
                    ->directory('branches'),
            ]);
    }
}
