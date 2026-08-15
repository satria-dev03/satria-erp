<?php

namespace App\Filament\Resources\Students\Pages;

use App\Filament\Resources\Students\StudentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudent extends CreateRecord
{
    protected static string $resource = StudentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Jika bukan super_admin, otomatis set school_id sesuai user yang sedang login
        if (! auth()->user()->hasRole('super_admin')) {
            $data['school_id'] = auth()->user()->school_id;
        }

        return $data;
    }
}