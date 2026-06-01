<?php

namespace App\Filament\Admin\Resources\CreditSubmissions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CreditSubmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
             ->columns([
                // TextColumn::make('id')->sortable(),
                TextColumn::make('name')->searchable()->sortable(),
                 TextColumn::make('mobile')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('pan_number')->label('PAN')->searchable(),
                TextColumn::make('proposer_value')->label('Proposer Contact')->searchable(),
                TextColumn::make('report_proposer_value')->label('Report Proposer Contact')->searchable(),
                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'info'    => 'in_review',
                        'success' => 'completed',
                        'danger'  => 'rejected',
                    ]),
                IconColumn::make('consent')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Submitted At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending'   => 'Pending',
                        'in_review' => 'In Review',
                        'completed' => 'Completed',
                        'rejected'  => 'Rejected',
                    ]),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
