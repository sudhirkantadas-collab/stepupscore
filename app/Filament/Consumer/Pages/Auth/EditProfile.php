<?php

namespace App\Filament\Consumer\Pages\Auth;

use App\Enums\Gender;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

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
            ]);
    }
}
