<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = [
            "What is a credit score?" => "A credit score is a number that predicts your creditworthiness based on your credit history, including your payment behavior, debt levels, and credit accounts.",

            "Why is my credit score important?" => "Lenders use credit scores to decide whether to approve loans or credit cards and to set terms like interest rates. A higher score generally means better borrowing options and faster approvals.",

            "How is a credit score calculated?" => "It factors in payment history (35%), credit utilization (30%), length of credit history (15%), types of credit (10%), and new credit inquiries (10%).",

            "What is CIBIL?" => "CIBIL (Credit Information Bureau (India) Limited) is one of India's major credit information bureaus that collects and maintains credit data of borrowers. It generates a credit score ranging from 300 to 900 based on your credit history.",

            "What is the importance of CIBIL?" => "CIBIL score is widely used by banks and lenders in India to assess credit risk. A good CIBIL score (usually 700 and above) increases your chances of loan and credit card approvals with favorable terms.",

            "Why should I maintain my score above 700 with a good track record?" => "A score above 700 signals responsible credit behavior, making lenders more willing to offer loans quickly, at lower interest rates, and with better terms.",

            "How many major credit bureaus exist in India and what are they?" => "India has four major credit bureaus: TransUnion CIBIL, Equifax India, Experian India, and CRIF High Mark.",

            "Why do credit scores differ between bureaus?" => "Each bureau collects data from different lenders and updates reports independently. Scoring models and data coverage vary, causing score differences.",

            "Which credit bureau do Indian banks use more?" => "TransUnion CIBIL is the most widely used by Indian banks, though other bureaus are increasingly utilized in different lending sectors.",

            "Should I check my credit reports from all bureaus?" => "Yes. Checking reports from all four ensures comprehensive credit health monitoring and helps identify discrepancies early.",

            "What are OD, written off, settled accounts, and NPA?" => "<ul>
                <li><strong>OD (Overdue):</strong> Payments not made by the due date.</li>
                <li><strong>Written off:</strong> Debt considered unlikely to be collected and removed from books.</li>
                <li><strong>Settled:</strong> Debt partially paid off with lender agreement.</li>
                <li><strong>NPA (Non-Performing Asset):</strong> Loan overdue more than 90 days, considered default.</li>
                </ul>",

            "What is the impact of having OD, written off, settled accounts, or NPA on getting a loan?" => "These negative items reduce your creditworthiness and significantly lower your chances of loan approval.",

            "How can my credit be repaired if I have these negative items?" => "Credit repair involves timely payments, addressing outstanding dues, negotiating with lenders, and following personalized strategies to improve credit profile over time.",

            "Is it necessary to fully pay the amounts shown in OD/NPA/settled accounts?" => "Paying those amounts improves your credit health, but some settlements may be partial. Complete payoff is usually advised but alternate arrangements can be discussed with lenders.",

            "Are there alternate ways to close OD/NPA accounts without paying full amount?" => "Sometimes, negotiated settlements or restructuring options exist, but these depend on lender policies and may affect credit rating differently.",

            "After payment, how long does it take for the account status to change on credit reports?" => "Updates typically take 30–45 days after payment to reflect in credit bureau records, but timing can vary.",
            
            "What happens if I miss payments?" => "Missed payments (30+ days overdue) have a severe negative impact on your credit score.",
            
            "Can I fix errors on my credit report?" => "Yes. You can dispute inaccuracies with credit bureaus to get them corrected or removed.",
            
            "Should I close old credit accounts?" => "No, keeping old accounts open helps lengthen credit history, which benefits your score.",
            
            "Will improving my credit score guarantee a loan?" => "No. While a better score improves your chances, final approval depends on lender criteria and other factors.",
            
            "How does Step Up Score help with credit improvement?" => "Step Up Score provides credit report analysis, personalized coaching, dispute management and credit-building recommendations to help clients improve their credit profiles effectively."
        ];

        return view('faq', compact('faqs'));
    }
}