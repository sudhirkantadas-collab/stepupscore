@extends('layouts.masterlayout')

@section('content')
  
<style>
    .blog-card h3 {
        font-size: 1.2rem;
        color: #1b1f3b;
    }

    .blog-card ul {
        padding-left: 20px;
        font-size: 0.95rem;
        line-height: 1.6;
    }
</style>
<!-- Hero Section -->
<section style="background-color: #1b1f3b; color: #fff; padding: 60px 20px; text-align: center;">
    <h1 style="font-size: 2.6rem; margin-bottom: 15px;">Step Up Score Blog</h1>
    <p style="font-size: 1.1rem; max-width: 780px; margin: 0 auto;color:white">Your Ultimate Guide to Credit Improvement
        and Financial Wellness. Get expert advice, real stories, and actionable insights tailored to the Indian market.
    </p>
</section>

<!-- Main Container -->
<div
    style="max-width: 1100px; margin: 60px auto; padding: 0 20px; font-family: 'Inter', sans-serif; color: #333; line-height: 1.6;">

    <!-- Introduction -->
    <section style="margin-bottom: 40px;">
        <h2 style="font-size: 1.8rem; color: #1b1f3b;">Welcome to the Step Up Score Blog</h2>
        <p>Whether you're new to credit, recovering from credit challenges, or aiming to maintain a strong credit
            profile, our blogs are crafted to empower you with knowledge and tools for smarter financial decisions.</p>
    </section>

    <!-- Why Follow -->
    <section
        style="background: #f7f9fc; padding: 25px 20px; border-left: 5px solid #1b1f3b; margin-bottom: 50px; border-radius: 8px;">
        <h3 style="margin-top: 0; color: #1b1f3b;">Why Follow Our Blog?</h3>
        <ul style="list-style-type: disc; padding-left: 20px;">
            <li><strong>Expert Advice:</strong> Credit tips from industry experts, tailored for the Indian market.</li>
            <li><strong>Up-to-Date Information:</strong> Stay updated on credit laws, scores, and fintech trends.</li>
            <li><strong>Practical Tips:</strong> Learn real strategies to improve scores, reduce debt, and build wealth.
            </li>
            <li><strong>Community Stories:</strong> Real-life case studies and partner insights.</li>
            <li><strong>Interactive Learning:</strong> FAQs, mythbusters, tutorials — all simplified for you.</li>
        </ul>
    </section>

    <!-- Blog Categories -->
    <!-- Key Blog Categories Section -->
    <!-- Key Blog Categories Section (Card Style with Numbered Points) -->
    <section style="margin-top: 60px; margin-bottom: 60px;">
        <h2 style="font-size: 1.8rem; color: #1b1f3b; margin-bottom: 30px; text-align: center; font-weight: bold;">
            Key Blog Categories for Your Credit Journey
        </h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px;">

            <!-- Card 1 -->
            <div
                style="background-color: #f0f4f8; padding: 25px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
                <h3 style="margin-top: 0; color: #1b1f3b; font-weight: bold;">1. Credit Score Fundamentals</h3>
                <ol style="padding-left: 20px; line-height: 1.6; font-size: 0.95rem;">
                    <li>What Exactly is a Credit Score and How Does it Affect You?</li>
                    <li>Breaking Down Credit Reports: What Do Lenders Really See?</li>
                    <li>The Big Four: CIBIL vs Equifax vs Experian vs CRIF High Mark Explained</li>
                    <li>How Credit Scores Are Calculated: Factors Every Borrower Should Know</li>
                </ol>
            </div>

            <!-- Card 2 -->
            <div
                style="background-color: #f0f4f8; padding: 25px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
                <h3 style="margin-top: 0; color: #1b1f3b; font-weight: bold;">2. Credit Repair & Improvement Strategies
                </h3>
                <ol style="padding-left: 20px; line-height: 1.6; font-size: 0.95rem;">
                    <li>Step-by-Step Guide to Repair Your Credit Score in 30–90 Days</li>
                    <li>How to Dispute Errors on Your Credit Report Effectively</li>
                    <li>Dealing with Overdue Payments, NPAs, and Written-Off Loans</li>
                    <li>Maintaining a Healthy Credit Profile: Do's and Don’ts</li>
                </ol>
            </div>

            <!-- Card 3 -->
            <div
                style="background-color: #f0f4f8; padding: 25px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
                <h3 style="margin-top: 0; color: #1b1f3b; font-weight: bold;">3. Financial Planning & Smart Borrowing
                </h3>
                <ol style="padding-left: 20px; line-height: 1.6; font-size: 0.95rem;">
                    <li>Budgeting Essentials: Managing Your Money to Boost Credit Health</li>
                    <li>Avoiding Common Credit Card and Loan Pitfalls</li>
                    <li>The Link Between Financial Behaviors and Credit Scores</li>
                    <li>How Timely Payments and Credit Utilization Impact Your Score</li>
                </ol>
            </div>

            <!-- Card 4 -->
            <div
                style="background-color: #f0f4f8; padding: 25px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
                <h3 style="margin-top: 0; color: #1b1f3b; font-weight: bold;">4. Loans, Credit Cards & Lending Insights
                </h3>
                <ol style="padding-left: 20px; line-height: 1.6; font-size: 0.95rem;">
                    <li>How Banks Use Your Credit Score to Approve or Deny Loans</li>
                    <li>Choosing the Right Credit Card: Features, Fees & Benefits</li>
                    <li>Understanding Loan Settlements and Restructuring Options</li>
                    <li>Interest Rates: How Your Credit Score Influences What You Pay</li>
                </ol>
            </div>

            <!-- Card 5 -->
            <div
                style="background-color: #f0f4f8; padding: 25px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
                <h3 style="margin-top: 0; color: #1b1f3b; font-weight: bold;">5. FAQs and Mythbusting</h3>
                <ol style="padding-left: 20px; line-height: 1.6; font-size: 0.95rem;">
                    <li>Frequently Asked Questions About Credit Scores and Reports</li>
                    <li>Myths vs Facts: Debunking Credit Score Misconceptions in India</li>
                    <li>What Lenders Don’t Tell You About Credit Reporting</li>
                </ol>
            </div>

            <!-- Card 6 -->
            <div
                style="background-color: #f0f4f8; padding: 25px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
                <h3 style="margin-top: 0; color: #1b1f3b; font-weight: bold;">6. Success Stories and Case Studies</h3>
                <ol style="padding-left: 20px; line-height: 1.6; font-size: 0.95rem;">
                    <li>How I Increased My CIBIL Score by 150 Points in 6 Months</li>
                    <li>Case Study: Repairing Credit After a Loan Default</li>
                    <li>Partner Insights: Proven Tactics That Worked for Our Users</li>
                </ol>
            </div>

        </div>
    </section>



    <!-- Highlighted Guide -->
    <section
        style="background-color: #fff4e6; border-left: 5px solid #ff922b; padding: 30px 25px; border-radius: 10px; margin-top: 60px;">
        <h3 style="color: #d9480f; margin-top: 0;">🔥 How to Improve Your CIBIL Score Quickly in 2025</h3>
        <p>Improving your CIBIL score can open doors to better loan terms and financial opportunities. In this
            step-by-step guide, learn proven tactics to:</p>
        <ul style="list-style-type: disc; padding-left: 20px;">
            <li>Clear overdue dues</li>
            <li>Maintain a low credit utilization ratio</li>
            <li>Correct credit report errors</li>
            <li>Build a positive credit history</li>
        </ul>
        <p>Understand why a score above 700 is critical and how it reflects your creditworthiness to lenders.
            <strong>Start your journey to financial freedom today with Step Up Score.</strong></p>
    </section>
</div>


@endsection