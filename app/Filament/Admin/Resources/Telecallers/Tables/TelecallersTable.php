<?php

namespace App\Filament\Admin\Resources\Telecallers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TelecallersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee_code')
                    ->label('Caller ID')
                    ->searchable()
                    ->sortable(),
                      TextColumn::make('partner.full_name')  
                    ->label('Partner')
                    ->default('—')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('customer_name')
                    ->label('Customer Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('mobile_number')
                    ->label('Mobile Number')
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email ID')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('address')
                    ->label('Address')
                    ->limit(40)
                    ->toggleable(),

                TextColumn::make('current_civil_score')
                    ->label('Civil Score')
                    ->sortable(),

                TextColumn::make('gender')
                    ->label('Gender')
                    ->formatStateUsing(fn ($state) => ucfirst($state ?? '-')),

                TextColumn::make('occupation')
                    ->label('Occupation')
                    ->toggleable(),

                TextColumn::make('annual_income')
                    ->label('Annual Income')
                    ->money('INR')
                    ->sortable()
                    ->toggleable(),

              

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'agree'     => 'success',
                        'disagree'  => 'danger',
                        'follow_up' => 'warning',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'agree'     => 'Agree',
                        'disagree'  => 'Disagree',
                        'follow_up' => 'Follow Up',
                        default     => ucfirst($state),
                    })
                    ->sortable()
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            ])
            ->defaultSort('created_at', 'desc');
    }
}