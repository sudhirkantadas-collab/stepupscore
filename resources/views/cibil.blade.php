@extends('layouts.masterlayout')

@section('content')
<style>
    .section-title {
        font-weight: bold;
        color: #0d6efd;
        margin-top: 40px;
        margin-bottom: 20px;
    }
    .highlight-box {
        background-color: #f8f9fa;
        border-left: 4px solid #0d6efd;
        padding: 20px;
        border-radius: 5px;
    }
    ul.checklist {
        list-style: none;
        padding-left: 0;
    }

    ul.checklist li::before {
        content: "✔";
        color: #198754;
        margin-right: 10px;
    }

    .page-header {
        background: linear-gradient(135deg, #0d6efd, #6610f2);
        color: white;
        padding: 60px 0;
        text-align: center;
    }

    .page-header h1 {
        font-weight: bold;
        font-size: 2.5rem;
    }
</style>

<div class="page-header">
    <div class="container">
        <h1>About CIBIL</h1>
        <p class="lead mt-3">Understanding India’s Trusted Credit Bureau</p>
    </div>
</div>

<div class="container my-5">

    <!-- Introduction -->
    <div>
        <h2 class="section-title">What is CIBIL?</h2>
        <p><strong>CIBIL</strong>, short for <em>Credit Information Bureau (India) Limited</em>, is India’s oldest and most widely recognized credit bureau. It plays a vital role in India’s lending ecosystem by collecting information from banks and financial institutions about individuals’ borrowing and repayment behavior.</p>
        <p>This information is compiled to create a detailed credit report, which serves as the foundation for determining your <strong>CIBIL Score</strong> — a number between 300 and 900 that reflects your creditworthiness.</p>
    </div>

    <!-- Importance of Score -->
    <div>
        <h2 class="section-title">The Importance of Your CIBIL Score</h2>
        <p>Think of your CIBIL Score as your financial report card. When you apply for loans or a credit card, banks rely heavily on this score to assess whether you are likely to repay on time.</p>
        <p>A higher score, typically above 700, indicates responsible credit behavior and gives you better chances of:</p>
        <ul class="checklist">
            <li>Loan or credit card approval</li>
            <li>Lower interest rates</li>
            <li>Better repayment terms</li>
            <li>Faster processing</li>
        </ul>
    </div>

    <!-- How to Check -->
    <div>
        <h2 class="section-title">How to Check Your CIBIL Score</h2>
        <p>You can check your CIBIL score in several ways:</p>
        <ul class="checklist">
            <li>Through your bank's online portal (if you're a customer)</li>
            <li>Via the official CIBIL website</li>
            <li>Using trusted fintech platforms like <strong>Step Up Score</strong></li>
        </ul>
        <p>Checking your score through these sources is safe and does <strong>not</strong> affect your credit score.</p>
    </div>

    <!-- Inquiries -->
    <div>
        <h2 class="section-title">Understanding Credit Inquiries and Their Impact</h2>
        <div class="highlight-box">
            <p><strong>Soft Inquiry:</strong> When <em>you</em> check your own score — no impact on credit score.</p>
            <p><strong>Hard Inquiry:</strong> When a <em>lender</em> checks your score — may lower your score slightly, especially with multiple checks in a short time.</p>
        </div>
        <p>Limit multiple loan/credit applications to avoid repeated hard inquiries.</p>
    </div>

    <!-- How to Achieve 800 -->
    <div>
        <h2 class="section-title">Achieving the “Magic” CIBIL Score of 800</h2>
        <p>To reach a score of 800 or above, follow these best practices:</p>
        <ul class="checklist">
            <li>Pay all EMIs and credit card bills on time</li>
            <li>Keep credit utilization below 30%</li>
            <li>Maintain long-standing credit accounts</li>
            <li>Avoid too many loan or card applications at once</li>
            <li>Regularly review your report and fix errors</li>
        </ul>
    </div>

    <!-- Benefits -->
    <div>
        <h2 class="section-title">Benefits of a High CIBIL Score</h2>
        <p>A high score (750 or above) gives you an edge in financial dealings:</p>
        <ul class="checklist">
            <li>Lower interest rates</li>
            <li>Higher loan and credit card limits</li>
            <li>Quicker approvals</li>
            <li>Stronger negotiating power with banks</li>
        </ul>
    </div>

    <!-- Regular Monitoring -->
    <div>
        <h2 class="section-title">Why Regular Monitoring Matters</h2>
        <p>Staying on top of your credit health helps you:</p>
        <ul class="checklist">
            <li>Spot report errors and fix them promptly</li>
            <li>Identify signs of identity theft</li>
            <li>Track your improvement journey</li>
            <li>Plan ahead for major financial goals</li>
        </ul>
        <p>Platforms like <strong>Step Up Score</strong> provide smart alerts, detailed insights, and coaching to help you stay on the right path.</p>
    </div>
</div>

@endsection
