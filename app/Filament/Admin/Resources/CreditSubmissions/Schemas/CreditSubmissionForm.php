<?php

namespace App\Filament\Admin\Resources\CreditSubmissions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class CreditSubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Personal Details')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                    DatePicker::make('date_of_birth')
                        ->label('Date of Birth')
                        ->maxDate(now()),

                    TextInput::make('pan_number')
                        ->label('PAN Number')
                        ->required()
                        ->maxLength(10)
                        ->rule('regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/')
                        ->validationMessages([
                            'regex' => 'PAN must be in format: ABCDE1234F',
                        ]),

                    TextInput::make('mobile')
                        ->label('Phone Number')
                        ->tel()
                        ->required()
                        ->maxLength(10)
                        ->rule('regex:/^[6-9][0-9]{9}$/'),

                    TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255),

                    Textarea::make('address')
                        ->label('Address Details')
                        ->required()
                        ->columnSpanFull(),
                ]),

            Section::make('Proposer (Manual Entry)')
                ->description('Select how this submission was referred — Phone or Email of referrer, or mark NR.')
                ->columns(2)
                ->schema([
                    Select::make('proposer_type')
                        ->label('Proposer Type')
                        ->options([
                            'phone' => 'Phone Number',
                            'email' => 'Mail ID',
                            'nr'    => 'NR (Not Referred)',
                        ])
                        ->live()
                        ->afterStateUpdated(fn (Set $set) => $set('proposer_value', null)),

                    TextInput::make('proposer_value')
                        ->label('Proposer Value')
                        ->placeholder(fn (Get $get) => match($get('proposer_type')) {
                            'phone' => 'Enter Phone Number',
                            'email' => 'Enter Mail ID',
                            default => '—',
                        })
                        ->visible(fn (Get $get) => in_array($get('proposer_type'), ['phone', 'email']))
                        ->required(fn (Get $get) => in_array($get('proposer_type'), ['phone', 'email'])),
                ]),

            Section::make('CIBIL Report Upload')
                ->description('Upload the TU CIBIL Report PDF — OR fill the form above.')
                ->columns(2)
                ->schema([
                    FileUpload::make('report_path')
                        ->label('CIBIL Report (PDF)')
                        ->disk('public')
                        ->directory('cibil-reports')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(5120)
                        ->downloadable()
                        ->columnSpanFull(),

                    Select::make('report_proposer_type')
                        ->label('Report Proposer Type')
                        ->options([
                            'phone' => 'Phone Number',
                            'email' => 'Mail ID',
                            'nr'    => 'NR (Not Referred)',
                        ])
                        ->live()
                        ->afterStateUpdated(fn (Set $set) => $set('report_proposer_value', null)),

                    TextInput::make('report_proposer_value')
                        ->label('Report Proposer Value')
                        ->placeholder(fn (Get $get) => match($get('report_proposer_type')) {
                            'phone' => 'Enter Phone Number',
                            'email' => 'Enter Mail ID',
                            default => '—',
                        })
                        ->visible(fn (Get $get) => in_array($get('report_proposer_type'), ['phone', 'email']))
                        ->required(fn (Get $get) => in_array($get('report_proposer_type'), ['phone', 'email'])),
                ]),

            Section::make('Admin')
                ->columns(2)
                ->schema([
                    Select::make('status')
                        ->options([
                            'pending'   => 'Pending',
                            'in_review' => 'In Review',
                            'completed' => 'Completed',
                            'rejected'  => 'Rejected',
                        ])
                        ->default('pending')
                        ->required(),

                    Toggle::make('consent')
                        ->label('Consent Given')
                        ->required(),

                    Textarea::make('admin_notes')
                        ->label('Admin Notes')
                        ->columnSpanFull(),
                ]),

        ]);
    }
}