<?php
$auth =$headerAuth->check_if_user_is_log_in();
if(!$auth['success']){
    header('Location:/login');
    exit;
}

if($auth['is_seller']){
    header('Location:/seller/dashboard');
    exit;
}

include __DIR__."/../../../component/head.php";
?>

<!-- ELITE SAAS ONBOARDING FORM THEME -->
<style>
    :root {
        --sm-gold: #ef840a;
        --sm-dark: #0f0f0f;
        --sm-muted-bg: #f8f9fa;
        --sm-card-border: rgba(0, 0, 0, 0.06);
    }
    .onboarding-container {
        background-color: var(--sm-muted-bg);
        min-height: 100vh;
    }
    .step-badge {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: #e9ecef;
        color: #6c757d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }
    .step-item.active .step-badge {
        background-color: var(--sm-gold);
        color: white;
        box-shadow: 0 0 0 4px rgba(239, 132, 10, 0.15);
    }
    .step-item.completed .step-badge {
        background-color: var(--sm-dark);
        color: white;
    }
    .premium-input-card {
        border: 1px solid var(--sm-card-border);
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.015);
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--sm-gold) !important;
        box-shadow: 0 0 0 0.25rem rgba(239, 132, 10, 0.15) !important;
    }
    .type-selector-card {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }
    .type-selector-card:hover {
        border-color: #ced4da;
    }
    .type-radio-input:checked + .type-selector-card {
        border-color: var(--sm-gold);
        background-color: rgba(239, 132, 10, 0.02);
    }
    .wizard-step {
        display: none;
    }
    .wizard-step.active {
        display: block;
        animation: fadeInStep 0.4s ease-in-out forwards;
    }
    @keyframes fadeInStep {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="onboarding-container py-5">
    <div class="container-xl text-start">
        
        <!-- TOP BRAND ARCHITECTURE LOGO LAYOUT -->
        <div class="text-center mb-5">
            <h2 class="fw-black text-dark font-sans-serif">Become a Seller</h2>
            <p class="text-muted mx-auto small" style="max-width: 480px;">Complete the core profile declarations and verification document uploads to unlock your distributed market access paths.</p>
        </div>

        <div class="row justify-content-center g-4">
            
            <!-- LEFT PANEL: HORIZONTAL/VERTICAL STEPPERS SCHEMATIC INDEX -->
            <div class="col-lg-3">
                <div class="bg-white p-4 rounded-4 premium-input-card position-sticky" style="top: 24px;">
                    <div class="d-flex flex-row flex-lg-column justify-content-between gap-3" id="wizardStepperProgressDeck">
                        
                        <div class="step-item active d-flex align-items-center gap-2" id="stepIndicator-1">
                            <span class="step-badge">1</span>
                            <div class="d-none d-lg-block">
                                <h6 class="mb-0 fw-bold small">Identity Hub</h6>
                                <span class="text-muted x-small d-block" style="font-size:0.65rem;">Store details & slug</span>
                            </div>
                        </div>

                        <div class="step-item d-flex align-items-center gap-2" id="stepIndicator-2">
                            <span class="step-badge">2</span>
                            <div class="d-none d-lg-block">
                                <h6 class="mb-0 fw-bold small">Logistics & Escrow</h6>
                                <span class="text-muted x-small d-block" style="font-size:0.65rem;">Location & Bank routes</span>
                            </div>
                        </div>

                        <div class="step-item d-flex align-items-center gap-2" id="stepIndicator-3">
                            <span class="step-badge">3</span>
                            <div class="d-none d-lg-block">
                                <h6 class="mb-0 fw-bold small">Compliance Vault</h6>
                                <span class="text-muted x-small d-block" style="font-size:0.65rem;">KYC documentation</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- RIGHT PANEL: PRECISE WORKSPACE CONSOLE FOR DATA COLLECTION -->
            <div class="col-lg-7">
                <div class="bg-white p-4 p-md-5 rounded-4 premium-input-card">
                    
                    <form id="sellerRegistrationPayloadForm" enctype="multipart/form-data">
                        <input type="hidden" name="user_id" value="<?= $headerAuth->check_if_user_is_log_in()['data']['id'] ?>">
                        <!-- ========================================== -->
                        <div class="wizard-step active" id="wizardStepPane-1">
                            <h4 class="fw-bold text-dark font-sans-serif mb-1">Store Front Configurations</h4>
                            <p class="text-muted small mb-4">Provide clear branding metrics for your storefront interface appearance layer.</p>

                            <!-- BUSINESS OPERATION TYPE MAPPING CARDS -->
                            <div class="mb-4">
                                <label class="form-label text-muted fw-bold font-monospace text-uppercase" style="font-size: 0.65rem;">Business Operational Model</label>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="position-relative d-block">
                                            <input type="radio" name="business_type" value="individual" class="position-absolute opacity-0 type-radio-input" checked>
                                            <div class="p-3 type-selector-card text-center">
                                                <i class="bi bi-person text-warning fs-3 mb-1 d-block"></i>
                                                <span class="fw-bold text-dark d-block small">Individual / Retailer</span>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <label class="position-relative d-block">
                                            <input type="radio" name="business_type" value="company" class="position-absolute opacity-0 type-radio-input">
                                            <div class="p-3 type-selector-card text-center">
                                                <i class="bi bi-building-fill text-warning fs-3 mb-1 d-block"></i>
                                                <span class="fw-bold text-dark d-block small">Registered Entity</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- STORE NAME & SLUG COUPLING GENERATOR -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted fw-bold small mb-1">Store Interface Name *</label>
                                    <input type="text" name="store_name" id="fieldStoreNameInput" class="form-control bg-light border-light-subtle text-dark py-2" placeholder="e.g., Apex Tech Core" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted fw-bold small mb-1">Store Routing Slug (Automated) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-light-subtle font-monospace small">/shop/</span>
                                        <input type="text" name="store_slug" id="fieldStoreSlugOutput" class="form-control bg-light border-light-subtle text-dark font-monospace fw-bold py-2" readonly required>
                                    </div>
                                </div>
                            </div>

                            <!-- CORPORATE LEGAL BUSINESS DYNAMIC BLOCK -->
                            <div class="mb-3 d-none" id="corporateLegalInputContainer">
                                <label class="form-label text-muted fw-bold small mb-1">Registered Enterprise Corporate Name *</label>
                                <input type="text" name="business_name" id="fieldBusinessNameInput" class="form-control bg-light border-light-subtle text-dark py-2" placeholder="e.g., Apex Technology Distribution Solutions Ltd">
                            </div>

                            <!-- CONTACT CHANNELS -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted fw-bold small mb-1">Public Merchant Mail Address</label>
                                    <input type="email" name="email" class="form-control bg-light border-light-subtle text-dark py-2" placeholder="merchant@yourdomain.com">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted fw-bold small mb-1">Logistics Escalation Phone Line</label>
                                    <input type="tel" name="phone" class="form-control bg-light border-light-subtle text-dark py-2" placeholder="+234 810 000 0000">
                                </div>
                            </div>

                            <!-- BRAND COMPOSITION MEDIA HOOKS -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted fw-bold small mb-1">Storefront Logo Asset (1:1 Square)</label>
                                    <input type="file" name="logo_file" class="form-control bg-light border-light-subtle text-dark small" accept="image/*">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted fw-bold small mb-1">Landscape Banner Showcase Asset</label>
                                    <input type="file" name="banner_file" class="form-control bg-light border-light-subtle text-dark small" accept="image/*">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-muted fw-bold small mb-1">Marketplace Bio Description Summary</label>
                                <textarea name="description" class="form-control bg-light border-light-subtle text-dark small" rows="3" placeholder="Outline your product specialties, logistical timeline capabilities, and warranty policies..."></textarea>
                            </div>

                            <div class="text-end">
                                <button type="button" class="btn btn-dark fw-bold px-4 py-2 rounded-3 wizard-nav-btn" data-target-step="2">
                                    Proceed to Logistics &rarr;
                                </button>
                            </div>
                        </div>

                        <!-- ========================================== -->
                        <!-- STEP MODULE 2: PHYSICAL & ESCROW ENDPOINTS -->
                        <!-- ========================================== -->
                        <div class="wizard-step" id="wizardStepPane-2">
                            <h4 class="fw-bold text-dark font-sans-serif mb-1">Fulfillment Node & Escrow Paths</h4>
                            <p class="text-muted small mb-4">Set up your fulfillment warehouse location parameters and verified financial routing accounts.</p>

                            <!-- GEOGRAPHIC ROUTING MATRIX CONTAINER -->
                            <h6 class="text-dark fw-bold mb-2 small font-monospace text-uppercase" style="letter-spacing:0.5px;">Logistics Origins</h6>
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label text-muted small mb-1">Country Node *</label>
                                    <input type="text" name="country" class="form-control bg-light border-light-subtle text-dark py-2" value="Nigeria" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted small mb-1">Region / State *</label>
                                    <input type="text" name="state" class="form-control bg-light border-light-subtle text-dark py-2" placeholder="e.g., Lagos" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted small mb-1">Operational City *</label>
                                    <input type="text" name="city" class="form-control bg-light border-light-subtle text-dark py-2" placeholder="e.g., Ikeja" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-muted small mb-1">Full Physical Warehouse Address *</label>
                                <textarea name="address" class="form-control bg-light border-light-subtle text-dark small" rows="2" placeholder="Specify complete package dropoff/pickup facility node metrics..." required></textarea>
                            </div>

                            <!-- ESCROW FINANCING CHANNELS LEDGER -->
                            <hr class="my-4 opacity-5">
                            <h6 class="text-dark fw-bold mb-2 small font-monospace text-uppercase" style="letter-spacing:0.5px;">Settlement Routing Ledger</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label text-muted small mb-1">Financial Clearing Bank *</label>
                                    <input type="text" name="bank_name" class="form-control bg-light border-light-subtle text-dark py-2" placeholder="e.g., GTBank / Zenith Bank" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted small mb-1">Account Holder Name *</label>
                                    <input type="text" name="account_name" class="form-control bg-light border-light-subtle text-dark py-2" placeholder="e.g., John Doe Retail Enterprises" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted small mb-1">Clearing Account Number *</label>
                                    <input type="text" name="account_number" class="form-control bg-light border-light-subtle text-dark py-2 font-monospace fw-bold" placeholder="10-digit NUBAN string" maxlength="20" required>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary fw-bold px-4 py-2 rounded-3 wizard-nav-btn" data-target-step="1">&larr; Back</button>
                                <button type="button" class="btn btn-dark fw-bold px-4 py-2 rounded-3 wizard-nav-btn" data-target-step="3">Proceed to Compliance &rarr;</button>
                            </div>
                        </div>

                        <!-- ========================================== -->
                        <!-- STEP MODULE 3: COMPLIANCE ENVELOPE VAULT   -->
                        <!-- ========================================== -->
                        <div class="wizard-step" id="wizardStepPane-3">
                            <h4 class="fw-bold text-dark font-sans-serif mb-1">Compliance & KYC Escrow Vault</h4>
                            <p class="text-muted small mb-4">Upload clean, legible legal tracking credentials to confirm infrastructure alignment parameters.</p>

                            <div class="p-4 rounded-4 bg-light border border-light-subtle mb-4">
                                <div class="row g-3">
                                    <div class="col-md-5">
                                        <label class="form-label text-muted fw-bold small mb-1">Document Classification *</label>
                                        <select name="document_type" class="form-select bg-white border-light-subtle text-dark" required>
                                            <option value="national_id" selected>National Identity Card</option>
                                            <option value="passport">International Passport Page</option>
                                            <option value="drivers_license">Driver's License Matrix</option>
                                            <option value="business_certificate">Corporate CAC Certificate (Company model)</option>
                                            <option value="utility_bill">Utility Bill (Residential Address Proof)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-7">
                                        <label class="form-label text-muted fw-bold small mb-1">Upload Digital Evidence Asset (PDF, PNG, JPG) *</label>
                                        <input type="file" name="document_file" class="form-control bg-white border-light-subtle text-dark" required>
                                        <span class="text-muted x-small d-block mt-1" style="font-size:0.68rem;">Ensure boundaries and textual nodes are entirely readable without glare distortion.</span>
                                    </div>
                                </div>
                            </div>

                            <!-- REFERRAL LINKAGE PROMPT OVERLAYS -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label text-muted small mb-1">Optional Ecosystem Referral Code</label>
                                    <input type="text" name="referred_by" class="form-control bg-light border-light-subtle text-dark font-monospace small" placeholder="e.g., REF-40291">
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="complianceTermsAgreementCheck" required>
                                <label class="form-check-label text-muted small text-start d-block" for="complianceTermsAgreementCheck">
                                    I completely authorize Shopmart Logistics Engine to analyze these records against internal validation nodes to activate storefront distribution privileges.
                                </label>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary fw-bold px-4 py-2 rounded-3 wizard-nav-btn" id="btnBackToStepTwo" data-target-step="2">&larr; Back</button>
                                <button type="submit" class="btn btn-warning text-white fw-bold px-5 py-2.5 rounded-3 shadow-sm d-flex align-items-center gap-2" id="btnSubmitRegistrationPayload">
                                    DEPLOY MERCHANT PIPELINE <i class="bi bi-rocket-takeoff-fill"></i>
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>
</div>

<footer class="bg-dark text-white pt-5 pb-3">
    <div class="container-xl">
        <div class="row align-items-center text-center small text-light-50">
            <div class="col-md-6 text-md-start mb-2 mb-md-0">
                <p class="mb-0">&copy; 2026 SHOPMART E-Commerce Logistics Group.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-0 text-muted" style="font-size: 0.75rem;">All operations comply with distributed digital commerce tracking acts.</p>
            </div>
        </div>
    </div>
</footer>

<!-- SYSTEM DEPENDENCY BINDING STACKS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/scrollreveal"></script>

<script>
// 1. STEP NAVIGATION MECHANICS & INPUT CHECKS
document.querySelectorAll('.wizard-nav-btn').forEach(buttonAction => {
    buttonAction.addEventListener('click', function() {
        const targetStepIndex = parseInt(this.getAttribute('data-target-step'));
        const currentActiveStep = document.querySelector('.wizard-step.active');
        
        // Form Validation Guard before advancing forward
        if (targetStepIndex > parseInt(currentActiveStep.id.slice(-1))) {
            const currentInputsCollection = currentActiveStep.querySelectorAll('[required]');
            let checksPassed = true;
            
            currentInputsCollection.forEach(input => {
                if (!input.value.trim() || !input.checkValidity()) {
                    input.classList.add('is-invalid');
                    checksPassed = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });
            
            if (!checksPassed) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete Fields Detected',
                    text: 'Please populate all highlighted metric parameters completely before advancing.',
                    confirmButtonColor: '#ffc107',
                    toast: true, position: 'top-end', showConfirmButton: false, timer: 3000
                });
                return;
            }
        }

        // Change Active Viewport State Panels
        document.querySelectorAll('.wizard-step').forEach(stepPane => stepPane.classList.remove('active'));
        document.getElementById(`wizardStepPane-${targetStepIndex}`).classList.add('active');

        // Manage Sidebar Indicator Steps Array
        document.querySelectorAll('.step-item').forEach((indicator, index) => {
            const trackingIndex = index + 1;
            indicator.classList.remove('active', 'completed');
            if (trackingIndex === targetStepIndex) {
                indicator.classList.add('active');
            } else if (trackingIndex < targetStepIndex) {
                indicator.classList.add('completed');
            }
        });
    });
});

