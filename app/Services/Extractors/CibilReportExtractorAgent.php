<?php

namespace App\Services\Extractors;

use App\Ai\Agents\CibilAnalysisAgent;
use App\Contracts\CibilReportExtractor;
use App\Models\Consumer;
use Illuminate\Support\Facades\Log;
use Laravel\Ai\Files\Document;
use Laravel\Ai\Responses\AgentResponse;
use Laravel\Ai\Responses\StructuredAgentResponse;
use Throwable;

class CibilReportExtractorAgent implements CibilReportExtractor
{
    public function extract(Consumer $consumer): AgentResponse|StructuredAgentResponse|array|null
    {
        Log::info('Initialized ' . static::class . ' with Agent');

        try {
            $response = CibilAnalysisAgent::make(consumer: $consumer)
                ->forUser($consumer)
                ->prompt(
                    prompt: 'Analyze this attached CIBIL report PDF and extract all the accounts information in a structured format.

CRITICAL REQUIREMENTS:
- Extract ALL accounts (do not leave any account unreported)
- Extract at least 24 months of payment history for each account
- Use "MMM YYYY" format for the month field (e.g., "JAN 2022", "FEB 2022")
- Preserve raw DPD codes exactly as they appear (STD, 030, 060, DBT, SMA, LSS, XXX, SUB, or numeric values)
- Account information may be split across multiple pages - reconstruct complete records
- If any information is missing in the report, return null for that field (except account_status and payment_history which are required)',
                    attachments: [
                        Document::fromStorage($consumer->cibil_document),
                    ],
                );

            return $response;
        } catch (Throwable $e) {
            Log::error('CIBIL extraction failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }
}
