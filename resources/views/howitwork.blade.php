@extends('layouts.masterlayout')


@section('content')



<!-- CSS -->
<style>
    .stats-section h2 {
        font-size: 2rem;
    }

    .stat-card {
        background-color: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        transition: transform 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-card .icon {
        color: #ff8c00;
    }

    .stat-card h3 {
        font-size: 2rem;
        margin-bottom: 10px;
    }

    .stat-card p {
        font-weight: 600;
    }

    .stat-card small {
        color: #cfcfcf;
    }

    @media (max-width: 768px) {
        .stat-card h3 {
            font-size: 1.5rem;
        }

        .stats-section h2 {
            font-size: 1.5rem;
        }
    }
    .section-title {
        font-size: 2rem;
        font-weight: bold;
        color: #1e2a5a;
    }

    .divider {
        width: 80px;
        height: 4px;
        background-color: #1e2a5a;
        margin: 0 auto;
        border-radius: 2px;
    }

    .feature-box {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        /* Increased base shadow */
        padding: 30px 20px;
        transition: transform 0.3s, box-shadow 0.3s;
        height: 100%;
    }

    .feature-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
        /* Stronger hover shadow */
    }


    .feature-box .icon {
        font-size: 30px;
        color: #ff8c00;
        margin-bottom: 15px;
    }

    .feature-box h5 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: #1e2a5a;
    }

    .feature-box p {
        font-size: 0.9rem;
        color: #666;
        margin: 0;
    }

    @media (max-width: 576px) {
        .feature-box {
            padding: 20px 15px;
        }
    }
</style>
<section class="hero-about-works d-flex align-items-center text-white">
</section>
<section class="cibil-steps">
    <div class="container">
        <h2 class="section-title">How it works</h2>

        <!-- Step 1 -->
        <div class="step-row">
            <div class="step-img">
                <img src="https://static.vecteezy.com/system/resources/previews/024/218/961/non_2x/credit-score-illustration-with-loan-arrow-gauge-speedometer-indicator-from-poor-to-good-rate-in-flat-cartoon-hand-drawn-templates-vector.jpg"
                    alt="Upload CIBIL Report">
            </div>
            <div class="step-content">
                <div class="step-number">1</div>
                <h3 class="step-title">Upload Your CIBIL Report</h3>
                <p>Start by uploading your CIBIL report. This helps us analyze your current financial standing and
                    credit issues.</p>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="step-row reverse">
            <div class="step-img">
                <img src="https://media.istockphoto.com/id/1311280139/vector/credit-report-document-concept.jpg?s=612x612&w=0&k=20&c=qApSdMiQMGGdITJRw3VMytZ2P2iGOooo5-JnlTecmUA="
                    alt="Convert Report">
            </div>
            <div class="step-content">
                <div class="step-number">2</div>
                <h3 class="step-title">Convert to Step Up score Format</h3>
                <p>Our system auto-converts your report into the Step Up score’s required format with clean, readable
                    data.</p>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="step-row">
            <div class="step-img">
                <img src="https://www.shutterstock.com/image-illustration/credit-score-increasing-bar-graph-260nw-291786590.jpg"
                    alt="Score Increased">
            </div>
            <div class="step-content">
                <div class="step-number">3</div>
                <h3 class="step-title">View Your Improved Score</h3>
                <p>See the final improved CIBIL score after analysis and corrections. Begin your journey to better
                    credit health!</p>
            </div>
        </div>

    </div>
</section>




