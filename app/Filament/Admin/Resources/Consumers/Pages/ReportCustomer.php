<?php

namespace App\Filament\Admin\Resources\Consumers\Pages;

use App\Events\CibilReportUploaded;
use App\Filament\Admin\Resources\Consumers\ConsumerResource;
use App\Services\CibilReportExtractor;
use App\Services\CibilReportProcessor;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportCustomer extends Page
{
    use InteractsWithRecord;

    protected static string $resource = ConsumerResource::class;

    protected string $view = 'filament.admin.resources.consumers.pages.report-customer';
    // protected string $view = 'filament.admin.resources.consumers.pages.report-customer-pdf';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getProcessedData(): array
    {
        return (new CibilReportProcessor)->process($this->record->cibil_parse_data);
    }

    public function downloadPdf(): StreamedResponse
    {
        $data = $this->record->cibil_parse_data;
        $customerName = $data['name'] ?? 'Customer';
        $reportDate = $data['report_date'] ?? now()->format('d-m-Y');

        // Generate filename
        $filename = 'CIBIL_Report_' . str_replace(' ', '_', $customerName) . '_' . str_replace('/', '-', $reportDate) . '.pdf';

        // Generate PDF with proper UTF-8 encoding
        $pdf = Pdf::loadView('filament.admin.resources.consumers.pages.report-customer-pdf', [
            'record' => $this->record,
            'processedData' => $this->getProcessedData(),
        ])
            ->setPaper('a4', 'portrait');

        return response()->streamDownload(
            fn () => print ($pdf->stream()),
            $filename,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                Action::make('download_uploaded_pdf')
                    ->label('Download Uploaded PDF')
                    ->icon(Heroicon::DocumentArrowDown)
                    ->color('secondary')
                    ->action(function () {
                        $documentPath = $this->record->cibil_document;
                        if ($documentPath && Storage::exists($documentPath)) {
                            return Storage::download($documentPath, 'CIBIL_Report_' . $this->record->full_name . '.pdf');
                        }

                        Notification::make()
                            ->danger()
                            ->title('File Not Found')
                            ->body('The uploaded CIBIL report file could not be found.')
                            ->send();
                    }),
                Action::make('download_report_pdf')
                    ->label('Download Report PDF')
                    ->icon(Heroicon::DocumentArrowDown)
                    ->color('primary')
                    ->action('downloadPdf'),

                Action::make('reparse')
                    ->label('Reparse CIBIL Report')
                    ->icon(Heroicon::ArrowPathRoundedSquare)
                    ->color('warning')
                    ->action(function () {
                        $user = Filament::auth()->user();
                        event(new CibilReportUploaded($this->record, $user));

                        // $structuredData = app(CibilReportExtractor::class)->extractReportData($this->record->cibil_document);
                        // $this->record->update([
                        //     'cibil_parse_data' => $structuredData,
                        // ]);
                        // dd($structuredData);

                        // $user = Filament::auth()->user();
                        // event(new CibilReportUploaded($this->record, $user));

                        Notification::make()
                            ->success()
                            ->title('CIBIL Report Uploaded')
                            ->body('The CIBIL report processing has started. Please wait for the report to be processed.')
                            ->send();
                    }),
            ])
                ->label('Download')
                ->button()
                ->visible(fn (): bool => $this->record->cibil_document !== null),
        ];
    }
}
