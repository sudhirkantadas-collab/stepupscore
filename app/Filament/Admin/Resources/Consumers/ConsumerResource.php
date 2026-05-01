<?php

namespace App\Filament\Admin\Resources\Consumers;

use App\Filament\Admin\Resources\Consumers\Pages\CreateConsumer;
use App\Filament\Admin\Resources\Consumers\Pages\EditConsumer;
use App\Filament\Admin\Resources\Consumers\Pages\ListConsumers;
use App\Filament\Admin\Resources\Consumers\Pages\ReportCustomer;
use App\Filament\Admin\Resources\Consumers\Pages\ViewConsumer;
use App\Filament\Admin\Resources\Consumers\Schemas\ConsumerForm;
use App\Filament\Admin\Resources\Consumers\Tables\ConsumersTable;
use App\Models\Consumer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;


class ConsumerResource extends Resource
{
    protected static ?string $model = Consumer::class;

    protected static string|UnitEnum|null $navigationGroup = 'Customer Management';

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::UserGroup;

    protected static ?string $navigationLabel = 'Customer Details';

    protected static ?string $recordTitleAttribute = 'full_name';
    public static function shouldRegisterNavigation(): bool
{
    return auth()->check() && auth()->user()?->isAdmin();
}

    public static function getGloballySearchableAttributes(): array
    {
        return ['first_name', 'last_name', 'email_id', 'mobile_number', 'aadhaar_number', 'pan_number'];
    }

    public static function form(Schema $schema): Schema
    {
        return ConsumerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ConsumersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListConsumers::route('/'),
            'create' => CreateConsumer::route('/create'),
            'view' => ViewConsumer::route('/{record}'),
            'edit' => EditConsumer::route('/{record}/edit'),
            'report' => ReportCustomer::route('/{record}/report'),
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
