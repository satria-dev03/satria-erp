<?php

namespace App\Filament\Resources\Attendances;

use App\Filament\Resources\Attendances\Pages;
use App\Models\Attendance;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Components\Utilities\Get;
use App\Models\Student;
class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static \UnitEnum|string|null $navigationGroup = 'Academic';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('classroom_id')
                    ->relationship('classroom', 'name')
                    ->label('Kelas')
                    ->required()
                    ->live(), // Bisa juga pakai ->reactive() yang sudah ada

                Forms\Components\Select::make('student_id')
                    ->label('Siswa')
                    ->options(function ($get) {
                        $classroomId = $get('classroom_id');

                        if (! $classroomId) {
                            return [];
                        }

                        return Student::where('classroom_id', $classroomId)
                            ->pluck('name', 'id');
                    })
                    ->searchable()
                    ->required(),

                Forms\Components\DatePicker::make('date')
                    ->label('Tanggal Presensi')
                    ->default(now())
                    ->required(),

                Forms\Components\Select::make('status')
                    ->label('Status Kehadiran')
                    ->options([
                        'present'    => 'Hadir',
                        'permission' => 'Izin',
                        'sick'       => 'Sakit',
                        'alpha'      => 'Alpa',
                    ])
                    ->default('present')
                    ->required()
                    ->live(), // <--- PASTIKAN ADA TANDA KOMA (,) DI SINI

                Forms\Components\Textarea::make('notes')
                    ->label('Alasan / Keterangan')
                    ->placeholder('Contoh: Demam / Ada Keperluan Keluarga')
                    ->visible(fn (Get $get) => in_array($get('status'), ['sick', 'permission']))
                    ->columnSpanFull(),

                    Forms\Components\FileUpload::make('attachment')
                    ->label('Lampiran Surat (Sakit / Izin)')
                    ->directory('attendance-attachments')
                    ->image()
                    ->openable()
                    ->downloadable()
                    ->visible(fn (Get $get) => in_array($get('status'), ['sick', 'permission']))
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('Kelas')
                    ->sortable(),

                Tables\Columns\TextColumn::make('student.name')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'present'    => 'success',
                        'permission' => 'info',
                        'sick'       => 'warning',
                        'alpha'      => 'danger',
                        default      => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'present'    => 'Hadir',
                        'permission' => 'Izin',
                        'sick'       => 'Sakit',
                        'alpha'      => 'Alpa',
                        default      => $state,
                    }),

                Tables\Columns\TextColumn::make('notes')
                    ->label('Keterangan')
                    ->limit(30),
                    Tables\Columns\ImageColumn::make('attachment')
                ->label('Surat')
                ->square()
                ->placeholder('Tidak Ada'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('classroom_id')
                    ->label('Filter Kelas')
                    ->relationship('classroom', 'name'),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'present'    => 'Hadir',
                        'permission' => 'Izin',
                        'sick'       => 'Sakit',
                        'alpha'      => 'Alpa',
                    ]),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit'   => Pages\EditAttendance::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user && $user->classroom_id) {
            return $query->whereHas('student', function (Builder $q) use ($user) {
                $q->where('classroom_id', $user->classroom_id);
            });
        }

        return $query;
    }
}