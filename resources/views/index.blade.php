@extends('layouts.masterlayout')

@section('content')
    <style>
        .card-img-top {
            height: 220px;
            object-fit: cover;
        }

        .btn-outline-primary {
            border-color: #00c9a7;
            color: #00c9a7;
            font-weight: 500;
        }

        .btn-outline-primary:hover {
            background-color: #00c9a7;
            color: #fff;
        }

        .credit-improvement .step-box {
            background: #f9f9f9;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .credit-improvement .step-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .credit-improvement .step-number {
            background: #00c9a7;
            color: #fff;
            font-size: 28px;
            font-weight: bold;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .credit-improvement ul {
            padding-left: 18px;
        }

        .step-img {
            transition: transform 0.3s ease;
        }

        .step-img:hover {
            transform: scale(1.05);
        }

        .how-it-works .how-step {
            background: #ffffff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 5px solid #00c9a7;
        }

        .how-it-works .how-step:hover {
            transform: translateY(-5px);
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
        }

        .how-it-works .step-number {
            background: #00c9a7;
            color: #fff;
            font-size: 20px;
            font-weight: bold;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-bottom: 10px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
        }

        .how-it-works h4 {
            margin-bottom: 8px;
            color: #333;
        }

        .how-it-works p {
            margin-bottom: 0;
            color: #555;
        }


        .scroll-wrapper {
            overflow: hidden;
            white-space: nowrap;
            position: relative;
            width: 100%;
        }

        .youtube-section {
            display: inline-flex;
            gap: 1rem;
            padding: 1rem;
            animation: scroll 30s linear infinite;
        }

        .video-card {
            flex: 0 0 auto;
            width: 300px;
            background: #1a1a1a;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
            position: relative;
        }

        .video-card a {
            display: block;
            text-decoration: none;
            color: white;
            position: relative;
        }

        .video-card img {
            width: 100%;
            /*display: block;*/
        }

        /*.video-card-title {*/
        /*  padding: 0.5rem;*/
        /*  font-size: 0.9rem;*/
        /*}*/
        .video-card:hover {
            transform: scale(1.05);
        }

        /* Centered YouTube Play Button */



        /* Keyframes for smooth infinite scroll */
        @keyframes scroll {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        .why-choose-us .choose-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
        }

        .why-choose-us .choose-card:hover {
            transform: translateY(-6px);
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.1);
        }

        .why-choose-us i {
            display: inline-block;
            background: #f5f5f5;
            border-radius: 50%;
            padding: 15px;
        }
    
       .proposer-section{
        display:flex;
        align-items:center;
        gap:20px;
        margin-top:15px;
         }

     .proposer-label{
        min-width:100px;
         font-weight:bold;
       }

       .checkbox-group{
        display:flex;
        gap:20px;
        flex-wrap:wrap;
     }

      .checkbox-group label{
        display:flex;
        align-items:center;
        gap:5px;
     }
     .consent-checkbox {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 15px;
}

