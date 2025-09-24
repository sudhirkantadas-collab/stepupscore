<?php

namespace App\Filament\Admin\Resources\Consumers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ConsumersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->searchable(),
                TextColumn::make('last_name')
                    ->searchable(),
                TextColumn::make('email_id')
                    ->searchable(),
                TextColumn::make('mobile_number')
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('city')
                    ->searchable(),
                TextColumn::make('state')
                    ->searchable(),
                TextColumn::make('pin_code')
                    ->searchable(),
                TextColumn::make('date_of_birth')
                    ->date()
                    ->sortable(),
                TextColumn::make('gender')
                    ->badge()
                    ->searchable(),
                TextColumn::make('occupation')
                    ->searchable(),
                TextColumn::make('nominee_name')
                    ->searchable(),
                TextColumn::make('nominee_dob')
                    ->date(),
                TextColumn::make('nominee_relation')
                    ->searchable(),
                TextColumn::make('utm_source')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('utm_medium')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('utm_campaign')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('referred_by')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->numeric()
                    ->sortable(),

                TextColumn::make('aadhaar_number')
                    ->searchable(),
                TextColumn::make('adhar_document')
                    ->label('Aadhaar File')
                    ->formatStateUsing(fn($state) => $state ? 'View File' : 'No File')
                    ->url(fn($record) => $record->adhar_document ? asset('storage/' . $record->adhar_document) : null, true)
                    ->openUrlInNewTab(),
                TextColumn::make('pan_number')
                    ->searchable(),
                TextColumn::make('pan_document')
                    ->label('Pan File')
                    ->formatStateUsing(fn($state) => $state ? 'View File' : 'No File')
                    ->url(fn($record) => $record->pan_document ? asset('storage/' . $record->pan_document) : null, true)
                    ->openUrlInNewTab(),
                TextColumn::make('other_document_name')
                    ->searchable(),
                TextColumn::make('other_document_file')
                    ->label('Other File')
                    ->formatStateUsing(fn($state) => $state ? 'View File' : 'No File')
                    ->url(fn($record) => $record->other_document ? asset('storage/' . $record->other_document) : null, true)
                    ->openUrlInNewTab(),
                TextColumn::make('is_verified')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->getStateUsing(fn($record) => $record->status?->value)
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_by')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->numeric()
                    ->sortable(),
                TextColumn::make('updated_by')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->numeric()
                    ->sortable(),
                TextColumn::make('deleted_by')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                //     ForceDeleteBulkAction::make(),
                //     RestoreBulkAction::make(),
                // ]),
            ]);
    }
}
