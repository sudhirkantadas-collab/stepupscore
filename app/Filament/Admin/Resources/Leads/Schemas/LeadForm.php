<?php

namespace App\Filament\Admin\Resources\Leads\Schemas;

use App\Enums\UserRole;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class LeadForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();

        return $schema
            ->components([

                Select::make('telecaller_id')
                    ->label('Choose Caller')
                    ->options(
                        User::where('user_role', 'telecaller')
                            ->where('status', 1)
                            ->get()
                            ->pluck('full_name', 'id')
                    )
                    ->searchable()
                    ->required()
                    // Telecaller sees only themselves, cannot change
                    ->disabled($user->user_role === UserRole::TELECALLER)
                    ->default($user->user_role === UserRole::TELECALLER ? $user->id : null),

                Select::make('partner_id')
                    ->label('Choose Partner')  // 👈 added
                    ->options(
                        User::where('user_role', 'partner')
                            ->where('status', 1)
                            ->get()
                            ->pluck('full_name', 'id')
                    )
                    ->searchable()
                    ->nullable(),

                FileUpload::make('file')
                    ->label('Upload Leads')
                    ->disk('public')
                    ->directory('leads')
                    ->acceptedFileTypes([
                        'application/vnd.ms-excel',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'text/csv',
                    ])
                    ->maxSize(10240)
                    ->required(),

                DatePicker::make('lead_date')
                    ->label('Lead Date')
                    ->required(),

            ]);
    }
}