<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Laravel Website - Home</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons for the user icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-lg navbar-custom shadow-sm py-3" style="padding:0px 30px;">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <!-- Logo -->
                <a class="navbar-brand" href="/">
                    <img src="https://swissgold.app/assets/images/logo-3.png" alt="Logo" style="height: 45px;">
                </a>

                <!-- Mobile Toggler Button -->
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navbar Links -->
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="/">
                                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 1024 1024"
                                    class="me-1" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M946.5 505L534.6 93.4a31.93 31.93 0 0 0-45.2 0L77.5 505c-12 12-18.8 28.3-18.8 45.3v300c0 17.7 14.3 32 32 32h306.4v-138c0-22.1 17.9-40 40-40h164c22.1 0 40 17.9 40 40v138h306.4c17.7 0 32-14.3 32-32V550.3c0-17-6.8-33.3-18.8-45.3z">
                                    </path>
                                </svg>
                                Home
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="aboutUsDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                About Us
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="aboutUsDropdown">
                                <li><a class="dropdown-item" href="#">Company at a Glance</a></li>
                                <li><a class="dropdown-item" href="#">What's this app</a></li>
                                <li><a class="dropdown-item" href="#">Managing Director</a></li>
                                <li><a class="dropdown-item" href="#">Team Members</a></li>
                                <li><a class="dropdown-item" href="#">Vision & Mission</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="featuresDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Features
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="featuresDropdown">
                                <li><a class="dropdown-item" href="#">Buy Gold</a></li>
                                <li><a class="dropdown-item" href="#">Sell Gold</a></li>
                                <li><a class="dropdown-item" href="#">Digital Gold</a></li>
                                <li><a class="dropdown-item" href="#">Daily Saving</a></li>
                                <li><a class="dropdown-item" href="#">Round Off</a></li>

                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="resourcesDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Resources
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="resourcesDropdown">
                                <li><a class="dropdown-item" href="#">Blog</a></li>
                                <li><a class="dropdown-item" href="#">Insights</a></li>
                                <li><a class="dropdown-item" href="#">Growth Calculator</a></li>
                                <li><a class="dropdown-item" href="#">Retirement Calculator</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="galleryDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Gallery
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="galleryDropdown">
                                <li><a class="dropdown-item" href="#">Image</a></li>
                                <li><a class="dropdown-item" href="#">Video</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="helpDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Help
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="helpDropdown">
                                <li><a class="dropdown-item" href="#">FAQs</a></li>
                                <li><a class="dropdown-item" href="#">App How To's</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact Us</a>
                        </li>
                    </ul>

                    <!-- Login Button -->
                    <a href="#" class="btn btn-login d-flex align-items-center ms-lg-3">
                        <i class="bi bi-person me-2"></i> Log in
                    </a>
                </div>
            </div>
        </nav>
    </header>