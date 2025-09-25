<?php

namespace App\Filament\Consumer\Pages\Auth;

use App\Enums\Gender;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('last_name')
                    ->label('Last Name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email_id')
                    ->label('Email Address')
                    ->email()
                    ->required(),
                TextInput::make('city')
                    ->label('City')
                    ->required()
                    ->maxLength(255),
                TextInput::make('state')
                    ->label('State')
                    ->required()
                    ->maxLength(255),
                TextInput::make('address')
                    ->label('Address')
                    ->required()
                    ->maxLength(500),
                TextInput::make('pin_code')
                    ->label('PIN Code')
                    ->required()
                    ->numeric()
                    ->minLength(6)
                    ->maxLength(6)
                    ->rule('regex:/^[0-9]{6}$/'),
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

                // ---------------- Document Uploads ----------------
                TextInput::make('aadhaar_number')
                    ->label('Aadhaar Number')
                    ->maxLength(20),
                FileUpload::make('aadhaar_document')
                    ->label('Aadhar Document')
                    ->disk('public')
                    ->directory('documents/aadhaar')
                    ->downloadable()
                    ->openable()
                    // ->maxSize(2048) // Max size in KB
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
                    // ->maxSize(2048) // Max size in KB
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
                    // ->maxSize(2048) // Max size in KB
                    ->nullable(),
                // ---------------------------------------------------
            ]);
    }
}
