<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class StudentForm
{
   public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // 1. Pilihan Kelas (Difilter sesuai sekolah user)
                // 1. Pilihan Kelas (Difilter sesuai sekolah user)
                Select::make('classroom_id')
                    ->label('Kelas')
                    ->relationship('classroom', 'name', modifyQueryUsing: fn ($query) => 
                        auth()->user()->hasRole('super_admin') 
                            ? $query 
                            : $query->where('school_id', auth()->user()->school_id)
                    )
                    ->searchable()
                    ->preload()
                    ->nullable(),

                // 2. Input NISN
                TextInput::make('nisn')
                    ->label('NISN')
                    ->numeric(),

                // 3. Nama Siswa
                TextInput::make('name')
                    ->label('Nama Siswa')
                    ->required(),

                // 4. Jenis Kelamin (Ubah dari TextInput menjadi Select Dropdown)
                Select::make('gender')
                    ->label('Jenis Kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ])
                    ->required(),

                // 5. Tanggal Lahir
                DatePicker::make('birth_date')
                    ->label('Tanggal Lahir'),

                // 6. Alamat
                Textarea::make('address')
                    ->label('Alamat')
                    ->columnSpanFull(),
            ]);
    }
}
