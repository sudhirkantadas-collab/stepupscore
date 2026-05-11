<?php

namespace App\Filament\Admin\Resources\Telecallers\Pages;

use App\Filament\Admin\Resources\Telecallers\TelecallerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListTelecallers extends ListRecords
{
    protected static string $resource = TelecallerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->label('Add New Customer'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All')
                ->icon('heroicon-o-list-bullet'),

            'agree' => Tab::make('Agree')
                ->icon('heroicon-o-check-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'agree')),

            'disagree' => Tab::make('Disagree')
                ->icon('heroicon-o-x-circle')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'disagree')),

            'follow_up' => Tab::make('Follow Up')
                ->icon('heroicon-o-clock')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'follow_up')),
        ];
    }
}