<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Department;
use App\Enums\Designation;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('last_name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                Select::make('user_role')
                    ->options(UserRole::class)
                    ->required(),
                TextInput::make('employee_code')
                    ->required(),
                Select::make('department')
                    ->options(Department::class)
                    ->required(),
                Select::make('designation')
                    ->options(Designation::class)
                    ->required(),
                TextInput::make('mobile_number')
                    ->required(),
                DatePicker::make('date_of_birth')
                    ->required(),
                Select::make('gender')
                    ->options(Gender::class)
                    ->required(),
                TextInput::make('aadhaar_number')
                    ->required(),
                TextInput::make('pan_number')
                    ->required(),
                TextInput::make('state')
                    ->required(),
                TextInput::make('city')
                    ->required(),
                Textarea::make('address')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('password')
                    ->password()
                    ->required(),
                Select::make('status')
                    ->options(UserStatus::class)
                    ->default(1)
                    ->required(),
                TextInput::make('created_by')
                    ->numeric(),
                TextInput::make('updated_by')
                    ->numeric(),
                TextInput::make('deleted_by')
                    ->numeric(),
            ]);
    }
}
