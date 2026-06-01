<?php

namespace App\Filament\Admin\Resources\CreditSubmissions\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CreditSubmissionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('date_of_birth')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('pan_number'),
                TextEntry::make('mobile'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('address')
                    ->columnSpanFull(),
                TextEntry::make('proposer_type')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('proposer_value')
                    ->placeholder('-'),
                TextEntry::make('report_proposer_type')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('report_proposer_value')
                    ->placeholder('-'),
                TextEntry::make('report_path')
                    ->placeholder('-'),
                IconEntry::make('consent')
                    ->boolean(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('admin_notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
