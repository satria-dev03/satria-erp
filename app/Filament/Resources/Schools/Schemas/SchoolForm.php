<?php

namespace App\Filament\Resources\Schools\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SchoolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Sekolah')
                    ->required()
                    ->maxLength(255),

                TextInput::make('code')
                    ->label('Kode Sekolah / NPSN')
                    ->nullable(),

                Textarea::make('address')
                    ->label('Alamat Sekolah')
                    ->columnSpanFull(),
            ]);
    }
}
