<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Stepup Score</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="" />
    <meta name="author" content="ByteLabX">
    <meta name="keywords" content="" />
    <!-- <link rel="icon" href="images/favicon.png"> -->
    <link rel="stylesheet" type="text/css" href="{{ asset('css/animate.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/all.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/slick.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/slick-theme.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/flaticon.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/maudio.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jplayer.blue.monday.min.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/color.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/rtl.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/responsive.css')}}">

<!-- Font Awesome CDN for Icons -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    ul li {
    position: relative;
}

ul li ul {
    display: none;
    position: absolute;
    left: 100%;
    top: 0;
}

ul li:hover > ul li ul  {
    display: block;
    margin-left: 80px;
}
</style>
</head>

<body>
    <div id="jquery_jplayer_1" class="cp-jplayer"></div>
    <div class="wrapper">
        <header>
            <div class="top-header">
                <div class="container">
                    <div class="row align-items-center justify-content-between">

                        <!-- Left Side -->
                        <div class="col-md-4 d-flex align-items-center gap-3">
                            <!-- If you want a button instead, uncomment the below line -->
                            <!-- <button class="btn btn-primary">Refer & Earn</button> -->

                            <a href="{{route('refer')}}" class="text-light text-decoration-none">Refer & Earn</a>
                            <span class="text-light">|</span>
                            <a href="{{route('disclaimer')}}" class="text-light text-decoration-none">Disclaimer</a>
                        </div>


                        <!-- Right Side -->
                        <div class="col-md-8 d-flex align-items-center justify-content-end">

                            <!-- Contact Info -->
                            <ul class="tp-links d-flex mb-0">
                                <li>
                                    <a href="mailto:info@stepupscore.com">
                                        <i class="fas fa-envelope"></i> info@stepupscore.com
                                    </a>
                                </li>
                                <li>
                                    <a href="tel:+919861692730">
                                        <i class="fas fa-phone"></i> 9861692730
                                    </a>
                                </li>
                            </ul>

                            <!-- Social Links -->
                            <ul class="social-links d-flex mb-0">
                                <li><a href="#" title=""><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="#" title=""><i class="fab fa-twitter"></i></a></li>
                                <li><a href="#" title=""><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>

            <!--top-header end-->
            <div class="bottom-header">
                <div class="container">
                    <div class="header-content">
                        <div class="logo">
                            <a href="{{ route('dashboard') }}" title="">
                                <img src="req/lg.jpeg" height="50" alt="">
                            </a>
                            <div class="logo-name fw-bold">STEPUP SCORE</div>
                        </div>
                        <!--logo end-->
                        <nav>
                            <ul>
                                <li><a class="" href="{{ route('working')}}" title="">How it works</a>

                                </li>
                                <li><a href="{{route('about')}}" title="">About Us</a></li>
                                <!--<li><a href="" title="">Plans</a></li>-->
                                <li><a href="#" title="">Partner Programer</a>
                                    <ul>
                                        <li><a href="{{route('refer')}}" title="">Refer & Earn</a></li>
                                        <li><a href="{{route('aboutpartner')}}" title="">About(partner programe)</a></li>
                                        <li><a href="{{route('training')}}" title="">Training</a></li>
                                        <li><a href="{{route('partner-programe')}}" title="">Modules</a></li>
                                    </ul>
                                </li>


                                <li><a href="#" title="">Knowledge Hub</a>
                                    <ul>
                                        <li><a href="{{ route('cibil')}}" title="">Cibil</a></li>
                                        <li><a href="{{ route('faq')}}" title="">FAQ</a></li>
                                        <li><a href="{{ route('blog')}}" title="">Blogs</a></li>
                                    </ul>
                                </li>
                                <li><a href="#" title="">Credit Improvement Plan</a>
                                    <ul>
                                        <li><a href="{{ route('guarantee')}}" title="">Guaranteed</a></li>
                                        <li><a href="{{ route('diy')}}" title="">DIY(Do it Yourself)</a></li>
                                    </ul>
                                </li>
                                <li><a href="#" title="">Calculator</a></li>
                                <!--<li><a href="contact.php" title="">Package</a></li>-->
                               <li>
    <a href="#" title="">Login</a>
    <ul>
        {{-- <li>
            <a href="#" title="">Channel Partner</a>
            <ul>
                <li><a href="#" title="">Authorized C.P</a></li>
                <li><a href="#" title="">Unauthorized C.P</a></li>
            </ul>
        </li> --}}

        {{-- <li><a href="#" title="">Customer</a></li>
        <li><a href="#" title="">Executive</a></li> --}}
