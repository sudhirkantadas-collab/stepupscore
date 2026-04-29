<?php

namespace App\Filament\Admin\Resources\Telecallers\Pages;

use App\Filament\Admin\Resources\Telecallers\TelecallerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTelecaller extends EditRecord
{
    protected static string $resource = TelecallerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
