<?php

namespace App\Filament\Admin\Resources\Applicants;

use App\Enums\ApplicantStatus;
use App\Enums\Department;
use App\Enums\Gender;
use App\Enums\NavigationGroup;
use App\Enums\UserRole;
use App\Filament\Admin\Resources\Applicants\Pages\ManageApplicants;
use App\Mail\AppointmentLetterMail;
use App\Mail\JoiningLetterMail;
use App\Mail\OfferLetterMail;
use App\Models\Applicant;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use UnitEnum;

class ApplicantResource extends Resource
{
    protected static ?string $model = Applicant::class;

    protected static ?string $navigationLabel = 'Applicant Details';

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::HRMS;

    protected static ?string $recordTitleAttribute = 'applicant_name';
    
 // ✅ Only Admin and HR see this menu
public static function shouldRegisterNavigation(): bool
{
    return auth()->check() && (auth()->user()?->isAdmin() || auth()->user()?->isHR());
}

    public static function getGloballySearchableAttributes(): array
    {
        return ['applicant_name', 'applicant_code', 'email_id', 'mobile_number'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var Applicant $record */
        return [
            'Code'   => $record->applicant_code,
            'Email'  => $record->email_id,
            'Mobile' => $record->mobile_number,
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
              TextInput::make('applicant_code')
    ->disabled()
    ->dehydrated()
    ->default(fn() => Applicant::generateApplicantCode()),
                TextInput::make('applicant_name')
                    ->required(),
                TextInput::make('position')
                    ->required(),

                Select::make('department')
                    ->label('Department')
                    ->options(Department::class)
                    ->required()
                    ->native(false),

                Select::make('job_role')
                    ->label('Job Role')
                    ->options(UserRole::class   )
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
                    ->required(),

                Select::make('gender')
                    ->options(Gender::class)
                    ->required()
                    ->native(false),

                TextInput::make('aadhaar_number')
                    ->required()
                    ->mask('9999-9999-9999')
                    ->stripCharacters('-')
                    ->regex('/^[2-9]{1}[0-9]{3}\s?[0-9]{4}\s?[0-9]{4}$/'),

                TextInput::make('pan_number')
                    ->required()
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
                    ->required(),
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

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('applicant_code'),
                TextEntry::make('applicant_name'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('position'),
                TextEntry::make('department')
                    ->label('Department')
                    ->badge(),
                TextEntry::make('job_role')
                    ->label('Job Role'),
                TextEntry::make('job_type')
                    ->label('Job Type'),
                TextEntry::make('apply_date')
                    ->date(),
                TextEntry::make('date_of_birth')
                    ->date(),
                TextEntry::make('gender')
                    ->badge(),
                TextEntry::make('aadhaar_number'),
                TextEntry::make('pan_number'),
                TextEntry::make('branch_name'),
                TextEntry::make('city'),
                TextEntry::make('state'),
                TextEntry::make('location'),
                TextEntry::make('experience'),
                TextEntry::make('email_id'),
                TextEntry::make('mobile_number'),
                TextEntry::make('date_of_joining')
                    ->date(),
                TextEntry::make('salary')
                    ->numeric(),
                TextEntry::make('creator.full_name')
                    ->label('Created By'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('editor.full_name')
                    ->label('Updated By'),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }

   public static function table(Table $table): Table
{
    return $table
        ->recordTitleAttribute('applicant_name')
        ->columns([
            TextColumn::make('status')
                ->sortable()
                ->badge(),
            TextColumn::make('applicant_code')
                ->searchable()
                ->sortable(),
            TextColumn::make('applicant_name')
                ->searchable()
                ->sortable(),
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
        ->defaultSort('created_at', 'desc')
        ->recordActions([
            ActionGroup::make([
                ViewAction::make()
                    ->slideOver(),
                EditAction::make()
                    ->slideOver(),

                Action::make('send_offer_letter')
                    ->authorize(fn(Applicant $record) => auth()->user()->can('sendOfferLetter', $record)) // 👈 here
                    ->visible(fn(Applicant $record) => $record->status === ApplicantStatus::INITIATED)
                    ->icon(ApplicantStatus::OFFERED->getIcon())
                    ->color(ApplicantStatus::OFFERED->getColor())
                    ->label('Send Offer Letter')
                    ->modalWidth(Width::TwoExtraLarge)
                    ->modalIcon(ApplicantStatus::OFFERED->getIcon())
                    ->modalIconColor(ApplicantStatus::OFFERED->getColor())
                    ->modalDescription('Are you sure you\'d like to send the offer letter? This cannot be undone.')
                    ->fillForm(fn(Applicant $record): array => [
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
                                TextEntry::make('applicant_code'),
                                TextEntry::make('applicant_name'),
                                TextInput::make('branch_name')
                                    ->required(),
                                TextInput::make('city')
                                    ->required(),
                                TextInput::make('state')
                                    ->required(),
                                TextInput::make('location')
                                    ->required(),
                                DatePicker::make('date_of_joining')
                                    ->required(),
                                TextInput::make('salary')
                                    ->required()
                                    ->numeric()
                                    ->live()
                                    ->helperText(fn(?string $state): ?string => $state !== null ? Str::ucwords(Number::spell((int) $state, 'en-IN')) : null),
                            ]),
                    ])
                    ->action(function (Applicant $record, array $data): void {
    $record->update([
        'branch_name'     => $data['branch_name'],
        'city'            => $data['city'],
        'state'           => $data['state'],
        'location'        => $data['location'],
        'date_of_joining' => $data['date_of_joining'] ?? null,
        'salary'          => $data['salary'] ?? null,
        'status'          => ApplicantStatus::OFFERED,
    ]);

    Mail::to($record->email_id)->send(new OfferLetterMail($record));

    Notification::make()
        ->title('Offer letter sent to ' . $record->email_id)
        ->success()
        ->send();
}),

                Action::make('offer_accepted')
                    ->authorize(fn(Applicant $record) => auth()->user()->can('offerAccepted', $record)) // 👈 here
                    ->visible(fn(Applicant $record) => $record->status === ApplicantStatus::OFFERED)
                    ->icon(ApplicantStatus::ACCEPTED->getIcon())
                    ->color(ApplicantStatus::ACCEPTED->getColor())
                    ->label('Offer Accepted')
                    ->requiresConfirmation()
                    ->modalDescription('Are you sure you\'d like to change status to Offer Accepted? This cannot be undone.')
                    ->action(function (Applicant $record): void {
                        $record->update([
                            'status' => ApplicantStatus::ACCEPTED,
                        ]);
                    }),

                Action::make('offer_rejected')
                    ->authorize(fn(Applicant $record) => auth()->user()->can('offerRejected', $record)) // 👈 here
                    ->visible(fn(Applicant $record) => $record->status === ApplicantStatus::OFFERED)
                    ->icon(ApplicantStatus::REJECTED->getIcon())
                    ->color(ApplicantStatus::REJECTED->getColor())
                    ->label('Offer Rejected')
                    ->requiresConfirmation()
                    ->modalDescription('Are you sure you\'d like to change status to Offer Rejected? This cannot be undone.')
                    ->action(function (Applicant $record): void {
                        $record->update([
                            'status' => ApplicantStatus::REJECTED,
                        ]);
                    }),

                Action::make('send_joining_letter')
                    ->authorize(fn(Applicant $record) => auth()->user()->can('sendJoiningLetter', $record)) // 👈 here
                    ->visible(fn(Applicant $record) => $record->status === ApplicantStatus::ACCEPTED)
                    ->icon(ApplicantStatus::JOINING_LETTER_SENT->getIcon())
                    ->color(ApplicantStatus::JOINING_LETTER_SENT->getColor())
                    ->label('Send Joining Letter')
                    ->requiresConfirmation()
                    ->modalDescription('Are you sure you\'d like to send the joining letter? This cannot be undone.')
               ->action(function (Applicant $record): void {
    $record->update(['status' => ApplicantStatus::JOINING_LETTER_SENT]);

    Mail::to($record->email_id)->send(new JoiningLetterMail($record));

    Notification::make()
        ->title('Joining letter sent to ' . $record->email_id)
        ->success()
        ->send();
}),

                Action::make('send_appointment_letter')
                    ->authorize(fn(Applicant $record) => auth()->user()->can('sendAppointmentLetter', $record)) // 👈 here
                    ->visible(fn(Applicant $record) => $record->status === ApplicantStatus::JOINING_LETTER_SENT)
                    ->icon(ApplicantStatus::APPOINTMENT_LETTER_SENT->getIcon())
                    ->color(ApplicantStatus::APPOINTMENT_LETTER_SENT->getColor())
                    ->label('Send Appointment Letter')
                    ->modalWidth(Width::TwoExtraLarge)
                    ->modalIcon(ApplicantStatus::APPOINTMENT_LETTER_SENT->getIcon())
                    ->modalIconColor(ApplicantStatus::APPOINTMENT_LETTER_SENT->getColor())
                    ->modalDescription('Are you sure you\'d like to send the appointment letter? This cannot be undone.')
                    ->fillForm(fn(Applicant $record): array => [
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
                                TextEntry::make('applicant_code'),
                                TextEntry::make('applicant_name'),
                                TextInput::make('branch_name')
                                    ->required(),
                                TextInput::make('city')
                                    ->required(),
                                TextInput::make('state')
                                    ->required(),
                                TextInput::make('location')
                                    ->required(),
                                DatePicker::make('date_of_joining')
                                    ->required(),
                                TextInput::make('salary')
                                    ->required()
                                    ->numeric()
                                    ->live()
                                    ->helperText(fn(?string $state): ?string => $state !== null ? Str::ucwords(Number::spell((int) $state, 'en-IN')) : null),
                            ]),
                    ])
                 ->action(function (Applicant $record, array $data): void {
    $record->update([
        'branch_name'     => $data['branch_name'],
        'city'            => $data['city'],
        'state'           => $data['state'],
        'location'        => $data['location'],
        'date_of_joining' => $data['date_of_joining'] ?? null,
        'salary'          => $data['salary'] ?? null,
        'status'          => ApplicantStatus::APPOINTMENT_LETTER_SENT,
    ]);

    Mail::to($record->email_id)->send(new AppointmentLetterMail($record));

    Notification::make()
        ->title('Appointment letter sent to ' . $record->email_id)
        ->success()
        ->send();
}),
                                    ]),
                                ], position: RecordActionsPosition::BeforeColumns);
                        }

    public static function getPages(): array
    {
        return [
            'index' => ManageApplicants::route('/'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
