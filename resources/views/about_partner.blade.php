@extends('layouts.masterlayout')

@section('content')



<style>
    /* Card Styling */
    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    /* Headings */
    h4 {
        font-weight: 600;
        color: #1e293b;
    }

    .text-muted {
        font-size: 14px;
    }

    /* Tabs */
    .nav-pills .nav-link {
        border-radius: 25px;
        padding: 8px 20px;
        font-size: 14px;
        color: #1e293b;
        background: #f1f5f9;
        margin-right: 8px;
    }

    .nav-pills .nav-link.active {
        background: #1e88e5;
        color: #fff;
    }

    /* Inputs */
    .form-control {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 11px 14px;
        font-size: 14px;
    }

    .form-control:focus {
        border-color: #1e88e5;
        box-shadow: none;
    }

    /* File Inputs */
    input[type="file"].form-control {
        padding: 8px;
        font-size: 13px;
    }

    /* Buttons */
    .btn-credit {
        background: linear-gradient(135deg, #1e88e5, #1565c0);
        color: #fff;
        border: none;
        border-radius: 22px;
        /*padding: 8px 22px;*/
        font-size: 14px;
        font-weight: 500;
        width: auto;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-credit:hover {
        background: linear-gradient(135deg, #1565c0, #0d47a1);
        transform: translateY(-1px);
    }

    .btn-credit:focus {
        box-shadow: none;
    }




    /* Small labels under upload */
    small.text-muted {
        font-size: 12px;
    }

    /* Spacing improvement */
    .row.g-3>[class*="col"] {
        margin-bottom: 5px;
    }

    .policy-timeline {
        background: #f8f9fb;
    }

    .policy-row {
        display: flex;
        gap: 30px;
        padding: 30px 0;
        border-bottom: 1px solid #e3e6eb;
    }

    .policy-row:last-child {
        border-bottom: none;
    }

    .policy-no {
        min-width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #007bff;
        color: #fff;
        font-size: 22px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .policy-text h3 {
        font-size: 22px;
        color: #1f2d3d;
        margin-bottom: 10px;
    }

    .policy-text p {
        font-size: 15px;
        color: #4a5568;
        line-height: 1.7;
        margin-bottom: 8px;
    }

    .policy-text ul {
        padding-left: 18px;
    }

    .policy-text ul li {
        font-size: 15px;
        color: #4a5568;
        margin-bottom: 6px;
    }

    @media (max-width: 768px) {
        .policy-row {
            flex-direction: column;
            gap: 15px;
        }

        .policy-no {
            width: 50px;
            height: 50px;
            font-size: 18px;
        }
    }
</style>

<section class="hero-about-part d-flex align-items-center text-white">
</section>

<!-- Privacy Policy -->


<section class="dsa-modern-section">
    <div class="container">

        <div class="section-header">
            <h2>1. Who We Are</h2>
            <p>Company ownership and registered office details</p>
        </div>

        <div class="dsa-card">
            <p>
                Step Up Score Consulting Pvt Ltd owns and operates the Step Up Score app, an exclusive mobile platform
                designed for enrolled users. Our registered office is located at:
            </p>
            <p>
                <strong>
                    A 56, Paikray Building,<br>
                    Adjacent to HHI Hotel,<br>
                    Kharavelanagar, Bhubaneswar – 751001
                </strong>
            </p>
        </div>

    </div>
</section>

<section class="dsa-documents-section">
    <div class="container">
        <div class="section-header">
            <h2>2. Information Collection & Purpose</h2>
            <p>How and why we collect user data</p>
        </div>

        <div class="docs-grid">

            <div class="doc-card">
                <h4>Personal Information</h4>
                <p>Identity details, contact information, and demographic data for account verification.</p>
            </div>

            <div class="doc-card">
                <h4>Technical Information</h4>
                <p>Device data, usage patterns, and browsing behavior to improve performance.</p>
            </div>

            <div class="doc-card">
                <h4>Cookies</h4>
                <p>Used with your consent to maintain login sessions and improve usability.</p>
            </div>

        </div>
    </div>
</section>

<section class="dsa-benefits-single py-5">
    <div class="container">
        <h2>3. How We Use Your Data</h2>
        <ul class="benefits-list">
            <li>Deliver requested services and manage accounts</li>
            <li>Resolve technical or service-related issues</li>
            <li>Send important notifications and updates</li>
            <li>Improve services using aggregated analytics</li>
        </ul>
    </div>
</section>

<section class="dsa-registration-process py-5">
    <div class="container">
        <h2 class="mb-4">4. Disclosure & Data Sharing</h2>
        <p>
            Step Up Score does not sell personal data. Information may be shared with:
        </p>
        <ul class="benefits-list">
            <li>Affiliates and subsidiaries</li>
            <li>Trusted third-party service providers</li>
            <li>Legal or regulatory authorities when required</li>
            <li>Anonymized data partners for research</li>
        </ul>
    </div>
</section>

<section class="policy-timeline py-5">
    <div class="container">

        <!-- 5 -->
        <div class="policy-row">
            <div class="policy-no">5</div>
            <div class="policy-text">
                <h3>User Rights and Controls</h3>
                <p>Users of Step Up Score have complete control over their personal information.</p>
                <ul>
                    <li>Access and update personal details</li>
                    <li>Opt out of marketing or promotional communication</li>
                    <li>Request data deletion, subject to legal obligations</li>
                </ul>
            </div>
        </div>

        <!-- 6 -->
        <div class="policy-row">
            <div class="policy-no">6</div>
            <div class="policy-text">
                <h3>Security Measures</h3>
                <p>
                    Step Up Score follows standard security practices to safeguard personal data from unauthorized
                    access.
                    Despite these measures, users acknowledge that online data transmission carries inherent risks.
                </p>
            </div>
        </div>

        <!-- 7 -->
        <div class="policy-row">
            <div class="policy-no">7</div>
            <div class="policy-text">
                <h3>Membership Terms and Termination</h3>
                <p>
                    Users must provide accurate information and comply with all applicable laws and platform policies.
                    Step Up Score may suspend or terminate accounts for misuse, policy violations, or illegal
                    activities.
                </p>
                <p>
                    Membership automatically ends if the Step Up Score application is uninstalled.
                </p>
            </div>
        </div>

        <!-- 8 -->
        <div class="policy-row">
            <div class="policy-no">8</div>
            <div class="policy-text">
                <h3>Channel Partner Commission Policy</h3>
                <p>
                    Commission for Channel Partners on self or relative bookings is applicable only after one successful
                    prior booking. Newly registered partners must complete two successful bookings to claim commission
                    on their first transaction.
                </p>
            </div>
        </div>

        <!-- 9 -->
        <div class="policy-row">
            <div class="policy-no">9</div>
            <div class="policy-text">
                <h3>Intellectual Property Rights</h3>
                <p>
                    All content, trademarks, software, and intellectual assets on the Step Up Score platform are the
                    exclusive property of Step Up Score.
                </p>
                <p>
                    Users are prohibited from copying, distributing, reverse engineering, data scraping, or misusing
                    any platform materials without written consent.
                </p>
            </div>
        </div>

        <!-- 10 -->
        <div class="policy-row">
            <div class="policy-no">10</div>
            <div class="policy-text">
                <h3>Legal Jurisdiction and Dispute Resolution</h3>
                <p>
                    All disputes must be reported within 15 working days of the occurrence.
                </p>
                <p>
                    This policy is governed by Indian law. Courts in
                    <strong>Bhubaneswar, Odisha</strong> shall have exclusive jurisdiction.
                </p>
                <p>
                    Step Up Score reserves the right to transfer or assign the application to any third party without
                    notice.
                </p>
            </div>
        </div>

    </div>

</section>

<section class="about-section">
    <div class="container about-container">
        <div class="about-icon">
            <i class="fas fa-shield-alt fa-3x"></i>
        </div>
        <div class="about-content">
            <h2>Step Up Score – Privacy Policy</h2>
            <p>
                <strong>Step Up Score Consulting Pvt Ltd</strong> owns and operates the Step Up Score mobile
                application.
                This Privacy Policy explains how we collect, use, protect, and share information when you use our
                platform.
            </p>
        </div>
    </div>
</section>




<section class="py-4">
    <div class="container">

        <div class="card p-4">
            <h4 class="mb-2">Channel partner Details</h4>
            <p class="text-muted mb-3">Personal/company details for Enrolment</p>

            <!-- Tabs -->
            <ul class="nav nav-pills mb-3">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#personal">Personal</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#company">Company</button>
                </li>
            </ul>

            <div class="tab-content">

                <!-- Personal -->
                <div class="tab-pane fade show active" id="personal">
                    <div class="row g-3">

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="First Name">
                        </div>

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="Last Name">
                        </div>

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="Mobile Number">
                        </div>

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="Email">
                        </div>

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="PAN Number">
                        </div>

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="Aadhaar Number">
                        </div>

                        <div class="col-lg-6">
                            <input type="text" class="form-control" placeholder="Date of Birth"
                                onfocus="this.type='date'" onblur="if(!this.value)this.type='text'">
                        </div>


                        <div class="col-lg-6">
                            <select class="form-control">
                                <option>Gender</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <input type="file" class="form-control">
                            <small class="text-muted">Upload PAN</small>
                        </div>

                        <div class="col-lg-4">
                            <input type="file" class="form-control">
                            <small class="text-muted">Upload Aadhaar</small>
                        </div>

                        <div class="col-lg-4">
                            <input type="file" class="form-control">
                            <small class="text-muted">Self Photo</small>
                        </div>

                        <div class="text-center mt-3">
                            <button class="btn btn-credit">Check Credit Score</button>
                        </div>

                    </div>
                </div>

                <!-- Company -->
                <div class="tab-pane fade" id="company">
                    <div class="row g-3">

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="Company Name">
                        </div>

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="Authorized Person">
                        </div>

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="Mobile Number">
                        </div>

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="Email">
                        </div>

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="PAN Number">
                        </div>

                        <div class="col-lg-6">
                            <input class="form-control" placeholder="Aadhaar Number">
                        </div>

                        <div class="col-lg-4">
                            <input type="file" class="form-control">
                            <small class="text-muted">Upload PAN</small>
                        </div>

                        <div class="col-lg-4">
                            <input type="file" class="form-control">
                            <small class="text-muted">Upload Aadhaar</small>
                        </div>

                        <div class="col-lg-4">
                            <input type="file" class="form-control">
                            <small class="text-muted">Self Photo</small>
                        </div>

                        <div class="text-center mt-3">
                            <button class="btn btn-credit">Check Credit Score</button>
                        </div>


                    </div>
                </div>

            </div>
        </div>

    </div>
</section>


<script>
    function openTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));

        document.getElementById(tabId).classList.add('active');
        event.target.classList.add('active');
    }
</script>

@endsection
