<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PartnerProgramController extends Controller
{
     public function index()
    {
        $modules = [
            "Introduction to Step Up Score and Credit Consulting Services" => [
                "Overview of Step Up Score’s mission, vision, and service offerings",
                "Understanding credit repair consulting vs. lending",
                "Partner roles and responsibilities"
            ],
            "Credit Profile Fundamentals" => [
                "Detailed study of credit reports and key terms (Credit Information Report, DPD, negative items)",
                "How credit scores are generated and interpreted",
                "Common credit issues and their impact"
            ],
            "Client Engagement and Consultation Techniques" => [
                "Effective communication and counseling skills",
                "Analyzing client credit reports and identifying improvement opportunities",
                "Setting realistic expectations about credit repair timelines and outcomes"
            ],
            "Credit Repair Solutions & Recommendations" => [
                "In-depth review of Step Up Score’s consulting services and credit repair strategies",
                "Handling negative items: suits filed, written offs, settlements",
                "Preparing personalized credit improvement plans"
            ],
            "Managing Case Work and Tracking Progress" => [
                "Using the app and portal for case submission and updates",
                "Monitoring client progress and reporting",
                "Addressing issues and escalations"
            ],
            "Compliance, Ethics, and Data Security" => [
                "Privacy policies and confidentiality obligations",
                "Avoiding misrepresentations and guaranteeing no loan promises",
                "Handling payments securely through official channels"
            ],
            "Sales and Growth Strategies" => [
                "Promoting Step Up Score services effectively",
                "Leveraging loyalty programs and commission structures",
                "Building long-term client relationships"
            ],
            "Case Studies and Practical Analysis" => [
                "Real-world case study presentations illustrating credit repair success stories and challenges",
                "Group discussion and problem-solving exercises based on client scenarios",
                "Analysis of factors influencing timelines and outcomes"
            ],
            "Continuous Learning and Certification" => [
                "Assessment tests to measure partner readiness",
                "Certification process and ongoing education resources",
                "Feedback collection and program evaluation"
            ]
        ];

        return view('partner-programe', compact('modules'));
    }
}