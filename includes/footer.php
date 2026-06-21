<!-- Footer Start -->
<div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-xl-9">
                <div class="mb-5">
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-6 col-xl-5">
                            <div class="footer-item">
                                <a href="./" class="p-0">
                                    <h3 class="text-white"><?= env('APP_NAME') ?></h3>
                                </a>
                                <p class="text-white mb-4">
                                    <?= env('APP_NAME') ?> is a vibrant platform connecting you to expert consultations and growth tools. 
                                    Learn, earn and grow — all in one place.
                                </p>
                                <div class="footer-btn d-flex">
                                    <a class="btn btn-md-square rounded-circle me-3" href="#"><i class="fab fa-twitter"></i></a>
                                    <a class="btn btn-md-square rounded-circle me-3" href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-md-square rounded-circle me-3" href="#"><i class="fab fa-instagram"></i></a>
                                    <a class="btn btn-md-square rounded-circle me-3" href="#"><i class="fab fa-youtube"></i></a>
                                    <a class="btn btn-md-square rounded-circle me-3" href="#"><i class="fab fa-tiktok"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-xl-3">
                            <div class="footer-item">
                                <h4 class="text-white mb-4">Quick Links</h4>

                                <a href="services"><i class="fas fa-angle-right me-2"></i> Services</a>
                                <a href="about"><i class="fas fa-angle-right me-2"></i> About Us</a>
                                <a href="contact"><i class="fas fa-angle-right me-2"></i> Contact</a>
                                <a href="faq"><i class="fas fa-angle-right me-2"></i> FAQs</a>
                                <a href="privacy-policy"><i class="fas fa-angle-right me-2"></i> Privacy Policy</a>
                                <a href="terms-of-service"><i class="fas fa-angle-right me-2"></i> Terms of Service</a>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-xl-4">
                            <div class="footer-item">
                                <h4 class="mb-4 text-white">Latest Blogs</h4>
                                <div class="row g-3">
                                    <?php if (!empty($footerBlogs)): ?>
                                        <!-- Display Footer Blogs -->
                                        <?php foreach ($footerBlogs as $blog): ?>

                                            <div class="col-4">
                                                <div class="footer-instagram rounded">
                                                    <img src="<?= $blog['banner'] ?>" class="img-fluid w-100 blog-footer-height" alt="<?= $blog['title'] ?>">
                                                    <div class="footer-search-icon">
                                                        <a href="read?id=<?= $blog['blog_id'] ?>" class="my-auto">
                                                            <i class="fas fa-link text-white"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php endforeach; ?>

                                        <?php else: ?>
                                        <!-- No Blog Available -->
                                        <td colspan="9" class='text-center'>No blog available</td>

                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pt-5" style="border-top: 1px solid rgba(255, 255, 255, 0.08);">
                    <div class="row g-0">
                        <div class="col-12">
                            <div class="row g-4">
                                <div class="col-lg-6 col-xl-4">
                                    <div class="d-flex">
                                        <div class="btn-xl-square bg-primary text-white rounded p-4 me-4">
                                            <i class="fas fa-map-marker-alt fa-2x"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-white">Address</h4>
                                            <p class="mb-0">Lagos Island, Lagos, Nigeria</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-xl-4">
                                    <div class="d-flex">
                                        <div class="btn-xl-square bg-primary text-white rounded p-4 me-4">
                                            <i class="fas fa-envelope fa-2x"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-white">Mail Us</h4>
                                            <p class="mb-0">support@<?= strtolower(env('APP_NAME')) ?>.com</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-xl-4">
                                    <div class="d-flex">
                                        <div class="btn-xl-square bg-primary text-white rounded p-4 me-4">
                                            <i class="fa fa-phone-alt fa-2x"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-white">Telephone</h4>
                                            <p class="mb-0">(+234) 902 692 8911</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3">
                <div class="footer-item">
                    <h4 class="text-white mb-4">Newsletter</h4>
                    <p class="text-white mb-3">Subscribe to our newsletter and receive the latest news about our products and services!</p>
                    <div class="position-relative rounded-pill mb-4">
                        <input type="email" class="form-control rounded-pill w-100 py-3 ps-4 pe-5 subscription-email" data-type="email" placeholder="Enter your email" id="subscription-email">
                        <button type="button" class="btn btn-primary rounded-pill position-absolute top-0 end-0 py-2 mt-2 me-2 btn-subscribe">Subscribe</button>
                    </div>
                    <div class="d-flex flex-column">
                        <!--
                        <h4 class="text-white mb-2">Our Messaging Service</h4>
                        <p class="text-white mb-2">Get our messaging app across the app stores!</p>
                        <-- Google Play --
                        <div class="d-flex flex-shrink-0 col-lg-6 mb-2">
                            <div class="footer-btn">
                                <div class="btn btn-lg-square rounded position-relative wow tada" data-wow-delay=".9s">
                                    <img src="assets/img/google-store.png" class="img-fluid w-100 rounded" alt="App Image">
                                </div>
                            </div>
                            <div class="d-flex flex-column ms-3 flex-shrink-0">
                                <span>SamaseTalk App</span>
                                <a href="#"><span class="text-white">Get it on Google Playstore</span></a>
                            </div>
                        </div>
                        -->
                        <!-- iOS Store --
                        <div class="d-flex flex-shrink-0 col-lg-6">
                            <div class="footer-btn">
                                <div class="btn btn-lg-square rounded position-relative wow tada" data-wow-delay=".9s">
                                    <img src="assets/img/apple-store.png" class="img-fluid w-100 rounded" alt="App Image">
                                </div>
                            </div>
                            <div class="d-flex flex-column ms-3 flex-shrink-0">
                                <span>SamaseTalk App</span>
                                <a href="#"><span class="text-white">Get it on iOS app store</span></a>
                            </div>
                        </div>
                        -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- Copyright Start --