<li><a href="{{ route('filament.admin.auth.partner-login') }}" title="">Channel Partner</a></li>       
 {{-- <li><a href="{{ route('filament.admin.auth.login') }}" title="">Channel Partner</a></li> --}}

        <li><a href="{{ route('filament.admin.auth.login') }}" title="">Customer</a></li>

        <li><a href="{{ route('filament.admin.auth.login') }}" title="">Employee</a></li>

        <li><a href="{{ route('filament.admin.auth.login') }}" title="">Admin</a></li>
    </ul>
</li>
                            </ul>
                        </nav>
                        <!--nav end-->
                        <style>
                            /* Show on all devices */
                            .menu-btn {
                                display: none;
                            }

                            /* If you still want different styling for mobile */
                            @media (max-width: 490px) {
                                .menu-btn {
                                    display: block;
                                }
                            }
                        </style>
                        <a href="#" title="" class="menu-btn"><img src="images/bars.png"
                                alt=""></a>
                        <!--<a href="#" title="" class="btn-default">Score Check-->
                        <!--    <span></span></a>-->
                    </div>
                    <!--header-content end-->
                </div>
            </div>
            <!--bottom-header end-->
        </header>
        <!--header end-->

        <div class="responsive-mobile-menu d-flex flex-wrap align-items-end">
            <a href="#" title="" class="close-menu">
                <i class="fa fa-times"></i>
            </a>
            <ul class="mb-menu">
                <li><a class="" href="index.php" title="">Home</a>
                <li><a class="active" href="howitwork.php" title="">How it works</a>

                </li>
                <li><a href="aboutus.php" title="">About Us</a></li>
                <!--<li><a href="" title="">Plans</a></li>-->
                <li><a href="#" title="">Partner Programer</a>
                    <ul>

                        <li><a href="earn_refer.php" title="">Refer & Earn</a></li>
                        <li><a href="about_partner.php" title="">About(partner programe)</a></li>
                        <li><a href="training.php" title="">Training</a></li>
                        <li><a href="modules.php" title="">Modules</a></li>
                    </ul>
                </li>


                <li><a href="#" title="">Knowledge Hub</a>
                    <ul>
                        <li><a href="cibil.php" title="">Cibil</a></li>
                        <li><a href="faq.php" title="">FAQ</a></li>
                        <li><a href="blog.php" title="">Blogs</a></li>
                    </ul>
                </li>
                <li><a href="#" title="">Credit Improvement Plan</a>
                    <ul>
                        <li><a href="guarantee.php" title="">Guaranteed</a></li>
                        <li><a href="diy.php" title="">DIY(Do it Yourself)</a></li>
                    </ul>
                </li>
                <li><a href="#" title="">Calculator</a></li>
                <!--<li><a href="contact.php" title="">Package</a></li>-->
                                  <li>
    <a href="#" title="">Login</a>
    <ul>
        <li>
            <a href="#" title="">Channel Partner</a>
            <ul>
                <li><a href="#" title="">Authorized C.P</a></li>
                <li><a href="#" title="">Unauthorized C.P</a></li>
            </ul>
        </li>

        <li><a href="#" title="">Customer</a></li>
        <li><a href="#" title="">Executive</a></li>

        <li><a href="{{ route('filament.admin.auth.login') }}" title="">Admin</a></li>
    </ul>
</li>
            </ul>
            <ul class="social-links">
                <li><a href="#" title=""><i class="fab fa-facebook-f"></i></a></li>
                <li><a href="#" title=""><i class="fab fa-twitter"></i></a></li>
                <li><a href="#" title=""><i class="fab fa-instagram"></i></a></li>
                <li><a href="#" title=""><i class="fab fa-dribbble"></i></a></li>
            </ul>
            <div class="rep-copyright">
                <p>Copyright © 2025 <a href="#" title="">Stepup score</a> All Rights Reserved.</p>
            </div>
            <!--rep-copyright end-->
        </div>
        <!--responsive-mobile-menu end-->
