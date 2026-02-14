<?php

namespace App\Services\Extractors;

use App\Contracts\CibilReportExtractor;
use Exception;
use Illuminate\Support\Facades\Log;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Prism;
use Prism\Prism\ValueObjects\Media\Document;
use Prism\Prism\ValueObjects\Messages\SystemMessage;
use Prism\Prism\ValueObjects\Messages\UserMessage;

class CibilReportExtractorOpenAi extends BaseCibilReportExtractor implements CibilReportExtractor
{
    protected function getDefaultModel(): string
    {
        return config('prism.providers.openai.model', 'gpt-4o');
    }

    protected function extractBasicInformation(string $pdfFilePath): ?array
    {
        try {
            $schema = $this->buildBasicInfoSchema();

            $response = (new Prism)->structured()
                ->using(Provider::OpenAI, $this->model)
                ->withSystemPrompt(
                    (new SystemMessage(
                        content: view('prompts.cibil-extract-basic-info')->render()
                    ))
                )
                ->withSchema($schema)
                ->withMessages([
                    (new UserMessage(
                        content: 'Please analyze this attached CIBIL report PDF and extract ONLY the basic information (personal details, report metadata) according to the system instructions.',
                        additionalContent: [
                            Document::fromLocalPath(
                                path: $pdfFilePath,
                                title: 'CIBILReport'
                            ),
                        ]
                    )),
                ])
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

            $response = (new Prism)->structured()
                ->using(Provider::OpenAI, $this->model)
                ->withMaxTokens(self::MAX_TOKENS_ACCOUNTS)
                ->withSystemPrompt(
                    (new SystemMessage(
                        content: view('prompts.cibil-extract-all-accounts')->render()
                    ))
                )
                ->withSchema($schema)
                ->withMessages([
                    (new UserMessage(
                        content: 'Please analyze the attached CIBIL report PDF and extract ALL account details. Look for all credit accounts, loans, credit cards, and other financial accounts mentioned in the document. Return all accounts as a JSON array with complete details for each account.',
                        additionalContent: [
                            Document::fromLocalPath(
                                path: $pdfFilePath,
                                title: 'CIBILReport'
                            ),
                        ]
                    )),
                ])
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
