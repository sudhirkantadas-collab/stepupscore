<?php

namespace App\Filament\Admin\Resources\CreditSubmissions\Pages;

use App\Filament\Admin\Resources\CreditSubmissions\CreditSubmissionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCreditSubmissions extends ListRecords
{
    protected static string $resource = CreditSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
