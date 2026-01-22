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
</style>
<!-- Partner Training Section -->
<div class="container" style="margin-top: 50px; margin-bottom: 50px;">
    <div class="text-center mb-5">
        <h2 class="display-5">Partner Training</h2>
        <p class="lead">Empowering partners through structured, flexible, and effective training programs.</p>
    </div>

    <div class="card p-4 shadow-sm">
        <p>
            <strong>Partner training</strong> is a focused program designed to equip authorized Step Up Score partners
            with the knowledge, skills, and resources needed to effectively represent, promote, and utilize Step Up
            Score services.
        </p>
        <p>
            Through structured learning paths and courses—often delivered via an integrated learning management system
            (LMS)—partners can gain a deep understanding of products, compliance requirements, and sales techniques.
        </p>

        <h4 class="mt-4">Effective partner training programs involve:</h4>
        <ul class="list-group list-group-flush">
            <li class="list-group-item">✅ <strong>Setting Clear Objectives and KPIs:</strong> Align training goals with
                business outcomes like increasing sales, enhancing partner readiness, or customer satisfaction.</li>
            <li class="list-group-item">✅ <strong>Tailored Content:</strong> Providing role-specific training based on
                partner types (sales, distributors, agents).</li>
            <li class="list-group-item">✅ <strong>Interactive Courses and Certifications:</strong> Using blended media
                content such as videos, quizzes, and practical examples.</li>
            <li class="list-group-item">✅ <strong>Flexible Delivery:</strong> Accessible through user-friendly portals
                and mobile apps for convenient learning anytime.</li>
            <li class="list-group-item">✅ <strong>Progress Tracking and Reporting:</strong> Monitoring completion rates,
                performance, and engagement to optimize training effectiveness.</li>
            <li class="list-group-item">✅ <strong>Ongoing Feedback and Improvement:</strong> Incorporating partner
                feedback and performance data to update curriculum and materials continuously.</li>
        </ul>

        <p class="mt-4">
            Such programs help shorten ramp-up time, improve partner productivity, boost confidence, and ultimately
            drive revenue growth.
            By investing in comprehensive partner training, Step Up Score ensures partners are well-prepared to deliver
            exceptional service to customers and grow together sustainably.
        </p>
    </div>

    <!-- Feedback Form Section -->
    <div class="mt-5">
        <h3 class="text-center fs-3 fw-bold">Feedback Form</h3>
        <form class="mt-3">
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="name" placeholder="Enter your name">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" placeholder="Enter your email">
            </div>
            <div class="mb-3">
                <label for="feedback" class="form-label">Your Feedback</label>
                <textarea class="form-control" id="feedback" rows="4" placeholder="Share your experience or suggestions"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Feedback</button>
        </form>
    </div>

    <!-- Q&A Section -->
    <div class="mt-5">
        <h3 class="text-center fs-3 fw-bold">FAQ</h3>
        <div class="accordion mt-3" id="qaAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header" id="q1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#a1">
                        How do I access the training modules?
                    </button>
                </h2>
                <div id="a1" class="accordion-collapse collapse show" data-bs-parent="#qaAccordion">
                    <div class="accordion-body">
                        You can access training modules via our LMS portal using your partner login credentials.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a2">
                        Will I receive a certificate after completing the training?
                    </button>
                </h2>
                <div id="a2" class="accordion-collapse collapse" data-bs-parent="#qaAccordion">
                    <div class="accordion-body">
                        Yes, certificates are awarded upon successful completion of the assessment modules.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="q3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#a3">
                        Can I access the training on mobile?
                    </button>
                </h2>
                <div id="a3" class="accordion-collapse collapse" data-bs-parent="#qaAccordion">
                    <div class="accordion-body">
                        Absolutely! Our training platform is mobile-friendly and accessible via app or browser.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Support Contact Section -->
    <div class="mt-5">
        <h4>📞 Dedicated Support Contact Details</h4>
        <ul class="list-unstyled mt-3">
            <li><strong>Email:</strong> info@stepupscore.com</li>
            <li><strong>Phone:</strong> +91-9861692730</li>

        </ul>
    </div>
</div>


<section class="py-4">

    <!-- Credit Score Popup Modal -->
    <div class="modal fade" id="creditScoreModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Check Credit Score</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">


                    <div class="container">

                        <div class="card p-4">
                            <h4 class="mb-2">Channel partner Details</h4>
                            <p class="text-muted mb-3">Personal/company details for Enrolment</p>

                            <!-- Tabs -->
                            <ul class="nav nav-pills mb-3">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="pill"
                                        data-bs-target="#personal">Personal</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="pill"
                                        data-bs-target="#company">Company</button>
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



<script>
    document.addEventListener("DOMContentLoaded", function() {
        var creditModal = new bootstrap.Modal(
            document.getElementById('creditScoreModal')
        );
        creditModal.show();
    });
</script>

@endsection