<section class="cibil-info">
    <div class="container">
        <h2>What is CIBIL Score?</h2>
        <p>
            Your CIBIL score is a <strong>3-digit numeric summary</strong> of your credit history
            and ranges between <strong>300 and 900</strong>. It represents your past credit behaviour
            and depicts how well you have managed credit products, like personal loans, credit cards,
            home loans, etc.
        </p>

        <p>
            <strong>CIBIL</strong> is one of the 4 Credit Information Companies (CICs) or Credit
            Bureaus in India that maintain your credit score and credit report.
        </p>

        <p>
            Credit score, also commonly referred to as "<strong>CIBIL score</strong>" - provided by
            <strong>TransUnion CIBIL</strong>, is primarily a measure of your ability to borrow from
            banks and NBFCs/HFCs.
        </p>

        <p>
            Your credit score is calculated and generated based on your credit information provided
            by the lenders to these credit bureaus. To ensure bureaus have your latest credit
            information, <strong>RBI has mandated all lenders</strong> to report the updated credit
            information to all bureaus every 7 days ( as per latest RBI circular).
        </p>
    </div>
</section>

<section class="stats-section py-5" style="background-color:#1e2a5a; color:white;">
    <div class="container text-center">
        <!-- Heading -->
        <h2 class="fw-bold mb-3">Our Qualified Experts with a Proven Track Record</h2>
        <p class="mb-5 text-light">We have helped customers in Multiple cities all over India. Credit Consultant offers
            services that help you manage your current risk or eliminate it. Our professionals will be there with you
            every step of the way, until we reach success.</p>

        <!-- Stats Cards -->
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="stat-card p-4 h-100">
                    <div class="icon mb-3">
                        <i class="fas fa-briefcase fa-2x"></i>
                    </div>
                    <h3 class="fw-bold">20+</h3>
                    <p class="mb-1 text-light">Years of Experience in Financial Industry</p>
                    <small>Based on your credit, we will recommend the best service.</small>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card p-4 h-100">
                    <div class="icon mb-3">
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                    <h3 class="fw-bold">1000+</h3>
                    <p class="mb-1 text-light">Happy Clients</p>
                    <small>We'll work with you to help you check, challenge, and change your credit score.</small>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card p-4 h-100">
                    <div class="icon mb-3">
                        <i class="fas fa-lightbulb fa-2x"></i>
                    </div>
                    <h3 class="fw-bold">125</h3>
                    <p class="mb-1 text-light">Training Programs</p>
                    <small>We’ve compiled a step-by-step list to help you learn how to improve your credit.</small>
                </div>
            </div>
        </div>
    </div>
</section>





<!--why chosse us section start-->

<section class="why-choose-modern py-5" style="background-color: #f9f9f9;">
    <div class="container text-center">
        <!-- Heading -->
        <h2 class="section-title mb-4">Why Choose Us</h2>
        <div class="divider mb-5"></div>

        <!-- Grid -->
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="feature-box">
                    <i class="fas fa-tags icon"></i>
                    <h5>Lowest Service Charges</h5>
                    <p>As per market trend</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-box">
                    <i class="fas fa-credit-card icon"></i>
                    <h5>Multi Credit Bureau Service</h5>
                    <p>CIBIL, Equifax, Experian, etc.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-box">
                    <i class="fas fa-map-marker-alt icon"></i>
                    <h5>Pan-India Presence</h5>
                    <p>All Over India Brand Presence</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-box">
                    <i class="fas fa-chalkboard-teacher icon"></i>
                    <h5>Training Programs</h5>
                    <p>For Partners, Clients, and Staff</p>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="feature-box">
                    <i class="fas fa-user-check icon"></i>
                    <h5>Dedicated Onboarding</h5>
                    <p>And Care Desk Support</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-box">
                    <i class="fas fa-chart-line icon"></i>
                    <h5>Profit Sharing</h5>
                    <p>Maximum Partner Benefits</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-box">
                    <i class="fas fa-file-alt icon"></i>
                    <h5>Credit Reports</h5>
                    <p>Step Up score Report Services Available</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="feature-box">
                    <i class="fas fa-wallet icon"></i>
                    <h5>Low/No Investment </h5>
                    <p>No investment for channel Partners</p>
                </div>
            </div>
        </div>
    </div>
</section>





@endsection()