<div class="container-fluid copyright py-4">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-6 text-center text-md-end mb-md-0">
                <span class="text-body"><a href="#" class="border-bottom text-white"><i class="fas fa-copyright text-light me-2"></i>Your Site Name</a>, All right reserved.</span>
            </div>
            <div class="col-md-6 text-center text-md-start text-body">
                --/*** The author’s attribution link must remain intact in the template. ***/--
                --/*** If you wish to remove this credit link, please purchase the Pro Version . ***/--
                Designed By <a class="border-bottom text-white" href="https://htmlcodex.com">HTML Codex</a>
            </div>
        </div>
    </div>
</div>
!-- Copyright End -->

<!-- Back to Top -->
<a href="#" class="btn btn-primary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>   

<!-- JavaScript Libraries -->
<script src="assets/js/jquery-3.6.4.min.js"></script>
<script src="assets/js/bootstrap-5.0.0.bundle.min.js"></script>
<script src="assets/lib/wow/wow.min.js"></script>
<script src="assets/lib/easing/easing.min.js"></script>
<script src="assets/lib/waypoints/waypoints.min.js"></script>
<script src="assets/lib/counterup/counterup.min.js"></script>
<script src="assets/lib/lightbox/js/lightbox.min.js"></script>
<script src="assets/lib/owlcarousel/owl.carousel.min.js"></script>

<!-- Template Javascript -->
<script src="<?php echo $cacheManager->parse('assets/js/main.js'); ?>" type="module"></script>
<script src="<?php echo $cacheManager->parse('assets/js/subscribe.js'); ?>" type="module"></script>

<!-- Sweetalert 2.0.0 Script -->
<script src="assets/js/sweetalert-2.6.0.min.js"></script>

<!--Start of Tawk.to Script--
<script type="text/javascript">
  var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
  (function () {
    var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
    s1.async = true;
    s1.src = 'https://embed.tawk.to/6753ba2f4304e3196aedeb39/1iefguj41';
    s1.charset = 'UTF-8';
    s1.setAttribute('crossorigin', '*');
    s0.parentNode.insertBefore(s1, s0);
  })();
</script>
<!--End of Tawk.to Script-->

<!-- Google tag (gtag.js) --
<script async src="https://www.googletagmanager.com/gtag/js?id=G-TVSW4PWPDQ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-TVSW4PWPDQ');
</script>
<!---  --->