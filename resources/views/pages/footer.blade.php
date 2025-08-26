<!-- Footer Section -->
<footer class="main-footer">
    <div class="container py-5 px-4" style="padding-top: 2rem !important;padding-bottom: 1.5rem !important;">

        <!--
            UPDATED: Replaced flexbox with the main Bootstrap grid ("row").
            This is the standard and best way to create spaced columns.
            - "gy-5": Adds a large vertical gap between the rows when they stack on mobile.
        -->
        <div class="row gy-5">

            <!-- Part 1: Logo Column -->
            <div class="col-lg-4">
                <a class="footer-logo d-inline-block" href="/">
                    <img src="https://swissgold.app/assets/images/logo-3-white.png" alt="Logo">
                </a>
            </div>

            <!-- Part 2: All Link Groups Column -->
            <div class="col-lg-8">
                <!-- Bootstrap row for the individual link columns -->
                <div class="row gy-4">
                    <!-- Contact Us Column -->
                    <div class="col-md-6 col-lg-5">
                        <h5 class="footer-heading">Contact Us</h5>
                        <ul class="footer-links">
                            <li>
                                <div class="contact-info-item">
                                    <i class="bi bi-geo-alt-fill me-3"></i>
                                    <div>Floor No.: 2nd Floor, 44A/05, SBI INTOUCH Nehru Nagar, Motilal Nehru Nagar,
                                        Durg District: Durg, Chhatisgarh - 490020</div>
                                </div>
                            </li>
                            <li>
                                <div class="contact-info-item">
                                    <i class="bi bi-telephone-fill me-3"></i>
                                    <div>08037658894</div>
                                </div>
                            </li>
                            <li>
                                <div class="contact-info-item">
                                    <i class="bi bi-envelope-fill me-3"></i>
                                    <div>info@swissgold.app</div>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Quick Links Column -->
                    <div class="col-md-6 col-lg-2">
                        <h5 class="footer-heading">Quick Links</h5>
                        <ul class="footer-links">
                            <li><a href="#">Home</a></li>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Login</a></li>
                        </ul>
                    </div>

                    <!-- Follow Us Column -->
                    <div class="col-md-6 col-lg-2">
                        <h5 class="footer-heading">Follow Us</h5>
                        <ul class="footer-links">
                            <li><a href="#">Contact Us</a></li>
                            <li><a href="#">Buy Gold</a></li>
                        </ul>
                    </div>

                    <!-- Legal Column -->
                    <div class="col-md-6 col-lg-3">
                        <h5 class="footer-heading">Legal</h5>
                        <ul class="footer-links">
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms & Conditions</a></li>
                            <li><a href="#">Disclaimer</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Horizontal Rule (Separator) -->
        <hr class="my-4" style="border-color: rgba(255, 255, 255, 1);">

        <!-- Sub-footer with Copyright and Social Icons -->
        <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
            <span class="text-sm">
                &copy; {{ date('Y') }} SWIMMDUCK. All Rights Reserved.
            </span>
            <div class="social-icons d-flex gap-3 mt-3 mt-sm-0">
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-twitter"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
            </div>
        </div>
    </div>
</footer>
<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- ... Your page content ... -->


<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Closes the responsive menu on menu item click
    document.addEventListener('DOMContentLoaded', function() {
        // Select all nav links inside the collapsible menu
        var navLinks = document.querySelectorAll('#navbarNav .nav-link');

        // Select the toggler button and the collapsible menu div
        var navbarToggler = document.querySelector('.navbar-toggler');
        var collapsibleMenu = document.getElementById('navbarNav');

        navLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                // Check if the menu is currently open (visible)
                if (collapsibleMenu.classList.contains('show')) {
                    // Programmatically click the toggler button to close the menu
                    navbarToggler.click();
                }
            });
        });
    });
</script>
</body>

</html>
