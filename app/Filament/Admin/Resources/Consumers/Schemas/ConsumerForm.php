<?php

namespace App\Filament\Admin\Resources\Consumers\Schemas;

use App\Enums\ConsumerStatus;
use App\Enums\Gender;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;

class ConsumerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('first_name')
                    ->default(null),
                TextInput::make('last_name')
                    ->default(null),
                TextInput::make('email_id')
                    ->email()
                    ->default(null),
                TextInput::make('mobile_number')
                    ->required(),
                DatePicker::make('date_of_birth'),
                Select::make('gender')
                    ->options(Gender::class)
                    ->default(null),
                TextInput::make('occupation')
                    ->default(null),
                TextInput::make('city')
                    ->default(null),
                TextInput::make('state')
                    ->default(null),
                TextInput::make('pin_code')
                    ->numeric()
                    ->default(null),
                Textarea::make('address')
                    ->default(null)
                    ->columnSpanFull(),


                TextInput::make('nominee_name')
                    ->default(null),
                DatePicker::make('nominee_dob'),
                Select::make('nominee_relation')
                    ->options([
                        'Father' => 'Father',
                        'Mother' => 'Mother',
                        'Brother' => 'Brother',
                        'Sister' => 'Sister',
                        'Spouse' => 'Spouse',
                        'Son' => 'Son',
                        'Daughter' => 'Daughter',
                        'Other' => 'Other',
                    ])
                    ->default(null),
                
                TextInput::make('aadhaar_number')
                    ->default(null),
                FileUpload::make('aadhaar_document')
                    ->label('Aadhar Document')
                    ->disk('public')
                    ->directory('documents/adhar')
                    ->downloadable()
                    ->openable()
                    // ->maxSize(2048) // Max size in KB
                    ->nullable(),
                TextInput::make('pan_number')
                    ->default(null),
                 FileUpload::make('pan_document')
                    ->label('Pan Document')
                    ->disk('public')
                    ->directory('documents/pan')
                    ->downloadable()
                    ->openable()
                    // ->maxSize(2048) // Max size in KB
                    ->nullable(),
                TextInput::make('other_document_name')
                    ->default(null),
                 FileUpload::make('other_document_file')
                    ->label('Other Document')
                    ->disk('public')
                    ->directory('documents/other')
                    ->downloadable()
                    ->openable()
                    // ->maxSize(2048) // Max size in KB
                    ->nullable(),
                Toggle::make('is_verified')
                    ->onColor('success')
                    ->offColor('danger')
                    ->default(false),
                Select::make('status')
                    ->label('Consumer Status')
                    ->options(ConsumerStatus::class)
                    ->default(1)
                    ->required(),
            ]);
    }
}
