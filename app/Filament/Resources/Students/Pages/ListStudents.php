<?php

namespace App\Filament\Resources\Students\Pages;

use App\Exports\StudentsTemplateExport;
use App\Filament\Resources\Students\StudentResource;
use App\Imports\StudentsImport;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Maatwebsite\Excel\Facades\Excel;

class ListStudents extends ListRecords
{
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

            Action::make('downloadTemplate')
                ->label('Download Template')
                ->color('gray')
                ->icon('heroicon-o-document-arrow-down')
                ->action(function () {
                    return Excel::download(new StudentsTemplateExport, 'template_import_siswa.xlsx');
                }),

            Action::make('importStudents')
                ->label('Import Excel')
                ->color('success')
                ->icon('heroicon-o-document-arrow-up')
                ->form([
                    FileUpload::make('attachment')
                        ->label('Pilih File Excel (.xlsx / .xls)')
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                            'text/csv',
                        ])
                        ->storeFiles(false) // Mencegah file langsung dipindah sebelum disubmit
                        ->required(),
                ])
                ->action(function (array $data) {
                    // Ambil file temporary yang diunggah Livewire
                    $file = $data['attachment'];

                    // Jalankan import langsung dari path file temporary
                    Excel::import(new StudentsImport, $file->getRealPath());

                    Notification::make()
                        ->title('Data Siswa Berhasil Diimport!')
                        ->success()
                        ->send();
                }),
        ];
    }
}