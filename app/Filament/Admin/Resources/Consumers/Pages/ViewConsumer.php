<?php

namespace App\Filament\Admin\Resources\Consumers\Pages;

use App\Filament\Admin\Resources\Consumers\ConsumerResource;
use Dom\Text;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class ViewConsumer extends ViewRecord
{
    protected static string $resource = ConsumerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')
                    ->schema([
                        TextEntry::make('unique_id')
                            ->label('Consumer ID')
                            ->weight(FontWeight::Bold)
                            ->copyable(),
                        TextEntry::make('full_name')
                            ->label('Full Name')
                            ->weight(FontWeight::Bold),
                        TextEntry::make('first_name')
                            ->label('First Name'),
                        TextEntry::make('last_name')
                            ->label('Last Name'),
                        TextEntry::make('email_id')
                            ->label('Email')
                            ->copyable()
                            ->icon('heroicon-m-envelope'),
                        TextEntry::make('mobile_number')
                            ->label('Mobile Number')
                            ->copyable()
                            ->icon('heroicon-m-phone'),
                        TextEntry::make('date_of_birth')
                            ->label('Date of Birth')
                            ->date(),
                        TextEntry::make('gender')
                            ->badge(),
                        TextEntry::make('occupation')
                            ->label('Occupation'),
                    ])
                    ->columns(2),

                Section::make('Address Information')
                    ->schema([
                        TextEntry::make('address')
                            ->label('Address')
                            ->columnSpanFull(),
                        TextEntry::make('city')
                            ->label('City'),
                        TextEntry::make('state')
                            ->label('State'),
                        TextEntry::make('pin_code')
                            ->label('PIN Code'),
                    ])
                    ->columns(2),

                Section::make('Nominee Information')
                    ->schema([
                        TextEntry::make('nominee_name')
                            ->label('Nominee Name'),
                        TextEntry::make('nominee_dob')
                            ->label('Nominee Date of Birth')
                            ->date(),
                        TextEntry::make('nominee_relation')
                            ->label('Relation with Nominee'),
                    ])
                    ->columns(3)
                    ->collapsible(),

                Section::make('Documents')
                    ->schema([
                        TextEntry::make('aadhaar_number')
                            ->label('Aadhaar Number')
                            ->copyable(),
                        TextEntry::make('aadhaar_document')
                            ->label('Aadhaar Document')
                            ->formatStateUsing(fn ($state) => $state ? 'View Document' : 'No Document')
                            ->url(fn ($record) => $record->aadhaar_document ? asset('storage/' . $record->aadhaar_document) : null)
                            ->openUrlInNewTab()
                            ->color('primary'),
                        TextEntry::make('pan_number')
                            ->label('PAN Number')
                            ->copyable(),
                        TextEntry::make('pan_document')
                            ->label('PAN Document')
                            ->formatStateUsing(fn ($state) => $state ? 'View Document' : 'No Document')
                            ->url(fn ($record) => $record->pan_document ? asset('storage/' . $record->pan_document) : null)
                            ->openUrlInNewTab()
                            ->color('primary'),
                        TextEntry::make('other_document_name')
                            ->label('Other Document Name'),
                        TextEntry::make('other_document_file')
                            ->label('Other Document')
                            ->formatStateUsing(fn ($state) => $state ? 'View Document' : 'No Document')
                            ->url(fn ($record) => $record->other_document_file ? asset('storage/' . $record->other_document_file) : null)
                            ->openUrlInNewTab()
                            ->color('primary'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Section::make('Marketing & Referral')
                    ->schema([
                        TextEntry::make('utm_source')
                            ->label('UTM Source'),
                        TextEntry::make('utm_medium')
                            ->label('UTM Medium'),
                        TextEntry::make('utm_campaign')
                            ->label('UTM Campaign'),
                        TextEntry::make('referred_by')
                            ->label('Referred By')
                            ->numeric(),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Section::make('Status & Verification')
                    ->schema([
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('cibil_parse_status')
                            ->badge(),
                    ])
                    ->columns(2),

                Section::make('System Information')
                    ->schema([
                        TextEntry::make('creator.full_name')
                            ->label('Created By'),
                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime(),
                        TextEntry::make('editor.full_name')
                            ->label('Updated By'),
                        TextEntry::make('updated_at')
                            ->label('Updated At')
                            ->dateTime(),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}
