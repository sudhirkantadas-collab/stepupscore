<?php

namespace App\Filament\Admin\Resources\Telecallers;

use App\Filament\Admin\Resources\Telecallers\Pages\CreateTelecaller;
use App\Filament\Admin\Resources\Telecallers\Pages\EditTelecaller;
use App\Filament\Admin\Resources\Telecallers\Pages\ListTelecallers;
use App\Filament\Admin\Resources\Telecallers\Schemas\TelecallerForm;
use App\Filament\Admin\Resources\Telecallers\Tables\TelecallersTable;
use App\Models\Telecaller;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
class TelecallerResource extends Resource
{
    protected static ?string $model = Telecaller::class;
     protected static string|UnitEnum|null $navigationGroup = 'Customer Management';


    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

   protected static ?string $recordTitleAttribute = 'customer_name';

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
            'index' => ListTelecallers::route('/'),
            'create' => CreateTelecaller::route('/create'),
            'edit' => EditTelecaller::route('/{record}/edit'),
        ];
    }
}
