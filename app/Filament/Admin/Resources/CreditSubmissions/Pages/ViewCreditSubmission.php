<?php

namespace App\Filament\Admin\Resources\CreditSubmissions\Pages;

use App\Filament\Admin\Resources\CreditSubmissions\CreditSubmissionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCreditSubmission extends ViewRecord
{
    protected static string $resource = CreditSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
