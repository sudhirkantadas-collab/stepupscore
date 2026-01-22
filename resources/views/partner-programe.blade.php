@extends('layouts.masterlayout')
@section('content')
    <style>
        .program-header {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .program-header h1 {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .module-card {
            border-left: 5px solid #0d6efd;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .module-card h5 {
            color: #0d6efd;
            font-weight: bold;
        }

        .module-card ul {
            margin: 0;
            padding-left: 1.2rem;
        }

        .final-note {
            background-color: #f8f9fa;
            padding: 40px;
            border-radius: 10px;
            font-size: 1.1rem;
        }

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

    <div class="program-header">
        <div class="container">
            <h1>PARTNER PROGRAM - Modules section</h1>
            <p class="lead mt-3">Empowering Partners with Knowledge, Tools, and Growth</p>
        </div>
    </div>

    <div class="container my-5">
  @foreach ($modules as $title => $points)
        <div class="module-card p-4 bg-white rounded">
            <h5>Module {{ $loop->iteration }}: {{ $title }}</h5>

            <ul class="mt-2">
                @foreach ($points as $point)
                    <li>{{ $point }}</li>
                @endforeach
            </ul>
        </div>
    @endforeach
    </div>

    <!-- Final Note -->
    <div class="container my-5">
        <div class="final-note">
            <p>This modular training approach ensures Step Up Score partners gain <strong>comprehensive knowledge</strong>,
                <strong>practical skills</strong>, and <strong>ethical grounding</strong>, supported by real-world examples
                and interactive learning. It also includes performance insights from other channel partners across regions.
            </p>
            <p>It fosters <strong>confident, capable partners</strong> equipped to deliver superior credit consulting
                services to clients, while continuously growing through certification and collaboration.</p>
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
