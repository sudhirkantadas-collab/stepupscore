<?php

namespace App\Filament\Admin\Resources\Partners\Tables;

use App\Enums\ApplicantStatus;
use App\Models\Partner;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

class PartnersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('partner_name')
            ->columns([
                TextColumn::make('status')
                    ->sortable()
                    ->badge(),

                TextColumn::make('partner_code')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('partner_name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('executive.full_name')
                    ->label('Executive / Refer')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('position')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('department')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('job_role')
                    ->label('Job Role')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('job_type')
                    ->label('Job Type')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('apply_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('date_of_birth')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('gender')
                    ->badge()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('aadhaar_number')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('pan_number')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('branch_name')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('city')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('state')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('location')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('experience')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('email_id')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('mobile_number')
                    ->label('Mobile')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('creator.full_name')
                    ->label('Created By')
                    ->sortable(['first_name', 'last_name'])
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('editor.full_name')
                    ->label('Updated By')
                    ->sortable(['first_name', 'last_name'])
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()
                        ->slideOver(),

                    EditAction::make()
                        ->slideOver(),

                    Action::make('send_offer_letter')
                        ->authorize(fn(Partner $record) => auth()->user()->can('sendOfferLetter', $record))
                        ->visible(fn(Partner $record) => $record->status === ApplicantStatus::INITIATED)
                        ->icon(ApplicantStatus::OFFERED->getIcon())
                        ->color(ApplicantStatus::OFFERED->getColor())
                        ->label('Send Offer Letter')
                        ->modalWidth(Width::TwoExtraLarge)
                        ->modalIcon(ApplicantStatus::OFFERED->getIcon())
                        ->modalIconColor(ApplicantStatus::OFFERED->getColor())
                        ->modalDescription('Are you sure you\'d like to send the offer letter? This cannot be undone.')
                        ->fillForm(fn(Partner $record): array => [
                            'branch_name'     => $record->branch_name,
                            'city'            => $record->city,
                            'state'           => $record->state,
                            'location'        => $record->location,
                            'date_of_joining' => $record->date_of_joining,
                            'salary'          => $record->salary,
                        ])
                        ->slideOver()
                        ->schema([
                            Grid::make(2)
                                ->columns(['sm' => 1, 'xl' => 2])
                                ->schema([
                                    TextEntry::make('partner_code'),
                                    TextEntry::make('partner_name'),
                                    TextInput::make('branch_name')->required(),
                                    TextInput::make('city')->required(),
                                    TextInput::make('state')->required(),
                                    TextInput::make('location')->required(),
                                    DatePicker::make('date_of_joining')->required(),
                                    TextInput::make('salary')
                                        ->required()
                                        ->numeric()
                                        ->live()
                                        ->helperText(fn(?string $state): ?string => $state !== null
                                            ? Str::ucwords(Number::spell((int) $state, 'en-IN'))
                                            : null
                                        ),
                                ]),
                        ])
                        ->action(function (Partner $record, array $data): void {
                            $record->update([
                                'branch_name'     => $data['branch_name'],
                                'city'            => $data['city'],
                                'state'           => $data['state'],
                                'location'        => $data['location'],
                                'date_of_joining' => $data['date_of_joining'] ?? null,
                                'salary'          => $data['salary'] ?? null,
                                'status'          => ApplicantStatus::OFFERED,
                            ]);
                        }),

                    Action::make('offer_accepted')
                        ->authorize(fn(Partner $record) => auth()->user()->can('offerAccepted', $record))
                        ->visible(fn(Partner $record) => $record->status === ApplicantStatus::OFFERED)
                        ->icon(ApplicantStatus::ACCEPTED->getIcon())
                        ->color(ApplicantStatus::ACCEPTED->getColor())
                        ->label('Offer Accepted')
                        ->requiresConfirmation()
                        ->modalDescription('Are you sure you\'d like to change status to Offer Accepted? This cannot be undone.')
                        ->action(function (Partner $record): void {
                            $record->update(['status' => ApplicantStatus::ACCEPTED]);
                        }),

                    Action::make('offer_rejected')
                        ->authorize(fn(Partner $record) => auth()->user()->can('offerRejected', $record))
                        ->visible(fn(Partner $record) => $record->status === ApplicantStatus::OFFERED)
                        ->icon(ApplicantStatus::REJECTED->getIcon())
                        ->color(ApplicantStatus::REJECTED->getColor())
                        ->label('Offer Rejected')
                        ->requiresConfirmation()
                        ->modalDescription('Are you sure you\'d like to change status to Offer Rejected? This cannot be undone.')
                        ->action(function (Partner $record): void {
                            $record->update(['status' => ApplicantStatus::REJECTED]);
                        }),

                    Action::make('send_joining_letter')
                        ->authorize(fn(Partner $record) => auth()->user()->can('sendJoiningLetter', $record))
                        ->visible(fn(Partner $record) => $record->status === ApplicantStatus::ACCEPTED)
                        ->icon(ApplicantStatus::JOINING_LETTER_SENT->getIcon())
                        ->color(ApplicantStatus::JOINING_LETTER_SENT->getColor())
                        ->label('Send Joining Letter')
                        ->requiresConfirmation()
                        ->modalDescription('Are you sure you\'d like to send the joining letter? This cannot be undone.')
                        ->action(function (Partner $record): void {
                            $record->update(['status' => ApplicantStatus::JOINING_LETTER_SENT]);
                        }),

                    Action::make('send_appointment_letter')
                        ->authorize(fn(Partner $record) => auth()->user()->can('sendAppointmentLetter', $record))
                        ->visible(fn(Partner $record) => $record->status === ApplicantStatus::JOINING_LETTER_SENT)
                        ->icon(ApplicantStatus::APPOINTMENT_LETTER_SENT->getIcon())
                        ->color(ApplicantStatus::APPOINTMENT_LETTER_SENT->getColor())
                        ->label('Send Appointment Letter')
                        ->modalWidth(Width::TwoExtraLarge)
                        ->modalIcon(ApplicantStatus::APPOINTMENT_LETTER_SENT->getIcon())
                        ->modalIconColor(ApplicantStatus::APPOINTMENT_LETTER_SENT->getColor())
                        ->modalDescription('Are you sure you\'d like to send the appointment letter? This cannot be undone.')
                        ->fillForm(fn(Partner $record): array => [
                            'branch_name'     => $record->branch_name,
                            'city'            => $record->city,
                            'state'           => $record->state,
                            'location'        => $record->location,
                            'date_of_joining' => $record->date_of_joining,
                            'salary'          => $record->salary,
                        ])
                        ->slideOver()
                        ->schema([
                            Grid::make(2)
                                ->columns(['sm' => 1, 'xl' => 2])
                                ->schema([
                                    TextEntry::make('partner_code'),
                                    TextEntry::make('partner_name'),
                                    TextInput::make('branch_name')->required(),
                                    TextInput::make('city')->required(),
                                    TextInput::make('state')->required(),
                                    TextInput::make('location')->required(),
                                    DatePicker::make('date_of_joining')->required(),
                                    TextInput::make('salary')
                                        ->required()
                                        ->numeric()
                                        ->live()
                                        ->helperText(fn(?string $state): ?string => $state !== null
                                            ? Str::ucwords(Number::spell((int) $state, 'en-IN'))
                                            : null
                                        ),
                                ]),
                        ])
                        ->action(function (Partner $record, array $data): void {
                            $record->update([
                                'branch_name'     => $data['branch_name'],
                                'city'            => $data['city'],
                                'state'           => $data['state'],
                                'location'        => $data['location'],
                                'date_of_joining' => $data['date_of_joining'] ?? null,
                                'salary'          => $data['salary'] ?? null,
                                'status'          => ApplicantStatus::APPOINTMENT_LETTER_SENT,
                            ]);
                        }),
                ]),
            ], position: RecordActionsPosition::BeforeColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}