<?php

namespace App\Filament\Resources\CompanyClients\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CompanyClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                TextInput::make('client_name')
                    ->label('Nama Klien')
                    ->required()
                    ->maxLength(255),

                FileUpload::make('client_logo')
                    ->label('Logo Klien')
                    ->image()
                    ->imageEditor()
                    ->maxSize(1024)
                    ->disk('public')
                    ->visibility('public')
                    ->directory('clients'),
            ]);
    }
}
