<?php

namespace App\Filament\Resources\Attendances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
        ->modifyQueryUsing(fn (Builder $query) => $query->forTeacher())
            ->columns([
                TextColumn::make('student.school.name')
                    ->label('Sekolah')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('student.classroom.name')
                    ->label('Kelas')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('student.name')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Hadir' => 'success',
                        'Izin'  => 'warning',
                        'Sakit' => 'info',
                        'Alpa'  => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('time_in')
                    ->label('Jam Masuk')
                    ->time('H:i')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('school')
                    ->label('Filter Sekolah')
                    ->relationship('student.school', 'name'),

                SelectFilter::make('classroom')
                    ->label('Filter Kelas')
                    ->relationship('student.classroom', 'name'),

                SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'Hadir' => 'Hadir',
                        'Izin'  => 'Izin',
                        'Sakit' => 'Sakit',
                        'Alpa'  => 'Alpa',
                    ]),

                Filter::make('date_range')
                    ->form([
                        DatePicker::make('from')->label('Dari Tanggal'),
                        DatePicker::make('until')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date', '<=', $date),
                            );
                    }),
            ])
            ->headerActions([
                Action::make('export_csv')
                    ->label('Download Laporan (CSV)')
                    ->icon('heroicon-o-document-arrow-down')
                    ->action(function () {
                        $attendances = \App\Models\Attendance::with(['student.school', 'student.classroom'])->get();
                        
                        $csvData = "Tanggal,Sekolah,Kelas,Nama Siswa,Status,Jam Masuk\n";
                        foreach ($attendances as $row) {
                            $school = $row->student->school->name ?? '-';
                            $class = $row->student->classroom->name ?? '-';
                            $student = $row->student->name ?? '-';
                            $csvData .= "{$row->date},\"{$school}\",\"{$class}\",\"{$student}\",{$row->status},{$row->time_in}\n";
                        }

                        return response()->streamDownload(function () use ($csvData) {
                            echo $csvData;
                        }, 'laporan-presensi-' . date('Y-m-d') . '.csv', [
                            'Content-Type' => 'text/csv',
                        ]);
                    }),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('export_selected')
                        ->label('Export Data Terpilih (CSV)')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(function (Collection $records) {
                            $csvData = "Tanggal,Sekolah,Kelas,Nama Siswa,Status,Jam Masuk\n";
                            foreach ($records as $row) {
                                $school = $row->student->school->name ?? '-';
                                $class = $row->student->classroom->name ?? '-';
                                $student = $row->student->name ?? '-';
                                $csvData .= "{$row->date},\"{$school}\",\"{$class}\",\"{$student}\",{$row->status},{$row->time_in}\n";
                            }

                            return response()->streamDownload(function () use ($csvData) {
                                echo $csvData;
                            }, 'rekap-presensi-terpilih-' . date('Y-m-d') . '.csv', [
                                'Content-Type' => 'text/csv',
                            ]);
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}