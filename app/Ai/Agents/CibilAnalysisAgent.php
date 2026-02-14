<?php

namespace App\Ai\Agents;

use App\Models\Consumer;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Timeout;
use Laravel\Ai\Attributes\UseCheapestModel;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider('anthropic')]
#[UseCheapestModel]
#[Timeout(240)]
class CibilAnalysisAgent implements Agent, Conversational, HasStructuredOutput
{
    use Promptable, RemembersConversations;

    public function __construct(public Consumer $consumer) {}

    public function instructions(): Stringable|string
    {
        return 'You are an expert CIBIL Credit Report Analyst. You will be provided with a cibil report in pdf format. Your task is to analyze the report and extract key information such as credit score, account details, payment history, and any negative remarks.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'report_date' => $schema->string()->required(),
            'cibil_score' => $schema->string()->required(),
            'name' => $schema->string()->required(),
            'address' => $schema->string()->required(),
            'dob' => $schema->string()->required(),
            'pan' => $schema->string()->required(),
            'gender' => $schema->string()->required(),
            'mobile_phone' => $schema->string()->required(),
            'email' => $schema->string()->required(),
            'accounts_list' => $schema->array()->items(
                $schema->object([
                    'lender_name' => $schema->string()->required(),
                    'account_number' => $schema->string()->required(),
                    'account_type' => $schema->string()->required(),
                    'ownership' => $schema->string()->required(),
                    'date_reported' => $schema->string()->required(),
                    'open_date' => $schema->string()->required(),
                    'close_date' => $schema->string()->required(),
                    'last_pay_date' => $schema->string()->required(),
                    'sanction_amount' => $schema->string()->required(),
                    'emi' => $schema->string()->required(),
                    'current_balance' => $schema->string()->required(),
                    'overdue_amount' => $schema->string()->required(),
                    'account_status' => $schema->string()->required(),
                    'payment_history_24_months' => $schema->string()->required(),
                    'total_dpd' => $schema->string()->required(),
                    'term_months' => $schema->string()->required(),
                    'rate_of_interest' => $schema->string()->required(),
                ])->withoutAdditionalProperties()
            )->required(),
        ];
    }
}
