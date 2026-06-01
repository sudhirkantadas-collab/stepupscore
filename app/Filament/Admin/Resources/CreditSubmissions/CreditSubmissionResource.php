<?php

namespace App\Filament\Admin\Resources\CreditSubmissions;

use App\Filament\Admin\Resources\CreditSubmissions\Pages\CreateCreditSubmission;
use App\Filament\Admin\Resources\CreditSubmissions\Pages\EditCreditSubmission;
use App\Filament\Admin\Resources\CreditSubmissions\Pages\ListCreditSubmissions;
use App\Filament\Admin\Resources\CreditSubmissions\Pages\ViewCreditSubmission;
use App\Filament\Admin\Resources\CreditSubmissions\Schemas\CreditSubmissionForm;
use App\Filament\Admin\Resources\CreditSubmissions\Schemas\CreditSubmissionInfolist;
use App\Filament\Admin\Resources\CreditSubmissions\Tables\CreditSubmissionsTable;
use App\Models\CreditSubmission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CreditSubmissionResource extends Resource
{
    protected static ?string $model = CreditSubmission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CreditSubmissionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CreditSubmissionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CreditSubmissionsTable::configure($table);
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
            'index' => ListCreditSubmissions::route('/'),
            'create' => CreateCreditSubmission::route('/create'),
            'view' => ViewCreditSubmission::route('/{record}'),
            'edit' => EditCreditSubmission::route('/{record}/edit'),
        ];
    }
}
