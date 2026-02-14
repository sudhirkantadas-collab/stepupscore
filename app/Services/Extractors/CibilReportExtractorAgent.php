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
                    prompt: 'Analyze this attached CIBIL report PDF and extract all the accounts information in a structured format. Do not leave any account unreported. If any information is missing in the report, return null for that field.',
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
