<?php

namespace App\Filament\Admin\Resources\Consumers\Pages;

use App\Filament\Admin\Resources\Consumers\ConsumerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListConsumers extends ListRecords
{
    protected static string $resource = ConsumerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add Consumer')
                ->icon('heroicon-o-user-plus'),
        ];
    }
}
