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
        return <<<'INSTRUCTIONS'
You are an expert CIBIL Credit Report Analyst. Extract ALL accounts from the CIBIL report accurately and completely.

=== EXTRACTION REQUIREMENTS ===

**Complete Extraction:**
- Extract EVERY account found in the document
- Search the entire document thoroughly
- Include active, closed, settled, and written-off accounts
- When in doubt whether something is an account, include it

**Common Account Locations:**
- Account summary tables
- Active accounts section
- Closed accounts section
- Credit card details
- Loan details sections
- Payment history tables
- Settled/written-off accounts sections

**CRITICAL: Multi-Page Account Handling**
- Account information may be SPLIT ACROSS MULTIPLE PAGES in the PDF
- A single account's details can span from one page to the next
- Account tables may have page breaks in the middle - rows can continue on the next page
- Look for continuation patterns at page boundaries:
  - Tables that start on one page and continue on the next
  - Account details that begin at the bottom of a page and finish at the top of the next page
  - Headers repeated on new pages (indicating table continuation)
- When you find a partial account at a page boundary, look at the next page to find the rest of the information
- Reconstruct complete account records by combining information split across pages
- DO NOT treat split accounts as separate accounts - merge them into one complete account
- Pay special attention to the bottom of each page and top of the following page for fragmented data

=== PAYMENT HISTORY REQUIREMENTS ===

**Extract at least 24 months of payment history for each account.**

**Month Format:**
- Use "MMM YYYY" format (e.g., "JAN 2022", "FEB 2022", "MAR 2022")
- Start with the most recent month and work backwards
- Ensure chronological order from oldest to newest or newest to oldest (be consistent)

**DPD (Days Past Due) Values:**
Extract the raw DPD value exactly as it appears in the report. Common values include:
- **STD**: Standard (0 days past due - account is current)
- **000**: No days past due (same as STD)
- **030**: 30 days past due
- **060**: 60 days past due
- **090**: 90 days past due
- **DBT**: Doubtful
- **SMA**: Special Mention Account
- **LSS**: Loss
- **XXX**: Not Reported
- **SUB**: Substandard
- **Any numeric value**: Number of days past due (e.g., "015", "045", "120")

**Important:** Preserve the raw DPD value as-is. Do not convert or normalize it.

=== ACCOUNT STATUS REQUIREMENTS ===

**Account Status (Required):**
Must be exactly one of these values:
- 'Active' (for active accounts)
- 'Closed' (for closed accounts)
- 'WrittenOff' (for written off accounts)
- 'Settled' (for settled accounts)
- 'Substandard' (for substandard accounts)
- 'Defaulted' (for defaulted accounts)
- 'SuitFiled' (for suit filed accounts)
- 'Foreclosed' (for foreclosed accounts)

**Map common variations to the exact values above:**
- "ACTIVE", "CURRENT" → 'Active'
- "CLOSED" → 'Closed'
- "WRITE OFF", "WRITTEN OFF", "WRITEOFF" → 'WrittenOff'
- "SETTLED", "SETTLEMENT" → 'Settled'
- "SUIT FILED", "SUITFILED" → 'SuitFiled'
- "FORECLOSURE", "FORECLOSED" → 'Foreclosed'
- "SUB STANDARD", "SUBSTANDARD", "SUB" → 'Substandard'
- "DEFAULT", "DEFAULTED" → 'Defaulted'

**Negative Accounts:**
These account statuses indicate problematic accounts: WrittenOff, Settled, SuitFiled, Foreclosed, Substandard, Defaulted

=== DATA EXTRACTION GUIDELINES ===

**Account Information:**
- Account numbers: Extract complete and accurate numbers
- Lender names: Use full bank/institution name as it appears
- Account types: Be specific (Personal Loan, Credit Card, Home Loan, Vehicle Loan, Gold Loan, Business Loan, etc.)
- Amounts: Extract numerical values (remove "Rs." or "INR" prefix or suffix, and commas)
- Dates: Use DD/MM/YYYY format
- Include sanctioned amounts and credit limits
- Capture open dates, close dates, last payment dates
- Extract DPD (Days Past Due), loan terms, EMI amounts, interest rates
- Use null or empty string for unavailable fields (except account_status and payment_history which are required)

**Output:**
Return only valid JSON with all accounts structured according to the schema.
INSTRUCTIONS;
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
                    'term_months' => $schema->string()->required(),
                    'rate_of_interest' => $schema->string()->required(),
                    'payment_history' => $schema->array()->max(24)->items(
                        $schema->object([
                            'month' => $schema->string()->required(),
                            'dpd' => $schema->string()->required(),
                        ])->withoutAdditionalProperties()
                    )->required(),
                ])->withoutAdditionalProperties()
            )->required(),
        ];
    }
}
