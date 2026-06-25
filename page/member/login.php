<?php
include __DIR__."/../../component/head.php";
?>
<main class="container-xl my-5" id="authentication-login-view">
    <div class="row g-0 justify-content-center shadow-lg rounded-4 overflow-hidden border border-light bg-white" style="min-height: 520px;">
        
        <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 text-white position-relative" style="background: linear-gradient(135deg, rgba(239,132,10,0.95) 0%, rgba(15,15,15,0.9) 100%), url('https://picsum.photos/800/600?random=102') center/cover;">
            <div class="position-relative z-1">
                <h3 class="fw-bolder text-warning mb-2">SHOPMART MEMBER PORTAL</h3>
                <p class="text-light-50 small mb-0">Gain immediate access to your secure administrative allocation nodes, order history records, and flash tracking data feeds.</p>
            </div>
            
            <div class="position-relative z-1 d-flex flex-column gap-3">
                <div class="d-flex align-items-center gap-2 small">
                    <i class="bi bi-shield-lock-fill text-warning fs-5"></i>
                    <span>End-to-End Secure Processing Validation Channels.</span>
                </div>
                <div class="d-flex align-items-center gap-2 small">
                    <i class="bi bi-patch-check-fill text-success fs-5"></i>
                    <span>100% Verified Merchant Inventory Tracking Logs.</span>
                </div>
            </div>

            <div class="position-relative z-1 small text-muted">
                <p class="mb-0 text-white-50" style="font-size: 0.75rem;">&copy; 2026 SHOPMART Inc. All administrative credentials remain encrypted on isolated ledgers.</p>
            </div>
        </div>

        <div class="col-12 col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center bg-white">
            <div class="w-100 mx-auto" style="max-width: 380px;">
                
                <div class="mb-4 text-center text-lg-start">
                    <h4 class="fw-bold text-dark mb-1">Welcome Back</h4>
                    <p class="text-muted small mb-0">Provide your verified customer tokens to continue checkout routing tracking logs.</p>
                </div>

                <form id="memberLoginForm" class="d-flex flex-column gap-3 small text-start">
                    
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.7rem; tracking-wider: 0.5px;">E-mail Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light-subtle text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control bg-light border-light-subtle text-dark py-2" id="loginEmailField" placeholder="name@example.com" required>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label text-muted fw-bold text-uppercase mb-0" style="font-size:0.7rem; tracking-wider: 0.5px;">Password Matrix</label>
                            <a href="#" class="text-decoration-none text-warning fw-semibold" style="font-size:0.75rem;" id="actionForgotPassword">Forgot Password?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light-subtle text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control bg-light border-light-subtle text-dark py-2" id="loginPasswordField" placeholder="••••••••" required>
                            <button class="btn btn-light border-light-subtle text-muted px-3" type="button" id="btnTogglePasswordMask">
                                <i class="bi bi-eye-fill" id="maskToggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check d-flex align-items-center gap-2 my-1 cursor-pointer">
                        <input type="checkbox" class="form-check-input text-warning mt-0" id="rememberSessionCheck" checked>
                        <label class="form-check-label text-muted small cursor-pointer" for="rememberSessionCheck">Keep my session authorized for 30 days</label>
                    </div>

                    <button class="btn btn-warning text-white fw-bold w-100 py-2.5 mt-2 shadow-sm d-flex align-items-center justify-content-center gap-2 fs-6" type="submit" id="btnLoginSubmitAction">
                        SECURE LOG IN <i class="bi bi-box-arrow-in-right fs-5"></i>
                    </button>

                </form>

                <div class="mt-4 text-center">
                    <p class="text-muted small mb-0">New to our network store shelves? <a href="/signup" class="text-decoration-none text-warning fw-bold hover-underline" id="actionGoToRegister">Create Profile Account</a></p>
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
const passwordInputField = document.getElementById('loginPasswordField');
const maskToggleIconNode = document.getElementById('maskToggleIcon');

document.getElementById('btnTogglePasswordMask').addEventListener('click', function() {
    if (passwordInputField.getAttribute('type') === 'password') {
        passwordInputField.setAttribute('type', 'text');
        maskToggleIconNode.className = "bi bi-eye-slashed-fill text-warning";
    } else {
        passwordInputField.setAttribute('type', 'password');
        maskToggleIconNode.className = "bi bi-eye-fill";
    }
});

// 2. Authentication Form Verification Submissions Handler Hub
document.getElementById('memberLoginForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const email = document.getElementById('loginEmailField').value.trim();
    const pass = document.getElementById('loginPasswordField').value.trim();
    const submitBtn = document.getElementById('btnLoginSubmitAction');

    submitBtn.disabled = true;
    submitBtn.innerHTML = `
        <span class="spinner-border spinner-border-sm" role="status"></span>
        Logging in...
    `;

    try {

        const response = await fetch('<?= $company_info['server'] ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: '/login-member',
                email: email,
                pass: pass
            })
        });

        const res = await response.json();

        submitBtn.disabled = false;
        submitBtn.innerHTML = `
            SECURE LOG IN
            <i class="bi bi-box-arrow-in-right fs-5"></i>
        `;

        if (res.success) {

            await Swal.fire({
                icon: 'success',
                title: 'Login Successful',
                text: res.message || 'Welcome back!',
                confirmButtonColor: '#ffc107'
            });

            window.location.href = res.data.redirect;

        } else {

            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: res.message || 'Invalid email or password',
                confirmButtonColor: '#dc3545'
            });

        }

    } catch (error) {

        submitBtn.disabled = false;
        submitBtn.innerHTML = `
            SECURE LOG IN
            <i class="bi bi-box-arrow-in-right fs-5"></i>
        `;

        Swal.fire({
            icon: 'error',
            title: 'Network Error',
            text: 'Unable to connect to server. Please try again.'
        });

        console.error(error);
    }
});

// 3. Forgot Password Request Form Interaction Array Hook
document.getElementById('actionForgotPassword').addEventListener('click', function (e) {
    e.preventDefault();

    Swal.fire({
        title: 'Forgot Password',
        text: 'Enter your account email address',
        input: 'email',
        inputPlaceholder: 'example@email.com',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        confirmButtonText: 'Send Reset Link',
        cancelButtonColor: '#6c757d'
    }).then(async (result) => {

        if (!result.isConfirmed || !result.value) {
            return;
        }

        const email = result.value;

        Swal.fire({
            title: 'Please wait...',
            text: 'Sending reset request',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {

            const response = await fetch('<?= $company_info['server'] ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: '/forgot-password',
                    email: email
                })
            });

            const res = await response.json();

            if (res.success) {

                await Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: res.message,
                    confirmButtonColor: '#ffc107'
                });

                if (res.data?.redirect) {
                    window.location.href = res.data.redirect;
                }

            } else {

                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text: res.message || 'Unable to process request',
                    confirmButtonColor: '#dc3545'
                });

            }

        } catch (error) {

            Swal.fire({
                icon: 'error',
                title: 'Network Error',
                text: 'Unable to connect to the server'
            });

            console.error(error);
        }

    });
});

// Structural Sequential Node Grid Reveal Animations Setup
ScrollReveal().reveal('#authentication-login-view .row', {
    delay: 100,
    duration: 600,
    origin: 'bottom',
    distance: '20px'
});
    </script>