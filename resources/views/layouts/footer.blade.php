<!-- Start Subscribe Area -->
<section class="subscribe-area bg-f4f5fe">
    <div class="container">
        <div class="subscribe-content">
            <h2>We always try to be as close to you as possible</h2>

            <form class="newsletter-form" data-bs-toggle="validator">
                <div class="row align-items-center">
                    <div class="col-lg-8 col-md-8">
                        <input type="email" class="input-newsletter" placeholder="Enter your email" name="EMAIL" required autocomplete="off">
                    </div>

                    <div class="col-lg-4 col-md-4">
                        <button type="submit"><i class="bx bxs-hot"></i> Subscribe Now</button>
                    </div>

                    <div class="col-lg-12 col-md-12">
                        <div id="validator-newsletter" class="form-result"></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- End Subscribe Area -->

<!-- Start Footer Area -->
<footer class="footer-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <div class="logo">
                        <a href="/"><img src="{{ URL::asset('assets/img/ivavsolutions_logo.png') }}" alt="IVAV Solutions"></a>
                    </div>
                    <p>We create a room for innovative ideas and experimental practices to enable quick and tangible results in bid to fulfill customer's satisfaction.</p>

                    <!-- NDPC compliance badge -->
                    <a class="ivav-ndpc"
                       href="{{ URL::asset('assets/img/ndpc-audit-2025.pdf') }}"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="View NDP Act 2023 compliance audit acknowledgement for My IVAV Limited (PDF)">
                        <img src="{{ URL::asset('assets/img/ndpc-audit-2025.png') }}" width="150" height="auto"
                             alt="NDPC NDP Act 2023 Audit acknowledgement of statutory filing of compliance audit returns, 2025 - My IVAV Limited"
                             loading="lazy">
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h3>Company</h3>

                    <ul class="services-list">
                        <li><a href="/">Home</a></li>
                        <li><a href="/about-us">About Us</a></li>
                        <li><a href="/refund-policy">Refund Policy</a></li>
                        <li><a href="/privacy-policy">Privacy Policy</a></li>
                        <li><a href="/terms-conditions">Terms &amp; Conditions</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h3>Contact Info</h3>

                    <ul class="footer-contact-info">
                        <li>Location:
                            <a href="#" target="_blank">{{ config('app.address_1') }}</a>
                            <a href="#" target="_blank">{{ config('app.address_2') }}</a>
                            <a href="#" target="_blank">{{ config('app.address_3') }}</a>
                        </li>
                        <li>Email:
                            <a href="mailto:{{ config('app.email') }}">{{ config('app.email') }}</a>
                            <a href="mailto:{{ config('app.email_2') }}">{{ config('app.email_2') }}</a>
                        </li>
                        <li>Phone:
                            <a href="tel:{{ config('app.phone_1') }}">{{ config('app.phone_1') }}</a><br>
                            <a href="tel:{{ config('app.phone_2') }}">{{ config('app.phone_2') }}</a>
                        </li>
                    </ul>

                    <ul class="social">
                        <li><a href="https://www.linkedin.com/company/ivav-solutions/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="bx bxl-linkedin"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="copyright-area">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</footer>
<!-- End Footer Area -->