<?php

namespace App\Filament\Admin\Resources\Telecallers\Pages;

use App\Filament\Admin\Resources\Telecallers\TelecallerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTelecallers extends ListRecords
{
    protected static string $resource = TelecallerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
