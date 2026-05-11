<?php

namespace App\Filament\Admin\Resources\Leads\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class LeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('telecaller.employee_code')
                    ->label('Caller ID'), // 👈 changed from Employee ID

                TextColumn::make('telecaller.full_name')
                    ->label('Caller Name'),

                TextColumn::make('partner.full_name') // 👈 added
                    ->label('Partner')
                    ->default('—'),

                TextColumn::make('file')
                    ->label('Leads File')
                    ->url(fn ($record) => $record->file ? Storage::disk('public')->url($record->file) : null)
                    ->openUrlInNewTab(),

                TextColumn::make('lead_date')
                    ->label('Lead Date')
                    ->date(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}