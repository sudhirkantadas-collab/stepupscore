<?php

namespace App\Services\Extractors;

use App\Contracts\CibilReportExtractor;
use Exception;
use Illuminate\Support\Facades\Log;
use Prism\Bedrock\Bedrock;
use Prism\Bedrock\Enums\BedrockSchema;
use Prism\Prism\Prism;
use Prism\Prism\ValueObjects\Media\Document;

class CibilReportExtractorBedrock extends BaseCibilReportExtractor implements CibilReportExtractor
{
    protected function getDefaultModel(): string
    {
        return config('prism.providers.bedrock.model', 'eu.amazon.nova-pro-v1:0');
    }

    protected function extractBasicInformation(string $pdfFilePath): ?array
    {
        try {
            $schema = $this->buildBasicInfoSchema();

            $response = Prism::structured()
                ->using(Bedrock::KEY, $this->model)
                ->withProviderOptions(['apiSchema' => BedrockSchema::Converse])
                ->withSystemPrompt(view('prompts.cibil-extract-basic-info'))
                ->withSchema($schema)
                ->withPrompt(
                    'Please analyze this attached CIBIL report PDF and extract ONLY the basic information (personal details, report metadata) according to the system instructions.',
                    [Document::fromLocalPath(
                        path: $pdfFilePath,
                        title: 'CIBILReport'
                    )]
                )
                ->withClientOptions([
                    'timeout' => self::TIMEOUT_SECONDS,
                ])
                ->asStructured();

            return $response->structured;
        } catch (Exception $e) {
            Log::error('Basic information extraction failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }

    protected function extractAccountsList(string $pdfFilePath): ?array
    {
        try {
            $schema = $this->buildAccountsSchema();

            $response = Prism::structured()
                ->using(Bedrock::KEY, $this->model)
                ->withProviderOptions(['apiSchema' => BedrockSchema::Converse])
                ->withMaxTokens(self::MAX_TOKENS_ACCOUNTS)
                ->withSystemPrompt(view('prompts.cibil-extract-all-accounts'))
                ->withSchema($schema)
                ->withPrompt(
                    'Please analyze the attached CIBIL report PDF and extract ALL account details. Look for all credit accounts, loans, credit cards, and other financial accounts mentioned in the document. Return all accounts as a JSON array with complete details for each account.',
                    [Document::fromLocalPath(
                        path: $pdfFilePath,
                        title: 'CIBILReport'
                    )]
                )
                ->withClientOptions([
                    'timeout' => self::TIMEOUT_SECONDS,
                ])
                ->asStructured();

            return $response->structured;
        } catch (Exception $e) {
            Log::error('Accounts list extraction failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }
}
