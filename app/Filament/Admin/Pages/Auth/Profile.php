<?php

namespace App\Filament\Admin\Pages\Auth;

use Filament\Auth\Pages\EditProfile;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class Profile extends EditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Personal Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('first_name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('last_name')
                            ->required()
                            ->maxLength(255),

                        $this->getEmailFormComponent(),

                        TextInput::make('mobile_number')
                            ->tel()
                            ->maxLength(20),

                        DatePicker::make('date_of_birth')
                            ->label('Date of Birth')
                            ->native(false),

                        Select::make('gender')
                            ->options([
                                'male'   => 'Male',
                                'female' => 'Female',
                                'other'  => 'Other',
                            ]),
                    ]),

                Section::make('Employee Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('employee_code')
                            ->maxLength(100),

                        TextInput::make('department')
                            ->maxLength(255),

                        TextInput::make('designation')
                            ->maxLength(255),
                    ]),

                Section::make('Identity Documents')
                    ->columns(2)
                    ->schema([
                        TextInput::make('aadhaar_number')
                            ->label('Aadhaar Number')
                            ->maxLength(20),

                        TextInput::make('pan_number')
                            ->label('PAN Number')
                            ->maxLength(20),
                    ]),

                Section::make('Address')
                    ->columns(2)
                    ->schema([
                        TextInput::make('state')
                            ->maxLength(100),

                        TextInput::make('city')
                            ->maxLength(100),

                        TextInput::make('address')
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ]),

                Section::make('Change Password')
                    ->schema([
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ]),
            ]);
    }
}