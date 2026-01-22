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
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <div class="bg-white p-4 p-md-5 rounded shadow-sm">

                        <h1 class="mb-4 text-dark">Step Up Score Partner App</h1>

                        <p class="fs-6 lh-lg text-secondary">
                            Step Up Score’s exclusive mobile app is designed specifically for authorized
                            partners to streamline their workflow and maximize earnings. Through the app
                            and website, partners gain instant access to the latest offers, track
                            commissions, and monitor case updates in real time. It also provides multiple
                            avenues of earning commission. Additionally, partners can keep a close eye on
                            the progress of their client’s plan and benefit from loyalty rewards designed
                            to enhance their income potential.
                        </p>
                        <div class="alert alert-success mt-4 fs-6" role="alert">
                            Get payouts within <strong>24 hours</strong> of client’s successful enrolment
                            of <strong>DIY (Do It Yourself)</strong> plan.
                        </div>
                        <h2 class="mt-5 mb-4">How It Works / Refer and Earn</h2>

                        <div class="mb-4">

                            <div class="p-3 mb-3 border-start border-4 border-primary bg-light rounded">
                                <strong>Step 1:</strong> Enroll form
                            </div>

                            <div class="p-3 mb-3 border-start border-4 border-primary bg-light rounded">
                                <strong>Step 2:</strong> Code generated instantly
                            </div>

                            <div class="p-3 mb-3 border-start border-4 border-primary bg-light rounded">
                                <strong>Step 3:</strong> While filling up the customer details, the code section is already
                                prefilled
                            </div>

                            <div class="p-3 mb-3 border-start border-4 border-primary bg-light rounded">
                                <strong>Step 4:</strong> On successful payment by customer and report generation, the
                                partner dashboard
                                earning section gets updated and the information is stored in the partner database
                            </div>

                            <div class="p-3 border-start border-4 border-primary bg-light rounded">
                                <strong>Step 5:</strong> Option to send others link so that when any customer logs in, the
                                channel partner
                                code is automatically selected and on successful transaction the partner gets commission
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="py-4">
        <!-- Credit Score Popup Modal -->
        <div class="modal fade" id="creditScoreModal" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Check Credit Score</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('partner.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="modal-body">


                            <div class="container">

                                <div class="card p-4">
                                    <h4 class="mb-2">Channel partner Details</h4>
                                    <p class="text-muted mb-3">Personal/company details for Enrolment</p>

                                    <!-- Tabs -->
                                    <ul class="nav nav-pills mb-3">
                                        <li class="nav-item">
                                            <button type="button" class="nav-link active" data-bs-toggle="pill"
                                                data-bs-target="#personal">
                                                Personal
                                            </button>
                                        </li>

                                        <li class="nav-item">
                                            <button type="button" class="nav-link" data-bs-toggle="pill"
                                                data-bs-target="#company">
                                                Company
                                            </button>
                                        </li>
                                    </ul>


                                    <div class="tab-content">

                                        <!-- Personal -->
                                        <div class="tab-pane fade show active" id="personal">
                                            <div class="row g-3">

                                                <div class="col-lg-6">
                                                    <input name="first_name" class="form-control" placeholder="First Name">
                                                </div>

                                                <div class="col-lg-6">
                                                    <input name="last_name" class="form-control" placeholder="Last Name">
                                                </div>

                                                <div class="col-lg-6">
                                                    <input name="mobile" type="number" class="form-control" placeholder="Mobile Number">
                                                    @error('mobile')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror

                                                </div>

                                                <div class="col-lg-6">
                                                    <input name="email" type="email" class="form-control" placeholder="Email">
                                                    @error('email')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror

                                                </div>

                                                <div class="col-lg-6">
                                                    <input name="pan" class="form-control" placeholder="PAN Number">
                                                </div>

                                                <div class="col-lg-6">
                                                    <input name="aadhaar" type="number" class="form-control" placeholder="Aadhaar Number">
                                                </div>

                                                <div class="col-lg-6">
                                                    <input name="dob" type="text" class="form-control"
                                                        placeholder="Date of Birth" onfocus="this.type='date'"
                                                        onblur="if(!this.value)this.type='text'">
                                                </div>


                                                <div class="col-lg-6">
                                                    <select name="gender" class="form-control">
                                                        <option>Gender</option>
                                                        <option value="male">Male</option>
                                                        <option value="female">Female</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>

                                                <div class="col-lg-4">
                                                    <input type="file" name="pan_file" class="form-control">
                                                    <small class="text-muted">Upload PAN</small>
                                                </div>

                                                <div class="col-lg-4">
                                                    <input type="file" name="aadhaar_file" class="form-control">
                                                    <small class="text-muted">Upload Aadhaar</small>
                                                </div>

                                                <div class="col-lg-4">
                                                    <input type="file" name="photo" class="form-control">
                                                    <small class="text-muted">Self Photo</small>
                                                </div>

                                                <div class="text-center mt-3">
                                                    <button class="btn btn-credit" type="submit">Check Credit Score</button>
                                                </div>
                                                <input type="hidden" name="profile_type" value="personal"
                                                    id="profile_type">

                                            </div>
                                        </div>

                                        <!-- Company -->
                                        <div class="tab-pane fade" id="company">
                                            <div class="row g-3">

                                                <div class="col-lg-6">
                                                    <input name="company_name" class="form-control"
                                                        placeholder="Company Name">
                                                </div>

                                                <div class="col-lg-6">
                                                    <input name="authorized_person" class="form-control"
                                                        placeholder="Authorized Person">
                                                </div>

                                                <div class="col-lg-6">
                                                    <input name="mobile" type="number" class="form-control"
                                                        placeholder="Mobile Number">
                                                </div>

                                                <div class="col-lg-6">
                                                    <input name="email" type="email" class="form-control" placeholder="Email">
                                                </div>

                                                <div class="col-lg-6">
                                                    <input name="pan" class="form-control" placeholder="PAN Number">
                                                </div>

                                                <div class="col-lg-6">
                                                    <input name="aadhar" type="number" class="form-control"
                                                        placeholder="Aadhaar Number">
                                                </div>

                                                <div class="col-lg-4">
                                                    <input type="file" name="pan_file" class="form-control">
                                                    <small class="text-muted">Upload PAN</small>
                                                </div>

                                                <div class="col-lg-4">
                                                    <input type="file" name="aadhaar_file" class="form-control">
                                                    <small class="text-muted">Upload Aadhaar</small>
                                                </div>

                                                <div class="col-lg-4">
                                                    <input type="file" name="photo" class="form-control">
                                                    <small class="text-muted">Self Photo</small>
                                                </div>
                                                <input type="hidden" name="profile_type" value="company"
                                                    id="profile_type">
                                                <div class="text-center mt-3">
                                                    <button type="submit" class="btn btn-credit">Check Credit
                                                        Score</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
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

        document.addEventListener("DOMContentLoaded", function() {
            var creditModal = new bootstrap.Modal(
                document.getElementById('creditScoreModal')
            );
            creditModal.show();
        });
    </script>
@endsection
