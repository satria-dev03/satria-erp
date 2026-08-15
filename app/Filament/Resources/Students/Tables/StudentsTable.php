<?php

namespace App\Filament\Resources\Students\Tables;

use App\Models\Student;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('school.name')
                    ->label('Sekolah')
                    ->searchable(),
                TextColumn::make('classroom.name')
                    ->label('Kelas')
                    ->searchable(),
                TextColumn::make('nisn')
                    ->label('NISN')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Nama Siswa')
                    ->searchable(),
                TextColumn::make('gender')
                    ->label('JK'),
                TextColumn::make('birth_date')
                    ->label('Tgl Lahir')
                    ->date()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('school_id')
                    ->label('Filter Sekolah')
                    ->relationship('school', 'name'),

                SelectFilter::make('classroom_id')
                    ->label('Filter Kelas')
                    ->relationship('classroom', 'name'),
            ])
            ->recordActions([
                EditAction::make(),

                // TOMBOL DOWNLOAD QR CODE
               Action::make('downloadCard')
    ->label('Cetak Kartu')
    ->icon('heroicon-o-printer')
    ->color('primary')
    ->action(function ($record) {
        $pdf = Pdf::loadView('pdf.student-card', ['student' => $record])
            ->setPaper([0, 0, 242.64, 152.79], 'portrait');

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'Kartu_Siswa_' . $record->nisn . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }),
    
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}