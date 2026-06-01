<?php

namespace App\Filament\Admin\Resources\Users\Pages;

use App\Filament\Admin\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageUsers extends ManageRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->slideOver()
                ->icon('heroicon-o-user-plus')
                ->label('Add User')
                ->mutateDataUsing(function (array $data): array {
                    $data['password'] = bcrypt('password');
                    // unset($data['status']); // ✅ DB default kicks in → INACTIVE (0)

                    return $data;
                }),
        ];
    }
}