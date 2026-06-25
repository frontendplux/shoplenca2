<?php
include __DIR__."/../../component/head.php";
?>

    <!-- MEMBER SIGNUP CONTENT WORKSPACE -->
<main class="container-xl my-5" id="authentication-signup-view">
    <div class="row g-0 justify-content-center shadow-lg rounded-4 overflow-hidden border border-light bg-white" style="min-height: 580px;">
        
        <!-- 1. LEFT COLUMN: ADMINISTRATIVE BRAND BENEFITS PANEL (Hidden on mobile viewports) -->
        <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 text-white position-relative" style="background: linear-gradient(135deg, rgba(15,15,15,0.92) 0%, rgba(239,132,10,0.85) 100%), url('https://picsum.photos/800/600?random=105') center/cover;">
            <div class="position-relative z-1">
                <h3 class="fw-bolder text-warning mb-2">CREATE YOUR ACCOUNT</h3>
                <p class="text-light-50 small mb-0">Join the ShopMart network to claim secure asset protection tracking, automated discount voucher allocations, and rapid checkout routing.</p>
            </div>
            
            <div class="position-relative z-1 d-flex flex-column gap-3.5">
                <div class="d-flex align-items-start gap-2.5 small">
                    <i class="bi bi-lightning-charge-fill text-warning fs-5 mt-0.5"></i>
                    <div>
                        <h6 class="mb-0 text-white small fw-bold">Express Checkout Portals</h6>
                        <span class="text-white-50 x-small" style="font-size:0.75rem;">Save your delivery coordinates securely to bypass repetitive forms during restocking loops.</span>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-2.5 small">
                    <i class="bi bi-bell-fill text-warning fs-5 mt-0.5"></i>
                    <div>
                        <h6 class="mb-0 text-white small fw-bold">Real-time Stock Bulletins</h6>
                        <span class="text-white-50 x-small" style="font-size:0.75rem;">Receive direct administrative logging warnings when rare inventory profiles enter the catalog matrix.</span>
                    </div>
                </div>
            </div>

            <div class="position-relative z-1 small text-muted">
                <p class="mb-0 text-white-50" style="font-size: 0.75rem;">&copy; 2026 SHOPMART Inc. Data vaults operate under isolated AES-256 standard encryption arrays.</p>
            </div>
        </div>

        <!-- 2. RIGHT COLUMN: SECURE REGISTRATION FORM MATRIX -->
        <div class="col-12 col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center bg-white">
            <div class="w-100 mx-auto" style="max-width: 420px;">
                
                <!-- Form Header Greeting -->
                <div class="mb-4 text-center text-lg-start">
                    <h4 class="fw-bold text-dark mb-1">Get Started Today</h4>
                    <p class="text-muted small mb-0">Set up your deployment credentials to initialize your network account profile nodes.</p>
                </div>

                <!-- Registration Processing Form Block -->
                <form id="memberSignupForm" class="d-flex flex-column gap-3 small text-start">
                    
                    <!-- Full Name Inputs Grid Array -->
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.68rem; tracking-wider: 0.5px;">First Name</label>
                            <input type="text" class="form-control bg-light border-light-subtle text-dark py-2" id="signupFirstNameField" placeholder="Jane" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.68rem; tracking-wider: 0.5px;">Last Name</label>
                            <input type="text" class="form-control bg-light border-light-subtle text-dark py-2" id="signupLastNameField" placeholder="Doe" required>
                        </div>
                    </div>

                    <!-- Input: Email Coordinate -->
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.68rem; tracking-wider: 0.5px;">Email Coordinate</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light-subtle text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control bg-light border-light-subtle text-dark py-2" id="signupEmailField" placeholder="jane.doe@example.com" required>
                        </div>
                    </div>

                    <!-- Input: Password with Mask Toggle Button -->
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.68rem; tracking-wider: 0.5px;">Secure Password Token</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light-subtle text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control bg-light border-light-subtle text-dark py-2" id="signupPasswordField" placeholder="Configure strong password" required>
                            <button class="btn btn-light border-light-subtle text-muted px-3" type="button" id="btnToggleSignupPasswordMask">
                                <i class="bi bi-eye-fill" id="signupMaskToggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Input: Legal Agreements Checkbox -->
                    <div class="form-check d-flex align-items-start gap-2 my-1 cursor-pointer">
                        <input type="checkbox" class="form-check-input text-warning mt-0.5" id="agreeTermsCheck" required>
                        <label class="form-check-label text-muted small cursor-pointer" for="agreeTermsCheck" style="font-size: 0.78rem; line-height:1.4;">
                            I accept the platform's <a href="#" class="text-decoration-none text-warning fw-semibold">Terms of Access</a> and agree to pass token logging variables through admin validation frameworks.
                        </label>
                    </div>

                    <!-- Primary Conversion Form Action Button -->
                    <button class="btn btn-warning text-white fw-bold w-100 py-2.5 mt-1 shadow-sm d-flex align-items-center justify-content-center gap-2 fs-6" type="submit" id="btnSignupSubmitAction">
                        INITIALIZE ACCOUNT <i class="bi bi-shield-plus fs-5"></i>
                    </button>

                </form>

                <!-- Context Redirection Anchor Hook -->
                <div class="mt-4 text-center">
                    <p class="text-muted small mb-0">Already registered on our ledger? <a href="/login" class="text-decoration-none text-warning fw-bold hover-underline" id="actionGoToLogin">Secure Log In</a></p>
                </div>

            </div>
        </div>

    </div>
