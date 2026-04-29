<?php

namespace App\Filament\Admin\Resources\Partners;

use App\Enums\NavigationGroup;
use App\Filament\Admin\Resources\Partners\Pages\CreatePartner;
use App\Filament\Admin\Resources\Partners\Pages\EditPartner;
use App\Filament\Admin\Resources\Partners\Pages\ListPartners;
use App\Filament\Admin\Resources\Partners\Schemas\PartnerForm;
use App\Filament\Admin\Resources\Partners\Tables\PartnersTable;
use App\Models\Partner;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class PartnerResource extends Resource
{
    protected static ?string $model = Partner::class;

    protected static ?string $navigationLabel = 'Partner Details';

    protected static string|UnitEnum|null $navigationGroup = NavigationGroup::HRMS;

    protected static ?string $recordTitleAttribute = 'partner_name';

    // ✅ Goes here inside PartnerResource class
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && (
            auth()->user()?->isAdmin() ||
            auth()->user()?->isHR()   ||
            auth()->user()?->isExecutive()
        );
    }

    // ← added: scope executives to only their referred partners
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);

        // Executive → only partners where refer_id matches their user id
        // Admin / HR → no extra filter, sees all partners
        if (auth()->check() && auth()->user()->isExecutive()) {
            $query->where('refer_id', auth()->id());
        }

        return $query;
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['partner_name', 'partner_code', 'email_id', 'mobile_number'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var Partner $record */
        return [
            'Code'      => $record->partner_code,
            'Email'     => $record->email_id,
            'Mobile'    => $record->mobile_number,
            'Executive' => $record->executive?->full_name,
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return PartnerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('partner_code'),
                TextEntry::make('partner_name'),
                TextEntry::make('executive.full_name')
                    ->label('Executive / Refer'),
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
        return PartnersTable::configure($table);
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
            'index'  => ListPartners::route('/'),
            'create' => CreatePartner::route('/create'),
            'edit'   => EditPartner::route('/{record}/edit'),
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