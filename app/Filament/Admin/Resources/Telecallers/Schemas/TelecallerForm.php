<?php

namespace App\Filament\Admin\Resources\Telecallers\Schemas;

use App\Enums\UserRole;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TelecallerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer_name')
                    ->label('Customer Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('mobile_number')
                    ->label('Mobile Number')
                    ->tel()
                    ->required()
                    ->maxLength(15),

                TextInput::make('email')
                    ->label('Email ID')
                    ->email()
                    ->nullable()
                    ->maxLength(255),

                Textarea::make('address')
                    ->label('Address')
                    ->nullable()
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('current_civil_score')
                    ->label('Current Civil Score')
                    ->numeric()
                    ->nullable()
                    ->minValue(300)
                    ->maxValue(900),

                Select::make('gender')
                    ->label('Gender')
                    ->options([
                        'male'   => 'Male',
                        'female' => 'Female',
                        'other'  => 'Other',
                    ])
                    ->nullable(),

                TextInput::make('occupation')
                    ->label('Occupation')
                    ->nullable()
                    ->maxLength(255),

                TextInput::make('annual_income')
                    ->label('Annual Income')
                    ->numeric()
                    ->nullable()
                    ->prefix('₹'),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'agree'     => 'Agree',
                        'disagree'  => 'Disagree',
                        'follow_up' => 'Follow Up',
                    ])
                    ->default('follow_up')
                    ->required(),

                Select::make('partner_id')       
                    ->label('Partner')
                    ->options(
                        User::where('user_role', UserRole::PARTNER)
                            ->where('status', 1)
                            ->get()
                            ->pluck('full_name', 'id')
                    )
                    ->searchable()
                    ->nullable(),
            ]);
    }
}