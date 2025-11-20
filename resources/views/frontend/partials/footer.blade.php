<!-- FOOTER STARTS -->
<footer>
    {{-- <div class="container-fluid footer-main-container d-flex align-items-center justify-content-center flex-column">
        <div class="container row  footer-container">
            <div class="col-md-4  gap-4 footer-container-wadges">
                <div class="footer-logo">
                    <img src="{{ url('frontend/images/biglogowhite.png') }}" alt="">
                </div>
                <div class="footer-content">
                    <div class="footer-contact-detail">
                        <div class=""><i class="fa-solid fa-phone-volume"></i></div>
                        <a style='margin-left: 8px;' href="tel:+91-9726444567">(+91) 9726444567</a>
                    </div>

                    <div class="footer-contact-detail">
                       <div class=""> <i class="fa-solid fa-envelope"></i></div>
                        <a style='margin-left: 8px;' href="#">info@bonica.com</a>
                    </div>
                    <div class="footer-contact-detail">
                        <div class=""><i class="fa-solid fa-location-dot"></i></div>
                        <a style='margin-left: 8px;' href="https://maps.app.goo.gl/mpsNqLoXay2Atdux8" target="_blank">104, Abhishree Avenue, Nehrunagar, Ahmedabad, India 380015
                        </a>
                    </div>
                </div>
            </div> --}}
            {{-- <div class="col-md-2  gap-4 footer-container-wadges">
                <div class="footer-category-title">
                    <h2>Quick Links</h2>
                </div>
                <div class="footer-category-links d-flex align-items-start justify-content-center gap-3 flex-column">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('all_product.details') }}">Collection</a>
                    <a href="{{ route('about') }}">About Us</a>
                    <a href="{{ route('blog') }}">Blogs</a>
                    <a href="#">FAQ</a>
                    <a href="#">Manufacturing Process</a>
                </div>
            </div> --}}

            {{-- <div class="col-md-2  gap-4 footer-container-wadges">
                <div class="footer-category-title">
                    <h2>Help</h2>
                </div>
                <div class="footer-category-links d-flex align-items-start justify-content-center gap-3 flex-column">
                    <a href="{{ route('sizeguide') }}">Size Guide</a>
                    <a href="{{ route('privacy') }}">Privacy Policy</a>
                    <a href="{{ route('delivery') }}">Delivery & Returns</a>
                    <a href="{{ route('terms') }}">Terms & Conditions</a>
                    <a href="{{ route('contact') }}">Contact</a>
                </div>
            </div> --}}

            {{-- <div class="col-md-4  gap-4 footer-container-wadges">
                <div class="footer-category-title">
                    <h2 class="text-uppercase">Newsletter Signup</h2>
                </div>

                <form id="newsletterForm" action="{{ route('newsletter') }}" method="POST"
                    class="footer-search-input d-flex align-items-center justify-content-between">
                    @csrf
                    <input type="email" name="email" placeholder="Enter your mail id here" required>
                    <button class='footer-icon' type="submit" style="border: none; background: none;">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form> --}}

                {{-- newsletter --}}
                {{-- <div class="footer-checkbox-input d-flex align-items-center justify-content-center gap-2">
                    <input type="checkbox" class="checkbox" id="termsCheckbox">
                    <p class="m-0">I agree with the <a href="">terms & conditions</a></p>
                </div>
                @if (session('newsletter_success'))
                    <div id="thankYouModal" class="custom-modal" style="display: flex;">
                        <div class="custom-modal-content">
                            <span class="close-modal" onclick="closeThankYouModal()">&times;</span>
                            <p>{{ session('newsletter_success') }}</p>
                        </div>
                    </div>
                @endif --}}

                {{-- popup modal --}}
                <!-- Custom Terms & Conditions Modal -->
                {{-- <div id="termsModal" class="custom-modal" style="display: none;">
                    <div class="custom-modal-content">
                        <span class="close-modal" onclick="closeModal()">&times;</span>
                        <p>Please agree to the <a href="#">terms & conditions</a> before subscribing.</p>
                    </div>
                </div>

                <input type="hidden" id="newsletterSuccess" value="{{ session('newsletter_success') }}">
                <input type="hidden" id="newsletterError" value="{{ session('newsletter_error') }}">



                <div class="footer-social-icons">
                    <a href="https://www.instagram.com/bonicajewels" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.facebook.com/p/Bonica-Jewels-100075925074867/" target="_blank"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#"><i class="fa-brands fa-pinterest"></i></a>
                </div>
            </div>
        </div> --}}
        <!-- COPY RIGHT STARTS -->
        {{-- <div class="footer-copy-right-container container d-flex align-items-center justify-content-between pt-3 mt-4">
            <p>© Copyright 2025. All Rights Reserved - Bonica.</p>
            <p>Designed & Developed by <a href="https://www.repletesoftware.com/"> Replete Software Pvt. Ltd. </a>
            </p>
        </div> --}}
        <!-- COPY RIGHT ENDS -->
    {{-- </div> --}}
</footer>
<!-- FOOTER ENDS -->

</body>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
@yield('script')
</html>
