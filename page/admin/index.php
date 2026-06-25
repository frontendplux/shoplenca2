<?php
include __DIR__."/../../component/head.php";
?>


<!-- FULL PAGE ADMINISTRATIVE AUTHENTICATION CONTROL TERMINAL -->
<div class="container-fluid d-flex vh-100  p-0 bg-light animate-fade-in" id="admin-auth-terminal">
    <div class="row w-100">
        <!-- SIDE ASPECT 2: CREDENTIAL VERIFICATION PANEL (CORE HUB) -->
        <div class="col-12 d-flex py-5   justify-content-center bg-white position-relative">
            <div class="w-100 text-start" style="max-width: 450px;">
                <!-- Mobile Branding Variant Header -->
                <div class="d-md-none d-flex align-items-center gap-2 mb-4 pb-3 border-bottom">
                    <div class="bg-dark text-warning rounded p-2"><i class="bi bi-terminal-fill fs-5"></i></div>
                    <div>
                        <h6 class="fw-bold mb-0 text-dark font-monospace">CORE_MATRIX_v4.2</h6>
                        <span class="text-muted x-small" style="font-size:0.65rem;">Admin Interface Gate</span>
                    </div>
                </div>

                <!-- Section Titles -->
                <div class="mb-4">
                    <h4 class="fw-black text-dark font-sans-serif mb-1">Administrative Sign-In</h4>
                    <p class="text-muted small mb-0">Input authorization credentials to map network assets.</p>
                </div>

                <!-- CORE CREDENTIALS ACTION INPUT FORM -->
                <form id="adminAuthenticationMasterForm" class="small row g-3">
                    
                    <!-- Identity Handle Input vector -->
                    <div class="col-12">
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.68rem;">System Token Key / Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light-subtle text-muted"><i class="bi bi-person-badge-fill"></i></span>
                            <input type="email" class="form-control bg-light border-light-subtle text-dark py-2.5 font-monospace" id="authIdentityInput" placeholder="admin@system.matrix" required autocomplete="username">
                        </div>
                    </div>

                    <!-- Cipher Secret Key Input Vector with Masking Toggle Hook -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label text-muted fw-bold text-uppercase mb-0" style="font-size:0.68rem;">Passphrase Secret Cipher</label>
                            <a href="#" class="x-small font-monospace text-muted text-decoration-none hover-text-warning" id="lnkTriggerPasswordRecovery" style="font-size:0.68rem;">FORGOT_KEY?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light-subtle text-muted"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control bg-light border-light-subtle text-dark py-2.5 font-monospace" id="authCipherInput" placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;" required autocomplete="current-password">
                            <button class="input-group-text bg-light border-light-subtle text-muted cursor-pointer" type="button" id="btnToggleCipherMaskVisibility" title="Toggle token mask visibility">
                                <i class="bi bi-eye-slash-fill" id="cipherVisibilityEyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Authorization Form Execution Trigger Hook -->
                    <div class="col-12 pt-1">
                        <button class="btn btn-dark btn-lg text-warning fw-bold w-100 py-2.5 shadow d-flex align-items-center justify-content-center gap-2 fs-6 border-0" type="submit" id="btnSubmitAuthVerification">
                            VERIFY ACCESS KEYS <i class="bi bi-shield-lock-fill text-warning fs-5"></i>
                        </button>
                    </div>


                    <!-- Help Desk Information Tooltip -->
                <div class="mt-5 p-3 rounded-3 bg-light border border-light-subtle text-start">
                    <div class="d-flex gap-2">
                        <i class="bi bi-exclamation-octagon-fill text-muted fs-5 mt-0.5"></i>
                        <div>
                            <p class="mb-0 text-dark fw-bold x-small font-sans-serif">System Allocation Safeguard</p>
                            <p class="mb-0 text-muted x-small font-sans-serif mt-0.5" style="line-height: 1.4;">
                                Three sequential invalid security matrix evaluations will isolate your client IP coordinate for 15 minutes.
                            </p>
                        </div>
                    </div>
                </div>

                </form>

            </div>

        </div>

    </div>
</div>

