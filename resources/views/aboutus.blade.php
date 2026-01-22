@extends('layouts.masterlayout')

@section('content')
    <!-- Hero Section -->
    <section class="hero-about d-flex align-items-center text-white">
        <div class="container text-center">
            <h1 class="fw-bold display-4 mb-3 animate__animated animate__fadeInDown">
                About <span style="color:#00c9a7;">Stepup Score</span>
            </h1>
            <p class="lead mb-4 animate__animated animate__fadeInUp text-light">
                India’s pioneer credit score improvement platform, empowering you to unlock financial opportunities.
            </p>
            <a href="#about-company" class="btn-hero">
                Know More
            </a>
        </div>
    </section>

    <!-- About Company Section -->
    <section id="about-company" style="padding:80px 0; background:#fff;">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Image -->
                <div class="col-md-4 mb-4 mb-md-0">
                    <img src="https://assets.smfgindiacredit.com/sites/default/files/Smart_Ways_to_Increase_Your_CIBIL_Score_Fast.jpg?VersionId=A9yFk5opdBLcBDmWewpC4r06Q6MTtvtf"
                        alt="About Stepup Score" class="img-fluid rounded shadow">
                </div>

                <!-- Right Content -->
                <div class="col-md-8">
                    <h2 class="fw-bold mb-3 fs-3">About us</h2>
                    <p style="font-size:16px; line-height:28px; color:#333;">
                        About Us

                        STEP UP SCORE is a team of ex-bankers with 20+ years of combined banking experience. We started this
                        company to make credit simple—giving customers clear knowledge of their credit profile, fixing bad
                        credit, and instantly identifying issues in credit reports so they can become future-ready for loans
                        and credit cards.


                    </p>
                    <p style="font-size:16px; line-height:28px; color:#333;">
                        We blend tech-driven diagnostics with expert human guidance (in person or on call). Our nationwide
                        network of bankers, DSAs, CSP points, and financial agents helps us deliver transparent, ethical,
                        and result-oriented credit solutions across India.
                    </p>
                </div>
            </div>
        </div>
    </section>


    <section class="mission-vision-section">
        <div class="background-shapes"></div>
        <div class="container">
            <!-- Section Heading -->
            <div class="text-center mb-5">
                <h2 class="fw-bold display-5 text-white">
                    <span class="highlight-text">Mission</span> & <span class="highlight-text">Vision</span>
                </h2>
                <p class="text-light fs-5">
                    Empowering every individual with credit awareness and building a financially confident India.
                </p>
            </div>

            <div class="row g-4">
                <!-- Mission Card -->
                <div class="col-md-6">
                    <div class="glass-card mission-card p-4 h-100">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-circle gradient-blue text-white me-3">
                                <i class="fas fa-bullseye fa-lg"></i>
                            </div>
                            <h4 class="fw-bold mb-0 text-white">Our Mission</h4>
                        </div>
                        <p class="fs-6 text-light" style="text-align:justify">
                            “Our mission is to deliver tech-driven, personalized credit health solutions that help
                            individuals solve credit score challenges, improve bad credit, and build lasting financial
                            awareness.
                            With the support of bankers, DSAs, CSP points, and financial agents, we aim to reach and serve
                            every pin code in India within the next three years.
                        </p>
                        <p class="fs-6 text-light" style="text-align:justify">
                            By combining innovation with expert guidance—available in person and on call—we strive to create
                            trusted, transparent, and customer-first services that make people financially confident,
                            future-ready for loans and credit cards, and ultimately happy and satisfied.”
                        </p>
                    </div>
                </div>

                <!-- Vision Card -->
                <div class="col-md-6">
                    <div class="glass-card vision-card p-4 h-100">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-circle gradient-green text-white me-3">
                                <i class="fas fa-eye fa-lg"></i>
                            </div>
                            <h4 class="fw-bold mb-0 text-white">Our Vision</h4>
                        </div>
                        <p class="fs-6 text-light" style="text-align:justify">
                            “Our vision is to reach and empower over 100 million people within the next decade, becoming
                            India’s most trusted credit improvement and financial services platform.
                            We aim to go beyond credit correction by providing complete financial solutions, empowering
                            every individual with financial literacy—especially about CIBIL, its benefits, and how it works.
                        </p>
                        <p class="fs-6 text-light" style="text-align:justify">
                            By building stronger credit scores and spreading awareness of responsible financial habits, we
                            strive to create a future where every customer is confident, loan-ready, and financially
                            independent.”
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>





    <section class="what-we-do-section">
        <div class="container">
            <!-- Section Heading -->
            <div class="text-center mb-5">
                <h2 class="fw-bold display-5">
                    What <span class="highlight-text">We Do</span>
                </h2>
                <p class="text-muted fs-5">
                    Helping you fix bad credit, build strong scores, and stay loan-ready.
                </p>
            </div>

            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="icon-circle gradient-blue">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h5 class="fw-bold">Personalized Solutions</h5>
                        <p>Diagnose low scores, address bad credit, and improve borrowing eligibility with expert guidance.
                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="icon-circle gradient-green">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h5 class="fw-bold">Credit Awareness & CIBIL Education</h5>
                        <p>Learn how CIBIL works, why it matters, and how to build a strong profile for future approvals.
                        </p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="icon-circle gradient-purple">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h5 class="fw-bold">End-to-End Resolution</h5>
                        <p>From first review to final closure with lenders and bureaus — we handle everything for you.</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="icon-circle gradient-orange">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h5 class="fw-bold">Future-Readiness</h5>
                        <p>Prepare for loan and credit card approvals with sustainable credit habits and monitoring.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Styles -->
@endsection