// 2. AUTOMATIC STORE SLUG MATRIX STRING SYNCHRONIZATION
const fieldStoreNameInput = document.getElementById('fieldStoreNameInput');
const fieldStoreSlugOutput = document.getElementById('fieldStoreSlugOutput');

fieldStoreNameInput.addEventListener('input', function() {
    const rawValue = this.value;
    const computedSlug = rawValue
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '') // Strip out irregular character blocks
        .replace(/\s+/g, '-')         // Convert whitespace gaps into standard clean hyphen marks
        .replace(/-+/g, '-');         // Avoid sequential repeating hyphens
    fieldStoreSlugOutput.value = computedSlug;
});

// 3. TOGGLE LEGAL STRUCTURAL BLOCKS FOR CORPORATIONS
const corporateLegalInputContainer = document.getElementById('corporateLegalInputContainer');
const fieldBusinessNameInput = document.getElementById('fieldBusinessNameInput');

document.querySelectorAll('input[name="business_type"]').forEach(radioInputNode => {
    radioInputNode.addEventListener('change', function() {
        if (this.value === 'company') {
            corporateLegalInputContainer.classList.remove('d-none');
            fieldBusinessNameInput.setAttribute('required', 'required');
        } else {
            corporateLegalInputContainer.classList.add('d-none');
            fieldBusinessNameInput.removeAttribute('required');
            fieldBusinessNameInput.value = '';
        }
    });
});

