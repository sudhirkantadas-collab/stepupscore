<?php

namespace App\Http\Controllers;

use App\Models\CreditSubmission;
use Illuminate\Http\Request;

class CreditSubmissionController extends Controller
{
    public function store(Request $request)
    {
        $hasPdf = $request->hasFile('report');

        $validated = $request->validate([
            // Required only if NO pdf uploaded
            'name'                  => ($hasPdf ? 'nullable' : 'required') . '|string|max:255',
            'date_of_birth'         => 'nullable|date|before:today',
            'pan_number'            => ($hasPdf ? 'nullable' : 'required') . '|string|max:10|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'mobile'                => ($hasPdf ? 'nullable' : 'required') . '|digits:10|regex:/^[6-9][0-9]{9}$/',
            'email'                 => ($hasPdf ? 'nullable' : 'required') . '|email|max:255',
            'address'               => ($hasPdf ? 'nullable' : 'required') . '|string|max:500',

            // Proposer for manual section
            'proposer_type'         => 'nullable|in:phone,email,nr',
            'proposer_value'        => 'nullable|string|max:255',

            // PDF — required only if manual fields are empty
            'report'                => ($hasPdf ? 'nullable' : 'nullable') . '|file|mimes:pdf|max:5120',

            // Proposer for pdf section
            'report_proposer_type'  => 'nullable|in:phone,email,nr',
            'report_proposer_value' => 'nullable|string|max:255',

            'consent'               => 'accepted',
        ]);

        // Extra check: at least one side must be filled
        $hasManual = filled($request->name) || filled($request->pan_number) || filled($request->mobile);

        if (!$hasPdf && !$hasManual) {
            return back()
                ->withInput()
                ->withErrors(['form' => 'Please either fill in your details above OR upload a CIBIL report PDF.']);
        }

        $reportPath = null;
        if ($hasPdf) {
            $reportPath = $request->file('report')->store('cibil-reports', 'public');
        }

        CreditSubmission::create([
            'name'                  => $request->name ?? null,
            'date_of_birth'         => $request->date_of_birth ?? null,
            'pan_number'            => $request->pan_number ? strtoupper($request->pan_number) : null,
            'mobile'                => $request->mobile ?? null,
            'email'                 => $request->email ?? null,
            'address'               => $request->address ?? null,
            'proposer_type'         => $request->proposer_type ?? null,
            'proposer_value'        => $request->proposer_value ?? null,
            'report_path'           => $reportPath,
            'report_proposer_type'  => $request->report_proposer_type ?? null,
            'report_proposer_value' => $request->report_proposer_value ?? null,
            'consent'               => true,
            'status'                => 'pending',
        ]);

        return back()->with('success', 'Your details have been submitted successfully! Our team will contact you shortly.');
    }
}