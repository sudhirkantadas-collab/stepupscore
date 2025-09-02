<?php

namespace App\Filament\Admin\Resources\Applicants;

use App\Enums\ApplicantStatus;
use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\Applicants\Pages\ManageApplicants;
use App\Models\Applicant;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportBulkAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use UnitEnum;

class ApplicantResource extends Resource
{
    protected static ?string $model = Applicant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'Applicant Details';

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::HRMS;

    protected static ?string $recordTitleAttribute = 'applicant_name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['applicant_name', 'applicant_code', 'email_id', 'mobile_number'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var User $record */
        return [
            'Code' => $record->applicant_code,
            'Email' => $record->email_id,
            'Mobile' => $record->mobile_number,
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('applicant_code')
                    ->required(),
                TextInput::make('applicant_name')
                    ->required(),
                TextInput::make('position')
                    ->required(),
                DatePicker::make('apply_date')
                    ->required(),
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
                TextEntry::make('apply_date')
                    ->date(),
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
                TextColumn::make('apply_date')
                    ->date()
                    ->sortable(),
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
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()
                        ->slideOver(),
                    EditAction::make()
                        ->slideOver(),
                    Action::make('send_offer_letter')
                        ->visible(fn (Model $record) => $record->status === ApplicantStatus::INITIATED)
                        ->icon(ApplicantStatus::OFFERED->getIcon())
                        ->color(ApplicantStatus::OFFERED->getColor())
                        ->label('Send Offer Letter')
                        ->modalWidth(Width::TwoExtraLarge)
                        ->modalIcon(ApplicantStatus::OFFERED->getIcon())
                        ->modalIconColor(ApplicantStatus::OFFERED->getColor())
                        ->modalDescription('Are you sure you\'d like to send the offer letter? This cannot be undone.')
                        ->fillForm(fn(Applicant $record): array => [
                            'branch_name' => $record->branch_name,
                            'city' => $record->city,
                            'state' => $record->state,
                            'location' => $record->location,
                            'date_of_joining' => $record->date_of_joining,
                            'salary' => $record->salary,
                        ])
                        ->slideOver()
                        ->schema([
                            Grid::make(2)
                                ->columns([
                                    'sm' => 1,
                                    'xl' => 2,
                                ])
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
                                        ->helperText(fn (?string $state): ?string => $state !== NULL ? Str::ucwords(Number::spell($state, 'en-IN')) : null),
                                ])
                        ])
                        ->action(function (Model $record, array $data): void {
                            $record->update([
                                'branch_name' => $data['branch_name'],
                                'city' => $data['city'],
                                'state' => $data['state'],
                                'location' => $data['location'],
                                'date_of_joining' => $data['date_of_joining'] ?? null,
                                'salary' => $data['salary'] ?? null,
                                'status' => ApplicantStatus::OFFERED,
                            ]);
                        }),
                    Action::make('offer_accepted')
                        ->visible(fn (Model $record) => $record->status === ApplicantStatus::OFFERED)
                        ->icon(ApplicantStatus::ACCEPTED->getIcon())
                        ->color(ApplicantStatus::ACCEPTED->getColor())
                        ->label('Offer Accepted')
                        ->requiresConfirmation()
                        ->modalDescription('Are you sure you\'d like to change status to Offer Accepted? This cannot be undone.')
                        ->action(function (Model $record): void {
                            $record->update([
                                'status' => ApplicantStatus::ACCEPTED,
                            ]);
                        }),
                    Action::make('offer_rejected')
                        ->visible(fn(Model $record) => $record->status === ApplicantStatus::OFFERED)
                        ->icon(ApplicantStatus::REJECTED->getIcon())
                        ->color(ApplicantStatus::REJECTED->getColor())
                        ->label('Offer Rejected')
                        ->requiresConfirmation()
                        ->modalDescription('Are you sure you\'d like to change status to Offer Rejected? This cannot be undone.')
                        ->action(function (Model $record): void {
                            $record->update([
                                'status' => ApplicantStatus::REJECTED,
                            ]);
                        }),
                    Action::make('send_joining_letter')
                        ->visible(fn(Model $record) => $record->status === ApplicantStatus::ACCEPTED)
                        ->icon(ApplicantStatus::JOINING_LETTER_SENT->getIcon())
                        ->color(ApplicantStatus::JOINING_LETTER_SENT->getColor())
                        ->label('Send Joining Letter')
                        ->requiresConfirmation()
                        ->modalDescription('Are you sure you\'d like to send the joining letter? This cannot be undone.')
                        ->action(function (Model $record): void {
                            $record->update([
                                'status' => ApplicantStatus::JOINING_LETTER_SENT,
                            ]);
                        }),
                    Action::make('send_appointment_letter')
                        ->visible(fn(Model $record) => $record->status === ApplicantStatus::JOINING_LETTER_SENT)
                        ->icon(ApplicantStatus::APPOINTMENT_LETTER_SENT->getIcon())
                        ->color(ApplicantStatus::APPOINTMENT_LETTER_SENT->getColor())
                        ->label('Send Appointment Letter')
                        ->modalWidth(Width::TwoExtraLarge)
                        ->modalIcon(ApplicantStatus::APPOINTMENT_LETTER_SENT->getIcon())
                        ->modalIconColor(ApplicantStatus::APPOINTMENT_LETTER_SENT->getColor())
                        ->modalDescription('Are you sure you\'d like to send the appointment letter? This cannot be undone.')
                        ->fillForm(fn(Applicant $record): array => [
                            'branch_name' => $record->branch_name,
                            'city' => $record->city,
                            'state' => $record->state,
                            'location' => $record->location,
                            'date_of_joining' => $record->date_of_joining,
                            'salary' => $record->salary,
                        ])
                        ->slideOver()
                        ->schema([
                            Grid::make(2)
                                ->columns([
                                    'sm' => 1,
                                    'xl' => 2,
                                ])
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
                                        ->helperText(fn(?string $state): ?string => $state !== NULL ? Str::ucwords(Number::spell($state, 'en-IN')) : null),
                                ])
                        ])
                        ->action(function (Model $record, array $data): void {
                            $record->update([
                                'branch_name' => $data['branch_name'],
                                'city' => $data['city'],
                                'state' => $data['state'],
                                'location' => $data['location'],
                                'date_of_joining' => $data['date_of_joining'] ?? null,
                                'salary' => $data['salary'] ?? null,
                                'status' => ApplicantStatus::APPOINTMENT_LETTER_SENT,
                            ]);
                        }),
                ])
            ]);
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
