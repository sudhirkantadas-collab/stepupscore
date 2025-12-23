<?php

namespace App\Filament\Admin\Resources\Consumers\Pages;

use App\Events\CibilReportUploaded;
use App\Filament\Admin\Resources\Consumers\ConsumerResource;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;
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

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_pdf')
                ->label('Download PDF')
                ->icon(Heroicon::DocumentArrowDown)
                ->color('primary')
                ->action('downloadPdf'),

            Action::make('reparse')
                ->label('Reparse CIBIL Report')
                ->icon(Heroicon::ArrowPathRoundedSquare)
                ->color('warning')
                ->visible(fn(): bool => $this->record->cibil_document !== null)
                ->action(function () {
                    $user = Filament::auth()->user();
                    event(new CibilReportUploaded($this->record, $user));
                    Notification::make()
                        ->success()
                        ->title('CIBIL Report Uploaded')
                        ->body('The CIBIL report has been uploaded successfully. Please wait for the report to be processed.')
                        ->send();
                }),
        ];
    }

    public function downloadPdf(): StreamedResponse
    {
        $data = $this->record->cibil_parse_data;
        $customerName = $data['name'] ?? 'Customer';
        $reportDate = $data['report_date'] ?? now()->format('d-m-Y');

        // Generate filename
        $filename = 'CIBIL_Report_' . str_replace(' ', '_', $customerName) . '_' . str_replace('/', '-', $reportDate) . '.pdf';

        // Generate PDF
        $pdf = Pdf::loadView('filament.admin.resources.consumers.pages.report-customer-pdf', [
            'record' => $this->record,
        ])->setPaper('a4', 'portrait');

        return response()->streamDownload(
            fn () => print ($pdf->stream()),
            $filename,
            [
                'Content-Type' => 'application/pdf',
            ]
        );
    }
}