// 4. PREPARATION AND ASYNC DISPATCH OF CORE MULTIPART DATA PAYLOAD
document.getElementById('sellerRegistrationPayloadForm')
.addEventListener('submit', async function(e){

    e.preventDefault();

    const btn =
    document.getElementById(
        'btnSubmitRegistrationPayload'
    );

    if(
        !document.getElementById(
            'complianceTermsAgreementCheck'
        ).checked
    ){
        Swal.fire({
            icon:'warning',
            title:'Terms Required',
            text:'Please accept seller terms.'
        });

        return;
    }

    btn.disabled = true;

    btn.innerHTML = `
    <span class="spinner-border spinner-border-sm"></span>
    Creating Seller Account...
    `;

    try{

        const formData =
        new FormData(this);

        formData.append(
            'action',
            '/register-seller'
        );

        const response = await fetch(
            '<?= $company_info["server"] ?>',
            {
                method:'POST',
                body:formData
            }
        );

        const res =
        await response.json();

        btn.disabled = false;

        btn.innerHTML = `
        DEPLOY MERCHANT PIPELINE
        <i class="bi bi-rocket-takeoff-fill"></i>
        `;

        if(res.success){

            await Swal.fire({
                icon:'success',
                title:'Seller Registration Successful',
                text:res.message,
                confirmButtonColor:'#ffc107'
            });

            window.location.href =
            res.data.redirect;

        }else{

            Swal.fire({
                icon:'error',
                title:'Registration Failed',
                text:res.message
            });

        }

    }catch(error){

        btn.disabled = false;

        btn.innerHTML = `
        DEPLOY MERCHANT PIPELINE
        <i class="bi bi-rocket-takeoff-fill"></i>
        `;

        Swal.fire({
            icon:'error',
            title:'Network Error',
            text:'Unable to connect to server.'
        });

        console.log(error);

    }

});
// Component Entrance Animations Setup
ScrollReveal().reveal('.premium-input-card', { delay: 150, duration: 500, origin: 'bottom', distance: '15px' });
</script>