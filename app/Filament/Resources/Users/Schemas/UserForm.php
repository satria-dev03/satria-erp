<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Classroom;
use App\Models\School;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),

                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),

                DateTimePicker::make('email_verified_at'),

                TextInput::make('password')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create'),

                // Pilihan Role Akses (Filament Shield)
                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->label('Role Akses'),

                // Pilihan Sekolah
                Select::make('school_id')
                    ->options(School::pluck('name', 'id'))
                    ->label('Sekolah')
                    ->preload()
                    ->searchable()
                    ->nullable(),

                // Pilihan Kelas (Untuk Guru / Wali Kelas)
                Select::make('classroom_id')
                    ->options(Classroom::pluck('name', 'id'))
                    ->label('Guru Kelas')
                    ->placeholder('Pilih Kelas (Kosongkan jika Admin Utama)')
                    ->preload()
                    ->searchable()
                    ->nullable(),
            ]);
    }
}