</main>


<footer class="bg-dark text-white mt-5 pt-5 pb-3">
    <div class="container-xl">
        
        <div class="row align-items-center pb-4 mb-4 border-bottom border-secondary gy-3 text-center text-md-start">
            <div class="col-md-6">
                <h5 class="fw-bold text-warning mb-1">New to SHOPMART?</h5>
                <p class="text-light-50 small mb-0">Subscribe to our admin newsletter to get updates on verified restocks and exclusive clearance drops.</p>
            </div>
            <div class="col-md-6">
                <form class="input-group" id="newsletterForm">
                    <input type="email" class="form-control bg-secondary bg-opacity-25 border-secondary text-white small" placeholder="Enter E-mail Address" aria-label="E-mail" required>
                    <button class="btn btn-warning text-white fw-bold px-4" type="submit">MALE</button>
                    <button class="btn btn-outline-warning fw-bold px-4" type="submit">FEMALE</button>
                </form>
            </div>
        </div>

        <div class="row g-4 text-center text-sm-start">
            
            <div class="col-12 col-sm-6 col-md-3">
                <h6 class="text-uppercase fw-bold text-warning mb-3 small tracking-wider">LET US HELP YOU</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 text-light-50">
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Help Center</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Contact Us</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">How to Shop on Shopmart</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Delivery Timelines</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Return & Refund Policy</a></li>
                </ul>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <h6 class="text-uppercase fw-bold text-warning mb-3 small tracking-wider">ABOUT THE STORE</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 text-light-50">
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">About Us</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Admin Delivery Hubs</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Terms & Conditions</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Privacy Notice</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Flash Sale Schedule</a></li>
                </ul>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <h6 class="text-uppercase fw-bold text-warning mb-3 small tracking-wider">SECURE PAYMENT</h6>
                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-sm-start mb-3">
                    <span class="badge bg-secondary bg-opacity-25 p-2 px-3 border border-secondary text-white small"><i class="bi bi-credit-card-2-back me-1 text-warning"></i> Mastercard</span>
                    <span class="badge bg-secondary bg-opacity-25 p-2 px-3 border border-secondary text-white small"><i class="bi bi-wallet2 me-1 text-warning"></i> Visa</span>
                    <span class="badge bg-secondary bg-opacity-25 p-2 px-3 border border-secondary text-white small"><i class="bi bi-bank me-1 text-warning"></i> Transfer</span>
                </div>
                <p class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-shield-lock-fill text-success me-1"></i> All payment gateways are direct-to-admin encrypted checkout logs.</p>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <h6 class="text-uppercase fw-bold text-warning mb-3 small tracking-wider">CONNECT WITH US</h6>
                <div class="d-flex justify-content-center justify-content-sm-start gap-3 fs-5 mb-3">
                    <a href="#" class="text-white hover-warning"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white hover-warning"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white hover-warning"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-white hover-warning"><i class="bi bi-youtube"></i></a>
                </div>
                <span class="badge bg-warning text-dark fw-bold px-3 py-2 small d-inline-block">ADMIN STORE FRONT</span>
            </div>

        </div>

        <hr class="border-secondary my-4">

        <div class="row align-items-center text-center small text-light-50">
            <div class="col-md-6 text-md-start mb-2 mb-md-0">
                <p class="mb-0">&copy; 2026 SHOPMART E-Commerce. Developed cleanly via Bootstrap 5 Frameworks.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-0 text-muted" style="font-size: 0.75rem;">All administrative inventory updates are controlled from an isolated dashboard console.</p>
            </div>
        </div>

    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script src="https://unpkg.com/scrollreveal"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        // SweetAlert Test on clicking "Add New Product"
        document.getElementById('btnNewProduct').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Add New Store Item',
                text: 'This feature will display a product creation form modal next!',
                icon: 'info',
                confirmButtonColor: '#ffc107' // Matching Bootstrap warning color
            });
        });

        // SweetAlert Test for Sales Analytics
        document.getElementById('btnViewSales').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Admin Analytics Dashboard',
                text: 'Chart.js visualizations will load inside this wrapper.',
                icon: 'success',
                confirmButtonColor: '#212529'
            });
        });
    </script>


