<?php

namespace App\Filament\Admin\Resources\Leads;

use App\Enums\UserRole;
use App\Filament\Admin\Resources\Leads\Pages\CreateLead;
use App\Filament\Admin\Resources\Leads\Pages\EditLead;
use App\Filament\Admin\Resources\Leads\Pages\ListLeads;
use App\Filament\Admin\Resources\Leads\Schemas\LeadForm;
use App\Filament\Admin\Resources\Leads\Tables\LeadsTable;
use App\Models\Lead;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static string|UnitEnum|null $navigationGroup = 'Customer Management';

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::UserGroup;

    protected static ?string $recordTitleAttribute = 'lead_date';

    /**
     * Only Admin, HR, and Telecaller can see this resource.
     */
    public static function canViewAny(): bool
    {
        $user = Auth::user();

        return in_array($user->user_role, [
            UserRole::ADMIN,
            UserRole::HR,
            UserRole::TELECALLER,
        ]);
    }

    /**
     * Telecallers only see leads where telecaller_id matches their own user id.
     * Admin and HR see all leads.
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = Auth::user();

        if ($user->user_role === UserRole::TELECALLER) {
            $query->where('telecaller_id', $user->id); // 👈 telecaller_id = logged-in user id
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return LeadForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LeadsTable::configure($table);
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
            'index'  => ListLeads::route('/'),
            'create' => CreateLead::route('/create'),
            'edit'   => EditLead::route('/{record}/edit'),
        ];
    }
}