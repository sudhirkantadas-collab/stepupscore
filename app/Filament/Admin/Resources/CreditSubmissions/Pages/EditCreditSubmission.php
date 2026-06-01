<?php

namespace App\Filament\Admin\Resources\CreditSubmissions\Pages;

use App\Filament\Admin\Resources\CreditSubmissions\CreditSubmissionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCreditSubmission extends EditRecord
{
    protected static string $resource = CreditSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
