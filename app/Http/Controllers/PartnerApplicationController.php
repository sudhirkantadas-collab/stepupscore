<?php

namespace App\Http\Controllers;

use App\Models\PartnerApplication;
use Illuminate\Http\Request;

class PartnerApplicationController extends Controller
{
     public function store(Request $request)
    {
        // Validation
        $request->validate([
            'mobile' => 'required|digits:10',
            'email' => 'required|email',
            'pan_file' => 'nullable|mimes:jpg,png,pdf',
            'aadhaar_file' => 'nullable|mimes:jpg,png,pdf',
            'photo' => 'nullable|image',
        ]);

        $data = $request->all();

        // File uploads
        if ($request->hasFile('pan_file')) {
            $data['pan_file'] = $request->file('pan_file')->store('pan', 'public');
        }

        if ($request->hasFile('aadhaar_file')) {
            $data['aadhaar_file'] = $request->file('aadhaar_file')->store('aadhaar', 'public');
        }

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        // Save to DB
        PartnerApplication::create($data);

        return back()->with('success', 'Application submitted successfully!');
    }
}
