<?php

namespace App\Filament\Admin\Resources\Uploads\Tables;

use App\Enums\UserRole;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class UploadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Uploaded By')
                    ->searchable()
                    ->sortable()
                    ->visible(fn() => in_array(auth()->user()->user_role, [
                        UserRole::ADMIN,
                        UserRole::HR,
                    ])), // 👈 only visible to admin and hr

                TextColumn::make('title')
                    ->searchable(),

                TextColumn::make('file')
                    ->label('File Name')
                    ->formatStateUsing(fn($state) => basename($state))
                    ->searchable(),

                TextColumn::make('description')
                    ->searchable()
                    ->limit(50),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('open')
                    ->label('Open')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->url(fn(mixed $record) => Storage::disk('public')->url($record->file))
                    ->openUrlInNewTab(),

                Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(fn(mixed $record) => route('upload.download', $record->id))
                    ->openUrlInNewTab(),

                EditAction::make(),
            ])
           ->toolbarActions([
    BulkActionGroup::make([
        DeleteBulkAction::make(), 
    ]),
]);
    }
}