<!-- CONTAINER SPECIFIC GEOMETRY OVERRIDES -->
<style>
    .accent-warning:checked { background-color: #ffc107 !important; border-color: #ffc107 !important; }
    .cursor-pointer { cursor: pointer; }
    .fw-black { font-weight: 900; }
    .hover-text-warning { transition: color 0.15s ease-in-out; }
    .hover-text-warning:hover { color: #ffc107 !important; text-decoration: underline !important; }
</style>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script src="https://unpkg.com/scrollreveal"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // 1. VISIBILITY TRANSITION CONTROLLER FOR PASS-CIPHER FIELDS
const btnToggleCipherMaskVisibility = document.getElementById('btnToggleCipherMaskVisibility');
const authCipherInput = document.getElementById('authCipherInput');
const cipherVisibilityEyeIcon = document.getElementById('cipherVisibilityEyeIcon');

btnToggleCipherMaskVisibility.addEventListener('click', function() {
    // Alternate raw input rendering definitions
    if (authCipherInput.type === 'password') {
        authCipherInput.type = 'text';
        cipherVisibilityEyeIcon.className = 'bi bi-eye-fill text-warning';
    } else {
        authCipherInput.type = 'password';
        cipherVisibilityEyeIcon.className = 'bi bi-eye-slash-fill';
    }
});

// 2. TRANSACTION PIPELINE SUBMISSION INTERCEPTOR
// ADMIN LOGIN
document.getElementById('adminAuthenticationMasterForm')
.addEventListener('submit', async function(e){

    e.preventDefault();

    const email =
    document.getElementById('authIdentityInput')
    .value
    .trim();

    const password =
    document.getElementById('authCipherInput')
    .value
    .trim();

    const submitBtn =
    document.getElementById(
        'btnSubmitAuthVerification'
    );

    if(email === ''){
        Swal.fire({
            icon:'warning',
            title:'Email Required',
            text:'Please enter your email address.'
        });
        return;
    }

    if(password === ''){
        Swal.fire({
            icon:'warning',
            title:'Password Required',
            text:'Please enter your password.'
        });
        return;
    }

    submitBtn.disabled = true;

    submitBtn.innerHTML = `
        EVALUATING SECURE TOKENS...
        <span class="spinner-border spinner-border-sm text-warning"></span>
    `;

    try{

        const response = await fetch(
            '<?= $company_info["server"] ?>',
            {
                method:'POST',
                headers:{
                    'Content-Type':'application/json'
                },
                body:JSON.stringify({
                    action:'/login-admin',
                    email:email,
                    password:password
                })
            }
        );

        const res = await response.json();

        submitBtn.disabled = false;

        submitBtn.innerHTML = `
            VERIFY ACCESS KEYS
            <i class="bi bi-shield-lock-fill text-warning fs-5"></i>
        `;

        if(res.success){

            await Swal.fire({
                icon:'success',
                title:'Login Successful',
                text:res.message,
                confirmButtonColor:'#212529'
            });

            window.location.href =
            res.data.redirect;

        }else{

            Swal.fire({
                icon:'error',
                title:'Authentication Failed',
                text:res.message,
                confirmButtonColor:'#212529'
            });

        }

    }catch(error){

        submitBtn.disabled = false;

        submitBtn.innerHTML = `
            VERIFY ACCESS KEYS
            <i class="bi bi-shield-lock-fill text-warning fs-5"></i>
        `;

        Swal.fire({
            icon:'error',
            title:'Network Error',
            text:'Unable to connect to server.'
        });

        console.log(error);
    }

});
// 3. RETRIEVAL ALERT MODAL FALLBACK HANDLER
document.getElementById('lnkTriggerPasswordRecovery').addEventListener('click', async function(e) {
    e.preventDefault();

    const result = await Swal.fire({
        title: 'Admin Password Recovery',
        text: 'Enter your admin email address',
        input: 'email',
        inputPlaceholder: 'admin@example.com',
        showCancelButton: true,
        confirmButtonText: 'Send Temporary Password',
        confirmButtonColor: '#212529',
        cancelButtonColor: '#6c757d'
    });

    if (!result.isConfirmed || !result.value) {
        return;
    }

    try {

        Swal.fire({
            title: 'Processing...',
            text: 'Generating temporary password',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        const response = await fetch('/api/index.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: '/admin-forgot-password',
                email: result.value
            })
        });

        const res = await response.json();

        if(res.success){

            Swal.fire({
                icon: 'success',
                title: 'Temporary Password Sent',
                text: res.message,
                confirmButtonColor: '#212529'
            });

        }else{

            Swal.fire({
                icon: 'error',
                title: 'Failed',
                text: res.message,
                confirmButtonColor: '#212529'
            });

        }

    } catch (error) {

        Swal.fire({
            icon: 'error',
            title: 'Network Error',
            text: 'Unable to connect to server'
        });

        console.error(error);
    }
});
    </script>