.consent-checkbox input[type="checkbox"] {
    margin-top: 5px;
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.consent-checkbox p {
    margin: 0;
    font-size: 14px;
    line-height: 1.7;
    color: #555;
    text-align: justify;
}

.terms-link {
    color: #00c9a7;
    font-weight: 600;
    text-decoration: none;
}

.terms-link:hover {
    text-decoration: underline;
}
</style>
    <section class="custom-banner">
        <div class="custom-banner-container">

            <!-- Left Content -->
            <div class="custom-banner-text">
                <h1>India’s 1st Instant Personalized Credit Plan</h1>
                <p>
                    Get your <strong>PDF Report</strong> for CIBIL repair and score improvement.
                    Track your financial health with confidence and improve your loan eligibility.
                </p>
                <ul class="features">
                    <li>✔ Free CIBIL Score Check</li>
                    <li>✔ Secure & Confidential</li>
                    <li>✔ Personalized Guidance</li>
                </ul>
                <!--<img src="https://www.cibil.com/blog/can-you-bounce-back-from-a-low-cibil-score/_jcr_content/teaserImage.coreimg.jpeg/1671208802879/bounce-from-low-cibil-myths.jpeg" class="img1" alt="">-->
            </div>

            <!-- Right Form -->
            <div class="custom-banner-form">
                <h2>Submit Your Details</h2>
              {{-- Replace your existing <form> block with this --}}

@if(session('success'))
    <div class="alert alert-success" style="background:#d4edda; color:#155724; padding:12px 18px; border-radius:8px; margin-bottom:15px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger" style="background:#f8d7da; color:#721c24; padding:12px 18px; border-radius:8px; margin-bottom:15px;">
        <ul style="margin:0; padding-left:18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('credit.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-row">
        <div class="form-group">
            <input type="text" id="name" name="name"  placeholder="Name"
                value="{{ old('name') }}">
        </div>

        <div class="form-group">
            <input type="text" name="date_of_birth" placeholder="Date of Birth"
                value="{{ old('date_of_birth') }}"
                onfocus="this.type='date'"
                onblur="if(!this.value)this.type='text'">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <input type="text" id="pan" name="pan_number" placeholder="PAN Number"
                value="{{ old('pan_number') }}" style="text-transform:uppercase">
        </div>

        <div class="form-group">
            <input type="tel" id="mobile" name="mobile" placeholder="Phone Number" 
                pattern="[6-9][0-9]{9}" maxlength="10" inputmode="numeric"
                value="{{ old('mobile') }}">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <input type="email" id="email" name="email"  placeholder="Mail id"
                value="{{ old('email') }}">
        </div>

        <div class="form-group">
            <input type="text" id="address" name="address"  placeholder="Address Details"
                value="{{ old('address') }}">
        </div>
    </div>

    {{-- Proposer Section (Manual Entry) --}}
    <div class="form-row proposer-section">
        <label class="proposer-label">Proposer</label>
        <div class="checkbox-group">
            <label>
                <input type="checkbox" id="phoneCheck" name="proposer_type" value="phone"
                    {{ old('proposer_type') === 'phone' ? 'checked' : '' }}> Phone Number
            </label>
            <label>
                <input type="checkbox" id="emailCheck" name="proposer_type" value="email"
                    {{ old('proposer_type') === 'email' ? 'checked' : '' }}> Mail ID
            </label>
            <label>
                <input type="checkbox" id="nrCheck" name="proposer_type" value="nr"
                    {{ old('proposer_type') === 'nr' ? 'checked' : '' }}> NR
            </label>
        </div>
    </div>

    <div class="form-row" id="dynamicField"
        style="display:{{ in_array(old('proposer_type'), ['phone','email']) ? 'block' : 'none' }};">
        <div class="form-group" style="width:100%;">
            <input type="text" id="dynamicInput" name="proposer_value"
                placeholder="{{ old('proposer_type') === 'email' ? 'Enter Mail ID' : 'Enter Phone Number' }}"
                value="{{ old('proposer_value') }}">
        </div>
    </div>

    <h3 class="text-center mt-3 mb-3">OR</h3>

    <div class="form-row">
        <div class="form-group">
            <input type="file" id="report" name="report" accept=".pdf">
            <small>(Upload TU CIBIL Report Only)</small>
        </div>
    </div>

    {{-- Bottom Proposer Section (for file upload) --}}
    <div class="form-row proposer-section">
        <label class="proposer-label">Proposer</label>
        <div class="checkbox-group">
            <label>
                <input type="checkbox" id="bottomPhoneCheck" name="report_proposer_type" value="phone"
                    {{ old('report_proposer_type') === 'phone' ? 'checked' : '' }}> Phone Number
            </label>
            <label>
                <input type="checkbox" id="bottomEmailCheck" name="report_proposer_type" value="email"
                    {{ old('report_proposer_type') === 'email' ? 'checked' : '' }}> Mail ID
            </label>
            <label>
                <input type="checkbox" id="bottomNrCheck" name="report_proposer_type" value="nr"
                    {{ old('report_proposer_type') === 'nr' ? 'checked' : '' }}> NR
            </label>
        </div>
    </div>

    <div class="form-row" id="bottomDynamicField"
        style="display:{{ in_array(old('report_proposer_type'), ['phone','email']) ? 'block' : 'none' }};">
        <div class="form-group" style="width:100%;">
            <input type="text" id="bottomDynamicInput" name="report_proposer_value"
                placeholder="{{ old('report_proposer_type') === 'email' ? 'Enter Mail ID' : 'Enter Phone Number' }}"
                value="{{ old('report_proposer_value') }}">
        </div>
    </div>

         <!-- Consent Note -->
       <div class="consent-checkbox">
    <input type="checkbox" name="consent" id="consent" required>

    <p>
        You hereby consent to <strong>StepUp Score</strong> being appointed as your authorised
        representative to receive your Credit Information from CIBIL for the purpose of Credit Risk
        Assessment. You hereby agree to the
        <a href="terms1.php" class="terms-link">Terms & Conditions</a>.
    </p>
</div>
    <button type="submit" class="custom-btn">SUBMIT</button>
</form>




       
            </div>
        </div>

    </section>









    <!--main-banner end-->

    <!--  MUSIC PLAYER -->
    <section class="about-section py-5">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Side Content -->
                <div class="col-lg-6">
                    <span class="text-uppercase text-danger fw-bold fs-5">|| About Company ||</span>
                    <h2 class="mt-3 mb-4">Improve credit score to fulfill your dreams</h2>
                    <p class="mb-3">
                        <!--<strong>We’re in this business since 2001 and we provide the best services.</strong>-->
                    </p>
                    <p class="mb-4">
                        STEP UP SCORE is a team of ex-bankers with 20+ years of combined banking experience. We started this
                        company to make credit simple—giving customers clear knowledge of their credit profile, fixing bad
                        credit, and instantly identifying issues in credit reports so they can become future-ready for loans
                        and credit cards.
                    </p>



                    <a href="aboutus.php" class="btn btn-danger btn-lg">Discover More</a>
                </div>

                <!-- Right Side Image -->
                <div class="col-lg-6 text-center position-relative">
                    <div class="position-relative d-inline-block">
                        <img src="	https://thegenius.co/html/finlon_new1/assets/images/resources/about-4-1.png"
                            alt="About Image" class="img-fluid rounded shadow">
                        <div class="badge bg-danger text-white position-absolute"
                            style="bottom:-15px; left:10px; padding:10px 15px; font-size: 1rem;">
                            <strong>20+</strong> Years Experience
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--Munote-music-player end-->
    <!--section start-->
    <section class="services-section py-5">
        <div class="container">

            <!-- Section Heading -->
            <div class="text-center mb-4">
                <h2 class="fw-bold">
                    Know Your <span class="text-sucess">Credit Score & Improve It</span>
                </h2>
                <p class="text-muted">
                    (Site under development- Currently Manual report generation and TALK TO EXPERT for further assistance
                    except CIBIL PERSONAL).
                </p>

                <!-- Filter Buttons -->
                <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                    <!--<button class="btn btn-outline-primary rounded-pill px-3 py-1">CIBIL PERSONAL</button>-->
                    <button class="btn btn-outline-primary rounded-pill px-3 py-1">CIBIL MSME</button>
                    <button class="btn btn-outline-primary rounded-pill px-3 py-1">EQUIFAX PERSONAL</button>
                    <button class="btn btn-outline-primary rounded-pill px-3 py-1">EQUIFAX MSME</button>
                    <button class="btn btn-outline-primary rounded-pill px-3 py-1">EXPERIAN PERSONAL</button>
                    <button class="btn btn-outline-primary rounded-pill px-3 py-1">EXPERIAN MSME</button>
                    <button class="btn btn-outline-primary rounded-pill px-3 py-1">CRIF HIGHMARK PERSONAL</button>
                    <button class="btn btn-outline-primary rounded-pill px-3 py-1">CRIF HIGHMARK MEME</button>

                </div>
            </div>

            <!-- Services Row -->
            <div class="row mt-4 text-center">
                <!-- Card 1 -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="https://credithelpindia.com/sites/default/files/commercial_credit_report_01.webp"
                            class="card-img-top rounded-top" alt="Auto Car Loan">
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">Check Score</h5>
                            <p class="text-muted small">
                                Check your CIBIL credit score instantly and understand your credit health to improve loan
                                and credit card eligibility.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="req/1.jpeg" class="card-img-top rounded-top" alt="Wedding Loan">
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">Score Alert</h5>
                            <p class="text-muted small">
                                Get timely alerts on changes in your credit score and stay informed about your credit
                                profile at all times.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="https://www.idfcfirstbank.com/content/dam/idfcfirstbank/images/blog/finance/what-is-cibil-score-717x404.jpg"
                            class="card-img-top rounded-top" alt="Property Loan">
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">Credit Score</h5>
                            <p class="text-muted small">
                                Understand your credit score and factors affecting it to improve your financial credibility
                                and borrowing power.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!--end section-->
    <!-- new section -->
    <section class="credit-improvement py-5">
        <div class="container">
            <!-- Section Heading -->
            <div class="text-center mb-5">
                <h2 class="fw-bold fs-3">How do our <span style="color:#00c9a7;">Credit Improvement Services</span> Work?
                </h2>
                <p class="text-muted fs-5">Step-by-step process to build a healthy credit profile.</p>
            </div>

            <!-- Step 1 -->
            <div class="step-box row align-items-center mb-5 p-4 rounded shadow">
                <div class="col-md-5 text-center">
                    <img src="https://credithelpindia.com/sites/default/files/analysis-01.png"
                        alt="Credit Report Analysis" class="img-fluid rounded step-img">
                </div>
                <div class="col-md-7">
                    <div class="step-number">1</div>
                    <h4 class="fw-bold text-primary mt-3">We Analyse Your Credit Report</h4>
                    <p>Whatever be your credit concerns, our Credit Report analysis assists you with brilliant and informed
                        choices about credit and helps you check your free credit score online.</p>
                    <ul>
                        <li>Learn what needs to be done to improve credit score</li>
                        <li>Learn how to increase credit score fast</li>
                        <li>Learn how to get credit score benefits</li>
                        <li>Learn how to improve credit score after default</li>
                        <li>Learn how to get your free credit report</li>
                    </ul>
                    <p>Our credit experts will make you understand how to improve your credit profile and score after
                        default.</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="step-box row align-items-center mb-5 p-4 rounded shadow flex-md-row-reverse">
                <div class="col-md-6 text-center">
                    <img src="https://credithelpindia.com/sites/default/files/resolution.png" alt="Resolve Credit Issues"
                        class="img-fluid rounded step-img">
                </div>
                <div class="col-md-6">
                    <div class="step-number">2</div>
                    <h4 class="fw-bold text-primary mt-3">We Resolve Issues That Affect Your Credit Score</h4>
                    <p>A dedicated credit expert works closely with you to resolve all inaccuracies in your credit report,
                        which can lower your score and affect your ability to qualify for loans or credit cards.</p>
                    <p>We help dispute:</p>
                    <ul>
                        <li>Identity errors like wrong name or address</li>
                        <li>Inaccuracies in loan account status reporting</li>
                        <li>Balance or credit limit inaccuracies</li>
                    </ul>
                    <p>Our credit expert also designs a personalised program to improve your credit profile.</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="step-box row align-items-center p-4 rounded shadow">
                <div class="col-md-6 text-center">
                    <img src="https://credithelpindia.com/sites/default/files/recommandation-01.png"
                        alt="Credit Solutions" class="img-fluid rounded step-img">
                </div>
                <div class="col-md-6">
                    <div class="step-number">3</div>
                    <h4 class="fw-bold text-primary mt-3">We Recommend the Best Solutions</h4>
                    <p>Our team recommends the best solutions to all your credit issues so you can enjoy a strong credit
                        profile and avail loans with ease.</p>
                    <p>Whether you want to:</p>
                    <ul>
                        <li>Improve your credit score after default</li>
                        <li>Check your credit history</li>
                        <li>Get tips to increase credit score before a loan</li>
                        <li>Apply for instant loans with minimum risk</li>
                    </ul>
                    <p>We have the right solution for you.</p>
                </div>
            </div>
        </div>
    </section>

    <style>

    </style>


    <!-- end section -->
    <!--new section start-->
    <section class="how-it-works py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold fs-3">How It <span style="color:#00c9a7;">Works</span> (Step-by-Step)</h2>
                <p class="text-muted fs-5">A complete credit health improvement process designed for you.</p>
            </div>

            <div class="row g-4">
                <!-- Step 1 -->
                <div class="col-md-6">
                    <div class="how-step shadow p-4 rounded">
                        <div class="step-number">1</div>
                        <h4 class="fw-bold">Instant Credit Health Check</h4>
                        <p>Quick triage of your CIBIL report and score (with your consent).</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="col-md-6">
                    <div class="how-step shadow p-4 rounded">
                        <div class="step-number">2</div>
                        <h4 class="fw-bold">Deep Diagnosis</h4>
                        <p>Identify errors, outdated defaults, high utilization, overdue accounts, and thin/zero file
                            issues.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="col-md-6">
                    <div class="how-step shadow p-4 rounded">
                        <div class="step-number">3</div>
                        <h4 class="fw-bold">Personalized Action Plan</h4>
                        <p>Disputes for inaccuracies, closure/settlement guidance, limit/utilization strategy, tradeline
                            build.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="col-md-6">
                    <div class="how-step shadow p-4 rounded">
                        <div class="step-number">4</div>
                        <h4 class="fw-bold">Execution & Liaison</h4>
                        <p>Coordinate with banks/NBFCs/DSAs to file disputes, obtain NOCs, update closures, and follow up.
                        </p>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="col-md-6">
                    <div class="how-step shadow p-4 rounded">
                        <div class="step-number">5</div>
                        <h4 class="fw-bold">Progress Tracking</h4>
                        <p>Periodic score monitoring and status updates via dashboard/WhatsApp/email.</p>
                    </div>
                </div>

                <!-- Step 6 -->
                <div class="col-md-6">
                    <div class="how-step shadow p-4 rounded">
                        <div class="step-number">6</div>
                        <h4 class="fw-bold">Credit Coaching</h4>
                        <p>Practical guidance on repayments, utilization, mix, and responsible usage to stay loan-ready.</p>
                    </div>
                </div>

                <!-- Step 7 -->
                <div class="col-md-12">
                    <div class="how-step shadow p-4 rounded">
                        <div class="step-number">7</div>
                        <h4 class="fw-bold">Closure & After-Care</h4>
                        <p>Final confirmation of report updates, tips for the next 6–12 months, and optional check-ins.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="text-center mb-5">
        <h2 class="fw-bold fs-2">Recommended <span style="color:#00c9a7;">Videos</span></h2>
    </div>
    <div class="scroll-wrapper">
        <div class="youtube-section" id="scroll-content">

            <div class="video-card">
                <a href="https://www.youtube.com/watch?v=2659RLOMXhE" target="_blank">
                    <img src="https://static0.howtogeekimages.com/wordpress/wp-content/uploads/2023/11/25-1.png"
                        alt="Video 1">
                    <span class="youtube-play-button"></span>
                    <!--<div class="video-card-title">Never Gonna Give You Up</div>-->
                </a>
            </div>

            <div class="video-card">
                <a href="https://www.youtube.com/watch?v=TRfkyakbROs" target="_blank">
                    <img src="https://static0.howtogeekimages.com/wordpress/wp-content/uploads/2023/11/25-1.png"
                        alt="Video 2">
                    <span class="youtube-play-button"></span>
                    <!--<div class="video-card-title">Mark Ronson - Uptown Funk</div>-->
                </a>
            </div>

            <div class="video-card">
                <a href="https://www.youtube.com/watch?v=OPa923_WDhM" target="_blank">
                    <img src="https://static0.howtogeekimages.com/wordpress/wp-content/uploads/2023/11/25-1.png"
                        alt="Video 3">
                    <span class="youtube-play-button"></span>
                    <!--<div class="video-card-title">Justin Bieber - Sorry</div>-->
                </a>
            </div>

            <div class="video-card">
                <a href="https://www.youtube.com/watch?v=06cIN1JJVDY" target="_blank">
                    <img src="https://static0.howtogeekimages.com/wordpress/wp-content/uploads/2021/06/youtube_hero_1200x675.jpg"
                        alt="Video 4">
                    <span class="youtube-play-button"></span>
                    <!--<div class="video-card-title">Imagine Dragons - Radioactive</div>-->
                </a>
            </div>

            <div class="video-card">
                <a href="https://www.youtube.com/watch?v=EbDzrB9HwOg" target="_blank">
                    <img src="https://storage.googleapis.com/gweb-uniblog-publish-prod/images/YT_logo.max-500x3000.format-webp.webp"
                        alt="Video 5">
                    <span class="youtube-play-button"></span>
                    <!--<div class="video-card-title">Ed Sheeran - Perfect</div>-->
                </a>
            </div>

        </div>
    </div>

    <!--youtube section end-->
    <!-- /* section start */ -->

    <section class="why-choose-us py-5">
        <div class="container">
            <!-- Heading -->
            <div class="text-center mb-5">
                <h2 class="fw-bold fs-2">Why <span style="color:#00c9a7;">Choose Us</span></h2>
                <p class="text-muted fs-5">Trusted credit improvement services backed by experts & technology.</p>
            </div>

            <div class="row g-4 text-center">
                <!-- Point 1 -->
                <div class="col-md-4">
                    <div class="choose-card shadow p-4 rounded h-100">
                        <i class="fas fa-user-tie fa-2x text-success mb-3"></i>
                        <h5 class="fw-bold">Ex-Bankers’ Expertise</h5>
                        <p>20+ years of combined experience in credit, lending, and banking operations.</p>
                    </div>
                </div>

                <!-- Point 2 -->
                <div class="col-md-4">
                    <div class="choose-card shadow p-4 rounded h-100">
                        <i class="fas fa-microchip fa-2x text-primary mb-3"></i>
                        <h5 class="fw-bold">Tech + Human Support</h5>
                        <p>AI-driven credit tools backed by expert guidance – in person or over a call.</p>
                    </div>
                </div>

                <!-- Point 3 -->
                <div class="col-md-4">
                    <div class="choose-card shadow p-4 rounded h-100">
                        <i class="fas fa-clock fa-2x text-warning mb-3"></i>
                        <h5 class="fw-bold">Clear Timelines</h5>
                        <p>Structured process with transparent updates so you always know the progress.</p>
                    </div>
                </div>

                <!-- Point 4 -->
                <div class="col-md-6">
                    <div class="choose-card shadow p-4 rounded h-100">
                        <i class="fas fa-map-marker-alt fa-2x text-danger mb-3"></i>
                        <h5 class="fw-bold">Pan-India Reach</h5>
                        <p>Network of bankers, DSAs, CSPs, and financial agents across India.</p>
                    </div>
                </div>

                <!-- Point 5 -->
                <div class="col-md-6">
                    <div class="choose-card shadow p-4 rounded h-100">
                        <i class="fas fa-smile-beam fa-2x text-info mb-3"></i>
                        <h5 class="fw-bold">Customer-Centric Approach</h5>
                        <p>Your trust, happiness, and satisfaction are at the center of everything we do.</p>
                    </div>
                </div>
            </div>

            <!-- Note -->
            <div class="alert alert-warning mt-5 text-center" style="border-left:5px solid #ff9800;">
                <strong>Note:</strong> We never promise a specific score jump or guaranteed approvals.
                Outcomes and timelines depend on lenders, bureaus, and individual histories.
                Our commitment is ethical guidance, diligent follow-through, and measurable progress.
            </div>
        </div>
    </section>




    <!-- /* end section */ -->

    <!--FAQ Section-->
    <section class="faq-section">
        <div class="faq-box">
            <h2>Credit Score FAQs</h2>

            <div class="faq-container">

                <div class="faq-item">
                    <div class="faq-question">
                        <span>what is a good credit score? What is the score range for different credit scores?</span>
                        <i class="fa-solid fa-chevron-down icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>A good credit score generally falls between 750–900. Here are the typical ranges for Indian
                            Credit Information Companies (CICs):</p>
                        <ul>
                            <li><strong>CIBIL:</strong> 300–900 (750+ is considered good)</li>
                            <li><strong>Experian:</strong> 300–900 (750+ is considered good)</li>
                            <li><strong>CRIF High Mark:</strong> 300–900 (750+ is considered good)</li>
                            <li><strong>Equifax:</strong> 300–900 (750+ is considered good)</li>
                        </ul>
                        <p>A higher score means better creditworthiness and higher chances of loan approval.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Will score improve after closing loans?</span>
                        <i class="fa-solid fa-chevron-down icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, but it depends. Closing a loan reduces your outstanding debt, which can positively impact
                            your credit utilization ratio. However, your score may take a slight dip initially because
                            closing a loan reduces your credit mix and total credit history length. Over time, your score
                            usually improves if you keep other accounts healthy.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Why is my score less even after paying loans on time?</span>
                        <i class="fa-solid fa-chevron-down icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Several factors can still lower your score even if you pay on time:</p>
                        <ul>
                            <li>High credit utilization (using more than 30–40% of your credit limit)</li>
                            <li>Too many recent loan/credit card applications (hard inquiries)</li>
                            <li>Short credit history</li>
                            <li>Insufficient credit mix (only one type of credit, e.g. only personal loans)</li>
                            <li>Errors on your credit report</li>
                        </ul>
                        <p>Check your credit report regularly to spot and correct errors.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Can CIBIL / Credit score improve without paying overdue?</span>
                        <i class="fa-solid fa-chevron-down icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>No. If you have overdue payments, your score will not significantly improve until you clear them.
                            Settling overdue accounts or negotiating with lenders for a payment plan is the best way to
                            restore your score. Once paid, your score can gradually improve within a few months.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Difference between Guarantor / Co-applicant / Joint in CIBIL / Credit history? How does it
                            affect score?</span>
                        <i class="fa-solid fa-chevron-down icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p><strong>Guarantor:</strong> Promises to repay the loan if the borrower defaults. A default will
                            negatively affect the guarantor’s score.</p>
                        <p><strong>Co-applicant:</strong> Applies with the primary borrower and shares equal responsibility
                            for repayment. Their credit history is affected equally by timely or missed payments.</p>
                        <p><strong>Joint Holder:</strong> Usually seen in joint loans or joint accounts. Both holders’
                            credit reports reflect repayment status.</p>
                        <p>In all cases, late payments or defaults will affect everyone’s credit score.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Factors that affect credit score?</span>
                        <i class="fa-solid fa-chevron-down icon"></i>
                    </div>
                    <div class="faq-answer">
                        <ul>
                            <li>Payment history (timely payments matter the most)</li>
                            <li>Credit utilization ratio (keep below 30–40%)</li>
                            <li>Length of credit history</li>
                            <li>Types of credit (mix of secured & unsecured loans)</li>
                            <li>Number of hard inquiries (too many lowers score)</li>
                            <li>Outstanding debt and overdue accounts</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do Companies check Credit score/CIBIL score before job appointment? Do they require good
                            CIBIL/Credit report?</span>
                        <i class="fa-solid fa-chevron-down icon"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, some employers—especially in banking, finance, and senior management roles—check CIBIL
                            reports before hiring. They look for financial discipline and check for defaults or large
                            outstanding loans. A good CIBIL score can improve your chances of getting such jobs.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>











    <!--for youtube scrolling-->
    <script>
        // Duplicate the content for seamless infinite scroll
        const scrollContent = document.getElementById("scroll-content");
        scrollContent.innerHTML += scrollContent.innerHTML; // clone items
    </script>


    <!--For faq section-->
    <script>
        // Accordion functionality
        const questions = document.querySelectorAll(".faq-question");

        questions.forEach((question) => {
            question.addEventListener("click", () => {
                const answer = question.nextElementSibling;
                const isOpen = question.classList.contains("active");

                // Close all other open FAQs
                document.querySelectorAll(".faq-answer").forEach(a => a.style.maxHeight = null);
                document.querySelectorAll(".faq-question").forEach(q => q.classList.remove("active"));

                if (!isOpen) {
                    question.classList.add("active");
                    answer.style.maxHeight = answer.scrollHeight + "px";
                }
            });
        });
    </script>

    <!--Mobile Validation-->
    <script>
        document.getElementById("mobile").addEventListener("input", function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        });
    </script>
    <script>
    const phoneCheck = document.getElementById("phoneCheck");
    const emailCheck = document.getElementById("emailCheck");
    const nrCheck = document.getElementById("nrCheck");

    const dynamicField = document.getElementById("dynamicField");
    const dynamicInput = document.getElementById("dynamicInput");

    function resetChecks(current) {
        [phoneCheck, emailCheck, nrCheck].forEach(check => {
            if(check !== current){
                check.checked = false;
            }
        });
    }

    phoneCheck.addEventListener("change", function () {
        resetChecks(this);

        if(this.checked){
            dynamicField.style.display = "block";
            dynamicInput.type = "tel";
            dynamicInput.placeholder = "Enter Phone Number";
        } else {
            dynamicField.style.display = "none";
        }
    });

    emailCheck.addEventListener("change", function () {
        resetChecks(this);

        if(this.checked){
            dynamicField.style.display = "block";
            dynamicInput.type = "email";
            dynamicInput.placeholder = "Enter Mail ID";
        } else {
            dynamicField.style.display = "none";
        }
    });

    nrCheck.addEventListener("change", function () {
        resetChecks(this);

        if(this.checked){
            dynamicField.style.display = "none";
        }
    });
