<?php

namespace App\Filament\Admin\Resources\Users;

use App\Enums\Department;
use App\Enums\Designation;
use App\Enums\Gender;
use App\Enums\NavigationGroup;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Filament\Admin\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use BackedEnum;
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
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::UserGroup;

    protected static ?string $navigationLabel = 'User Setup';

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::SETUP;

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()?->isAdmin();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['first_name', 'last_name', 'email'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var User $record */
        return [
            'E' => $record->email,
            'M' => $record->mobile_number,
        ];
    }

    public static function form(Schema $schema): Schema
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
                Select::make('user_role')
                    ->options(UserRole::class)
                    ->required()
                    ->native(false),
                TextInput::make('employee_code')
                    ->required(),
                Select::make('department')
                    ->options(Department::class)
                    ->required()
                    ->native(false),
                Select::make('designation')
                    ->options(Designation::class)
                    ->required()
                    ->native(false),
                TextInput::make('mobile_number')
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
                TextInput::make('state')
                    ->required(),
                TextInput::make('city')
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
                TextEntry::make('full_name'),
                TextEntry::make('email')
                    ->label('Email address')
                    ->icon(Heroicon::Envelope),
                TextEntry::make('user_role')
                    ->badge(),
                TextEntry::make('employee_code'),
                TextEntry::make('department')
                    ->badge(),
                TextEntry::make('designation')
                    ->badge(),
                TextEntry::make('mobile_number'),
                TextEntry::make('date_of_birth')
                    ->date(),
                TextEntry::make('gender')
                    ->badge(),
                TextEntry::make('aadhaar_number'),
                TextEntry::make('pan_number'),
                TextEntry::make('state'),
                TextEntry::make('city'),
                TextEntry::make('status')
                    ->badge(),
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
            ->recordTitleAttribute('full_name')
            ->columns([
                TextColumn::make('full_name')
                    ->sortable(['first_name', 'last_name'])
                    ->searchable(['first_name', 'last_name']),
                TextColumn::make('email')
                    ->label('Email address')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('mobile_number')
                    ->searchable(),
                TextColumn::make('user_role')
                    ->badge()
                    ->sortable(),
                TextColumn::make('employee_code')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('department')
                    ->sortable()
                    ->badge(),
                TextColumn::make('designation')
                    ->sortable()
                    ->badge(),
                TextColumn::make('date_of_birth')
                    ->date()
                    ->sortable(),
                TextColumn::make('gender')
                    ->sortable()
                    ->badge(),
                TextColumn::make('aadhaar_number')
                    ->searchable(),
                TextColumn::make('pan_number')
                    ->searchable(),
                TextColumn::make('state')
                    ->searchable(),
                TextColumn::make('city')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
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

                    // ✅ Activate — shown when INACTIVE or SUSPENDED
                    Action::make('activate')
                        ->label('Activate')
                        ->icon(Heroicon::CheckCircle)
                        ->color('success')
                        ->visible(fn (User $record) => $record->status !== UserStatus::ACTIVE)
                        ->requiresConfirmation()
                        ->modalHeading('Activate User')
                        ->modalDescription('This user will be able to login once activated.')
                        ->action(function (User $record): void {
                            $record->update(['status' => UserStatus::ACTIVE]);
                            Notification::make()
                                ->title('User Activated')
                                ->body("{$record->full_name} can now login.")
                                ->success()
                                ->send();
                        }),

                    // ✅ Suspend — shown only when ACTIVE
                    Action::make('suspend')
                        ->label('Suspend')
                        ->icon(Heroicon::XCircle)
                        ->color('danger')
                        ->visible(fn (User $record) => $record->status === UserStatus::ACTIVE)
                        ->requiresConfirmation()
                        ->modalHeading('Suspend User')
                        ->modalDescription('This user will be blocked from logging in immediately.')
                        ->action(function (User $record): void {
                            $record->update(['status' => UserStatus::SUSPENDED]);
                            Notification::make()
                                ->title('User Suspended')
                                ->body("{$record->full_name} has been suspended.")
                                ->danger()
                                ->send();
                        }),
                ]),
            ], position: RecordActionsPosition::BeforeColumns);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageUsers::route('/'),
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