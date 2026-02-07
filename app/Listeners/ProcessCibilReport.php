<?php

namespace App\Listeners;

use App\Enums\ConsumerCibilReportStatus;
use App\Events\CibilReportUploaded;
use App\Filament\Admin\Resources\Consumers\ConsumerResource;
use App\Models\CibilProcessingLog;
use App\Services\CibilReportExtractor;
use Exception;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessCibilReport implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Maximum number of retry attempts
     */
    public int $tries = 1;

    /**
     * Backoff intervals in seconds between retries
     */
    public array $backoff = [30, 60, 120];

    /**
     * Job timeout in seconds (10 minutes)
     */
    public int $timeout = 600;

    public function __construct(
        private CibilReportExtractor $extractorService
    ) {}

    public function handle(CibilReportUploaded $event): void
    {
        $consumer = $event->consumer;
        $user = $event->uploadedBy;

        // Log processing start
        CibilProcessingLog::createLog(
            $consumer->id,
            'started',
            ConsumerCibilReportStatus::PENDING->value,
            'CIBIL report processing started',
            ['document_path' => $consumer->cibil_document]
        );

        try {
            $startTime = microtime(true);

            // Update status to processing
            $consumer->update([
                'cibil_parse_status' => ConsumerCibilReportStatus::PROCESSING,
            ]);

            // Log status change
            CibilProcessingLog::createLog(
                $consumer->id,
                'processing',
                ConsumerCibilReportStatus::PROCESSING->value,
                'Status updated to processing'
            );

            Log::info('Starting CIBIL report processing', [
                'consumer_id' => $consumer->id,
            ]);

            // Check if document exists
            if (! $consumer->cibil_document || ! Storage::exists($consumer->cibil_document)) {
                throw new Exception('CIBIL report document not found');
            }

            $structuredData = $this->extractorService->extractReportData($consumer->cibil_document);

            $endTime = microtime(true);
            $processingTime = $endTime - $startTime;

            // Update the data field with processed information
            $consumer->update([
                'cibil_parse_data' => $structuredData,
                'cibil_parse_status' => ConsumerCibilReportStatus::COMPLETED,
            ]);

            // Log completion
            CibilProcessingLog::createLog(
                $consumer->id,
                'completed',
                ConsumerCibilReportStatus::COMPLETED->value,
                'CIBIL report processing completed successfully',
                ['processed_data' => $consumer->cibil_parse_data ?? [], 'processing_time' => $processingTime],
            );

            Log::info('CIBIL report processing completed', [
                'consumer_id' => $consumer->id,
                'processing_time' => $processingTime,
            ]);

            Notification::make()
                ->success()
                ->title('CIBIL Report Processed')
                ->body('The CIBIL report has been processed successfully for ' . $consumer->name . '.')
                ->actions([
                    Action::make('View Report')
                        ->url(ConsumerResource::getUrl('report', ['record' => $consumer->id]))
                        ->button()
                        ->markAsRead(),
                ])
                ->sendToDatabase($user)
                ->send();

        } catch (Exception $e) {
            // Update status to failed
            $consumer->update([
                'cibil_parse_status' => ConsumerCibilReportStatus::FAILED,
            ]);

            // Log failure
            CibilProcessingLog::createLog(
                $consumer->id,
                'failed',
                ConsumerCibilReportStatus::FAILED->value,
                'CIBIL report processing failed',
                ['error_type' => get_class($e)],
                $e->getMessage(),
                $e->getTraceAsString(),
                $this->attempts()
            );

            Log::error('CIBIL report processing failed', [
                'consumer_id' => $consumer->id,
                'attempt' => $this->attempts(),
                'max_tries' => $this->tries,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Re-throw to let Laravel handle retry with backoff
            throw $e;
        }
    }

    public function failed(CibilReportUploaded $event, Throwable $exception): void
    {
        $consumer = $event->consumer;

        // Log permanent failure
        CibilProcessingLog::createLog(
            $consumer->id,
            'permanently_failed',
            ConsumerCibilReportStatus::FAILED->value,
            'CIBIL report processing permanently failed after all retries',
            ['error_type' => get_class($exception)],
            $exception->getMessage(),
            $exception->getTraceAsString(),
            $this->attempts()
        );

        Log::error('ProcessCibilReport failed permanently', [
            'consumer_id' => $consumer->id,
            'error' => $exception->getMessage(),
        ]);

        // Update status to failed if not already done
        $consumer->update([
            'cibil_parse_status' => ConsumerCibilReportStatus::FAILED,
        ]);
    }
}
