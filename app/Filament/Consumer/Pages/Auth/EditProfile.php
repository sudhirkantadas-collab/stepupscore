<?php

namespace App\Filament\Consumer\Pages\Auth;

use App\Enums\Gender;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use App\Filament\Consumer\Pages\ConsumerDashboard;

class EditProfile extends BaseEditProfile
{
    protected function getRedirectUrl(): string
    {
        return ConsumerDashboard::getUrl();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Personal Information')
                    ->description('Provide your personal details as they appear on your official documents.')
                    ->icon('heroicon-o-user')
                    ->schema([
                        TextInput::make('first_name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('last_name')
                            ->label('Last Name')
                            ->required()
                            ->maxLength(255),
                        DatePicker::make('date_of_birth')
                            ->label('Date of Birth')
                            ->required()
                            ->displayFormat('d/m/Y'),
                        Select::make('gender')
                            ->label('Gender')
                            ->required()
                            ->options(Gender::class)
                            ->searchable(),
                        TextInput::make('occupation')
                            ->label('Occupation')
                            ->maxLength(50),
                    ])->columns(2), // Organizes fields into 2 columns

                Section::make('Contact Details')
                    ->description('Your current contact and address information.')
                    ->icon('heroicon-o-identification')
                    ->schema([
                        TextInput::make('email_id')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->rule('unique:consumers,email_id')
                            ->columnSpanFull(), // Makes this field take the full width
                        TextInput::make('address')
                            ->label('Address')
                            ->required()
                            ->maxLength(500)
                            ->columnSpanFull(),
                        TextInput::make('city')
                            ->label('City')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('state')
                            ->label('State')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('pin_code')
                            ->label('PIN Code')
                            ->required()
                            ->numeric()
                            ->length(6) // Use length() for exact length validation
                            ->rule('regex:/^[0-9]{6}$/'),
                    ])->columns(3),

                Section::make('Nominee Details')
                    ->description('Information about the person you are nominating.')
                    ->icon('heroicon-o-users')
                    ->schema([
                        TextInput::make('nominee_name')
                            ->label('Nominee Name')
                            ->maxLength(60),
                        DatePicker::make('nominee_dob')
                            ->label('Nominee DOB')
                            ->displayFormat('d/m/Y'),
                        Select::make('nominee_relation')
                            ->label('Nominee Relation')
                            ->options([
                                'father' => 'Father',
                                'mother' => 'Mother',
                                'spouse' => 'Spouse',
                                'sibling' => 'Sibling',
                                'child' => 'Child',
                                'other' => 'Other',
                            ])
                            ->searchable(),
                    ])->columns(3),

                Section::make('Document Uploads (KYC)')
                    ->description('Upload your identification documents for verification.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        TextInput::make('aadhaar_number')
                            ->label('Aadhaar Number')
                            ->maxLength(20),
                        FileUpload::make('aadhaar_document')
                            ->label('Aadhar Document')
                            ->disk('public')
                            ->directory('documents/aadhaar')
                            ->downloadable()
                            ->openable()
                            ->nullable(),
                        TextInput::make('pan_number')
                            ->label('PAN Number')
                            ->maxLength(20),
                        FileUpload::make('pan_document')
                            ->label('Pan Document')
                            ->disk('public')
                            ->directory('documents/pan')
                            ->downloadable()
                            ->openable()
                            ->nullable(),
                        TextInput::make('other_document_name')
                            ->label('Other Document Name')
                            ->maxLength(60),
                        FileUpload::make('other_document_file')
                            ->label('Other Document')
                            ->disk('public')
                            ->directory('documents/other')
                            ->downloadable()
                            ->openable()
                            ->nullable(),
                    ])->columns(2),
            ]);
    }
}
