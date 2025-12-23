<?php

namespace App\Filament\Admin\Resources\Consumers\Tables;

use App\Events\CibilReportUploaded;
use App\Filament\Admin\Resources\Consumers\ConsumerResource;
use App\Models\Consumer;
use App\Services\CibilReportExtractorService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\PdfToText\Pdf;

class ConsumersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->searchable(),
                TextColumn::make('last_name')
                    ->searchable(),
                TextColumn::make('email_id')
                    ->searchable(),
                TextColumn::make('mobile_number')
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('city')
                    ->searchable(),
                TextColumn::make('state')
                    ->searchable(),
                TextColumn::make('pin_code')
                    ->searchable(),
                TextColumn::make('date_of_birth')
                    ->date()
                    ->sortable(),
                TextColumn::make('gender')
                    ->badge()
                    ->searchable(),
                TextColumn::make('occupation')
                    ->searchable(),
                TextColumn::make('nominee_name')
                    ->searchable(),
                TextColumn::make('nominee_dob')
                    ->date(),
                TextColumn::make('nominee_relation')
                    ->searchable(),
                TextColumn::make('utm_source')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('utm_medium')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('utm_campaign')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('referred_by')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->numeric()
                    ->sortable(),

                TextColumn::make('aadhaar_number')
                    ->searchable(),
                TextColumn::make('aadhaar_document')
                    ->label('Aadhaar File')
                    ->formatStateUsing(fn ($state) => $state ? 'View File' : 'No File')
                    ->url(fn ($record) => $record->aadhaar_document ? asset('storage/' . $record->aadhaar_document) : null, true)
                    ->openUrlInNewTab(),
                TextColumn::make('pan_number')
                    ->searchable(),
                TextColumn::make('pan_document')
                    ->label('Pan File')
                    ->formatStateUsing(fn ($state) => $state ? 'View File' : 'No File')
                    ->url(fn ($record) => $record->pan_document ? asset('storage/' . $record->pan_document) : null, true)
                    ->openUrlInNewTab(),
                TextColumn::make('other_document_name')
                    ->searchable(),
                TextColumn::make('other_document_file')
                    ->label('Other File')
                    ->formatStateUsing(fn ($state) => $state ? 'View File' : 'No File')
                    ->url(fn ($record) => $record->other_document_file ? asset('storage/' . $record->other_document_file) : null, true)
                    ->openUrlInNewTab(),
                TextColumn::make('is_verified')
                    ->label('Verified')
                    ->formatStateUsing(fn ($state) => $state ? 'Yes' : 'No')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'danger') // green for verified
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->getStateUsing(fn ($record) => $record->status) // assumes it's already a UserStatus enum instance
                    ->badge()
                    ->icon(fn ($state) => $state?->getIcon())
                    ->color(fn ($state) => $state?->getColor())
                    ->formatStateUsing(fn ($state) => $state?->getLabel())
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_by')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->numeric()
                    ->sortable(),
                TextColumn::make('updated_by')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->numeric()
                    ->sortable(),
                TextColumn::make('deleted_by')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->numeric()
                    ->sortable(),
            ])

            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('upload_cibil_report')
                        ->icon(Heroicon::DocumentArrowUp)
                        ->color('success')
                        ->modalWidth(Width::Small)
                        ->schema([
                            FileUpload::make('cibil_document')
                                ->directory('documents/cibil_reports')
                                ->downloadable()
                                ->openable()
                                ->required(),
                        ])
                        ->fillForm(fn (Consumer $record): array => [
                            'cibil_document' => $record->cibil_document,
                        ])
                        ->visible(fn (Consumer $record): bool => $record->cibil_document === null)
                        ->action(function (Consumer $record, array $data) {
                            $record->update([
                                'cibil_document' => $data['cibil_document'],
                            ]);
                            $user = Filament::auth()->user();
                            event(new CibilReportUploaded($record, $user));
                            Notification::make()
                                ->success()
                                ->title('CIBIL Report Uploaded')
                                ->body('The CIBIL report has been uploaded successfully. Please wait for the report to be processed.')
                                ->send();
                        }),
                    Action::make('report')
                        ->label('View CIBIL Report')
                        ->icon(Heroicon::DocumentArrowDown)
                        ->visible(fn (Consumer $record): bool => $record->cibil_document !== null)
                        ->url(fn (Consumer $record) => ConsumerResource::getUrl('report', ['record' => $record->id])),

                    // Action::make('parse_cibil_report')
                    //     ->icon(Heroicon::ArrowPathRoundedSquare)
                    //     ->color('success')
                    //     ->visible(fn (Consumer $record): bool => $record->cibil_document !== null)
                    //     ->action(function (Consumer $record) {
                    //         $text = Pdf::getText(Storage::path($record->cibil_document));

                    //         $structuredData = app(CibilReportExtractorService::class)->extractReportData($text);
                    //         $record->update([
                    //             'cibil_parse_data' => $structuredData,
                    //         ]);
                    //         dd($structuredData);

                    //         $user = Filament::auth()->user();
                    //         event(new CibilReportUploaded($record, $user));
                    //     }),

                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->emptyStateActions([
                Action::make('create')
                    ->label('Create Consumer')
                    // ->url(route('Consumers.Pages.create'))
                    ->icon('heroicon-m-plus')
                    ->button(),
            ])

            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                //     ForceDeleteBulkAction::make(),
                //     RestoreBulkAction::make(),
                // ]),
            ]);
    }
}
