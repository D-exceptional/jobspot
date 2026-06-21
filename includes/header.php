<!-- Spinner Start --
<div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
        <span class="sr-only">Loading...</span>
    </div>
</div>
-- Spinner End -->

<!-- Navbar & Hero Start -->
<div class="container-fluid nav-bar px-0 px-lg-4 py-lg-0">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light"> 
            <a href="./" class="navbar-brand p-0">
                <h1 class="text-white mb-0 me-5"><?= env('APP_NAME') ?></h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-0 mx-lg-auto">
                    <a href="./" class="nav-item nav-link nav-home active">Home</a>
                    <a href="services" class="nav-item nav-link nav-services">Services</a>
                    <a href="blog" class="nav-item nav-link nav-blog">Blog</a>
                    <a href="about" class="nav-item nav-link nav-about">About</a>
                    <a href="contact" class="nav-item nav-link nav-contact">Contact</a>
                    <a href="faq" class="nav-item nav-link nav-faq">FAQ</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link" data-bs-toggle="dropdown">
                            <span class="dropdown-toggle">Help</span>
                        </a>
                        <div class="dropdown-menu">
                            <a href="#" class="dropdown-item">Chat With Support</a>
                        </div>
                    </div>
                    <div class="nav-btn px-3">
                        <a href="register" class="btn btn-primary btn-start py-2 px-4 ms-3 flex-shrink-0"> Get Started</a>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar & Hero End -->