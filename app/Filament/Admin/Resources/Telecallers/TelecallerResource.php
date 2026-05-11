<?php

namespace App\Filament\Admin\Resources\Telecallers;

use App\Enums\UserRole;
use App\Filament\Admin\Resources\Telecallers\Pages\CreateTelecaller;
use App\Filament\Admin\Resources\Telecallers\Pages\EditTelecaller;
use App\Filament\Admin\Resources\Telecallers\Pages\ListTelecallers;
use App\Filament\Admin\Resources\Telecallers\Schemas\TelecallerForm;
use App\Filament\Admin\Resources\Telecallers\Tables\TelecallersTable;
use App\Models\Telecaller;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class TelecallerResource extends Resource
{
    protected static ?string $model = Telecaller::class;

    protected static string|UnitEnum|null $navigationGroup = 'Customer Management';

    protected static ?string $navigationLabel = 'Calling Details';

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'customer_name';

    /**
     * Only Admin, HR, and Telecaller roles can see this resource in the sidebar.
     */
    public static function canViewAny(): bool
    {
        $user = Auth::user();

        return in_array($user->user_role, [ // 👈 fixed: user_role not role
            UserRole::ADMIN,
            UserRole::HR,
            UserRole::TELECALLER,
        ]);
    }

    /**
     * Telecallers only see their own records in the listing.
     * Admin and HR see everything.
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = Auth::user();

        if ($user->user_role === UserRole::TELECALLER) { // 👈 fixed: user_role not role
            $query->where('created_by', $user->id);
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return TelecallerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TelecallersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListTelecallers::route('/'),
            'create' => CreateTelecaller::route('/create'),
            'edit'   => EditTelecaller::route('/{record}/edit'),
        ];
    }
}