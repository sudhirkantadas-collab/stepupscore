<?php

namespace App\Listeners;

use App\Enums\ConsumerCibilReportStatus;
use App\Events\CibilReportUploaded;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessCibilReport implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct() {}

    public function handle(CibilReportUploaded $event): void
    {
        $consumer = $event->consumer;

        try {
            // Update status to processing
            $consumer->update([
                'cibil_parse_status' => ConsumerCibilReportStatus::PROCESSING,
            ]);

            Log::info('Starting CIBIL report processing', [
                'consumer_id' => $consumer->id,
            ]);

            // Check if document exists
            if (! $consumer->cibil_document || ! Storage::exists($consumer->cibil_document)) {
                throw new Exception('CIBIL report document not found');
            }

            // Placeholder for processing logic
            $this->processCibilDocument($consumer);

            // Update status to completed
            $consumer->update([
                'cibil_parse_status' => ConsumerCibilReportStatus::COMPLETED,
            ]);

            Log::info('CIBIL report processing completed', [
                'consumer_id' => $consumer->id,
            ]);

        } catch (Exception $e) {
            // Update status to failed
            $consumer->update([
                'cibil_parse_status' => ConsumerCibilReportStatus::FAILED,
            ]);

            Log::error('CIBIL report processing failed', [
                'consumer_id' => $consumer->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Release the job back to the queue for retry
            $this->release(30); // Retry after 30 seconds
        }
    }

    private function processCibilDocument($consumer): void
    {
        // TODO: Add your AI service processing logic here
        // Example structure:
        // 1. Extract text from PDF using OCR/PDF parser
        // 2. Send extracted data to AI service for parsing
        // 3. Process the AI response and extract structured data
        // 4. Generate custom PDF report
        // 5. Update the record with processed data

        $sampleProcessedData = [
            'cibil_score' => rand(300, 900),
            'report_date' => now()->format('Y-m-d'),
            'credit_accounts' => rand(1, 10),
            'enquiries' => rand(0, 5),
            'parsed_at' => now()->toISOString(),
            'processing_version' => '1.0',
            'document_path' => $consumer->cibil_document,
        ];

        // Update the data field with processed information
        $consumer->update([
            'cibil_parse_data' => $sampleProcessedData,
        ]);
    }

    public function failed(CibilReportUploaded $event, Throwable $exception): void
    {
        $consumer = $event->consumer;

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