<script>
    // 1. Password Visibility Mask Toggle Engine Component
const signupPasswordInput = document.getElementById('signupPasswordField');
const signupMaskToggleIconNode = document.getElementById('signupMaskToggleIcon');

document.getElementById('btnToggleSignupPasswordMask').addEventListener('click', function() {
    if (signupPasswordInput.getAttribute('type') === 'password') {
        signupPasswordInput.setAttribute('type', 'text');
        signupMaskToggleIconNode.className = "bi bi-eye-slashed-fill text-warning";
    } else {
        signupPasswordInput.setAttribute('type', 'password');
        signupMaskToggleIconNode.className = "bi bi-eye-fill";
    }
});

// 2. Multi-Field Enrollment Form Action Processing Hub
document.getElementById('memberSignupForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const firstname = document.getElementById('signupFirstNameField').value.trim();
    const lastname = document.getElementById('signupLastNameField').value.trim();
    const email = document.getElementById('signupEmailField').value.trim();
    const password = document.getElementById('signupPasswordField').value.trim();

    // Get referral code from URL
    const referral = new URLSearchParams(window.location.search).get('ref') || '';

    const registerCtaBtn = document.getElementById('btnSignupSubmitAction');

    if (!document.getElementById('agreeTermsCheck').checked) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'warning',
            title: 'Please agree to the terms and conditions.',
            showConfirmButton: false,
            timer: 2500
        });
        return;
    }

    registerCtaBtn.disabled = true;
    registerCtaBtn.innerHTML = `
        <span class="spinner-border spinner-border-sm" role="status"></span>
        Creating Account...
    `;

    try {

        const response = await fetch('<?= $company_info['server'] ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: '/signup-member',
                firstname,
                lastname,
                email,
                password,
                referral
            })
        });

        const res = await response.json();

        registerCtaBtn.disabled = false;
        registerCtaBtn.innerHTML = `
            INITIALIZE ACCOUNT
            <i class="bi bi-shield-plus fs-5"></i>
        `;

        if (res.success) {

            await Swal.fire({
                icon: 'success',
                title: 'Account Created',
                text: res.message,
                confirmButtonColor: '#ffc107'
            });

            window.location.href = res.data.redirect;

        } else {

            Swal.fire({
                icon: 'error',
                title: 'Registration Failed',
                text: res.message || 'Unable to create account.',
                confirmButtonColor: '#dc3545'
            });

        }

    } catch (error) {

        registerCtaBtn.disabled = false;
        registerCtaBtn.innerHTML = `
            INITIALIZE ACCOUNT
            <i class="bi bi-shield-plus fs-5"></i>
        `;

        Swal.fire({
            icon: 'error',
            title: 'Network Error',
            text: 'Unable to connect to the server.'
        });

        console.error(error);
    }
});
// Structural Sequential Node Grid Reveal Animations Setup


ScrollReveal().reveal('#authentication-signup-view .row', {
    delay: 100,
    duration: 600,
    origin: 'bottom',
    distance: '20px'
});
</script>