</script>
<script>
    const bottomPhoneCheck = document.getElementById("bottomPhoneCheck");
    const bottomEmailCheck = document.getElementById("bottomEmailCheck");
    const bottomNrCheck = document.getElementById("bottomNrCheck");

    const bottomDynamicField = document.getElementById("bottomDynamicField");
    const bottomDynamicInput = document.getElementById("bottomDynamicInput");

    function resetBottomChecks(current) {
        [bottomPhoneCheck, bottomEmailCheck, bottomNrCheck].forEach(check => {
            if(check !== current){
                check.checked = false;
            }
        });
    }

    bottomPhoneCheck.addEventListener("change", function () {
        resetBottomChecks(this);

        if(this.checked){
            bottomDynamicField.style.display = "block";
            bottomDynamicInput.type = "tel";
            bottomDynamicInput.placeholder = "Enter Phone Number";
        } else {
            bottomDynamicField.style.display = "none";
        }
    });

    bottomEmailCheck.addEventListener("change", function () {
        resetBottomChecks(this);

        if(this.checked){
            bottomDynamicField.style.display = "block";
            bottomDynamicInput.type = "email";
            bottomDynamicInput.placeholder = "Enter Mail ID";
        } else {
            bottomDynamicField.style.display = "none";
        }
    });

    bottomNrCheck.addEventListener("change", function () {
        resetBottomChecks(this);

        if(this.checked){
            bottomDynamicField.style.display = "none";
        }
    });
</script>
@endsection
