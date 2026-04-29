<?php

namespace App\Filament\Admin\Resources\Partners\Schemas;

use App\Enums\Department;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('partner_code')
    ->required()
    ->readOnly()
    ->default(fn() => \App\Models\Partner::generatePartnerCode()),

                ToggleButtons::make('partner_type')
                    ->options([
                        'bank' => 'Bank',
                        'person' => 'Person',
                    ])
                    ->live()
                    ->label('Partner Type')
                    ->inline()
                    ->grouped()

                    ->required(),
                TextInput::make('partner_name')
                    ->live()
                    // ->visible(fn($get) => $get('is_bank') === 'person')
                    ->required(),


                Select::make('refer_id')
                    ->label('Executive / Refer')
                    ->options(
                        fn() => User::query()
                            ->where('user_role', UserRole::EXECUTIVE) // ← adjust enum case to match your UserRole enum
                            ->get()
                            ->mapWithKeys(fn(User $user) => [$user->id => $user->full_name])
                            ->toArray()
                    )
                    ->searchable()
                    ->nullable()
                    ->native(false),

                TextInput::make('position')
                    ->required(),

                Select::make('department')
                    ->label('Department')
                    ->options(Department::class)
                    // ->visible(fn($get) => $get('partner_type') === 'person')

                    ->required()
                    ->native(false),

                Select::make('job_role')
                    ->label('Job Role')
                    ->options(UserRole::class)
                    ->required()
                    ->native(false),

                Select::make('job_type')
                    ->label('Job Type')
                    ->options([
                        'full_time' => 'Full Time',
                        'part_time' => 'Part Time',
                        'contract'  => 'Contract',
                    ])
                    ->required()
                    ->native(false),

                DatePicker::make('apply_date')
                    ->required(),

                DatePicker::make('date_of_birth')
                    ->visible(fn($get) => $get('partner_type') === 'person'),

             

                Select::make('gender')
                    ->options(Gender::class)
                    ->visible(fn($get) => $get('partner_type') === 'person')
                    // ->required()
                    ->native(false),

                TextInput::make('aadhaar_number')
                    ->visible(fn($get) => $get('partner_type') === 'person')

                    // ->required()
                    ->mask('9999-9999-9999')
                    ->stripCharacters('-')
                    ->regex('/^[2-9]{1}[0-9]{3}\s?[0-9]{4}\s?[0-9]{4}$/'),

                TextInput::make('pan_number')
                    ->visible(fn($get) => $get('partner_type') === 'person')

                    // ->required()
                    ->autocapitalize('characters')
                    ->regex('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'),

                TextInput::make('branch_name')
                    ->required(),

                TextInput::make('city')
                    ->required(),

                TextInput::make('state')
                    ->required(),

                TextInput::make('location')
                    ->required(),

                TextInput::make('experience')
                    ->visible(fn($get) => $get('partner_type') === 'person'),

                    // ->required(),

                TextInput::make('email_id')
                    ->email()
                    ->required(),

                TextInput::make('mobile_number')
                    ->required(),

                Textarea::make('address')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
