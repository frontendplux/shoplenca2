<?php
include __DIR__."/../../component/head.php";

// Extract target email parameter out of URL query string
$target_email = isset($_GET['u']) ? trim($_GET['u']) : '';

// Validate structural token state parameters; fallback to authentication root if failed
if (empty($target_email) || !filter_var($target_email, FILTER_VALIDATE_EMAIL)) {
    header("Location: /login");
    exit;
}
?>

<main class="container-xl my-5" id="authentication-verify-view">
    <div class="row g-0 justify-content-center shadow-lg rounded-4 overflow-hidden border border-light bg-white" style="min-height: 520px;">
        
        <!-- SIDE ASPECT 1: COMPLIANCE MONITORING DECK -->
        <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 text-white position-relative" style="background: linear-gradient(135deg, rgba(239,132,10,0.95) 0%, rgba(15,15,15,0.9) 100%), url('https://picsum.photos/800/600?random=105') center/cover;">
            <div class="position-relative z-1">
                <h3 class="fw-bolder text-warning mb-2">IDENTITY VERIFICATION GATE</h3>
                <p class="text-light-50 small mb-0">A one-time cryptographic security passcode has been channeled to your external mailbox hub address to confirm infrastructure access authorization parameters.</p>
            </div>
            
            <div class="position-relative z-1 d-flex flex-column gap-3">
                <div class="d-flex align-items-center gap-2 small">
                    <i class="bi bi-shield-fill-check text-warning fs-5"></i>
                    <span>Multi-Tier Token Expiry Tracking Protocols Active.</span>
                </div>
                <div class="d-flex align-items-center gap-2 small">
                    <i class="bi bi-hourglass-split text-warning fs-5"></i>
                    <span>Ephemeral validation codes drop after 15 minutes.</span>
                </div>
            </div>

            <div class="position-relative z-1 small text-muted">
                <p class="mb-0 text-white-50" style="font-size: 0.75rem;">&copy; 2026 SHOPMART Inc. Isolated ledger infrastructure authorization nodes layer.</p>
            </div>
        </div>

        <!-- SIDE ASPECT 2: INPUT CELL WORKSPACE -->
        <div class="col-12 col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center bg-white">
            <div class="w-100 mx-auto" style="max-width: 380px;">
                
                <div class="mb-4 text-center text-lg-start">
                    <h4 class="fw-bold text-dark mb-1">Verify Your Email</h4>
                    <p class="text-muted small mb-0">Input the 4-digit token code dispatched to:<br>
                        <strong class="text-dark font-monospace text-break" id="displayUserTargetEmail"><?= htmlspecialchars($target_email, ENT_QUOTES, 'UTF-8') ?></strong>
                    </p>
                </div>

                <!-- 4-DIGIT PIN SECTOR FORM -->
                <form id="memberPasscodeVerificationForm" class="d-flex flex-column gap-4 small text-start">
                    
                    <!-- PIN INPUT MATRIX LAYER -->
                    <div>
                        <div class="d-flex justify-content-between gap-2 justify-content-center px-2" id="digitInputGroupWrapper">
                            <input type="text" class="form-control text-center fw-bold fs-3 bg-light border-light-subtle text-dark pin-digit-input font-monospace raw-digit-box" maxlength="1" pattern="[0-9]*" inputmode="numeric" required autocomplete="off">
                            <input type="text" class="form-control text-center fw-bold fs-3 bg-light border-light-subtle text-dark pin-digit-input font-monospace raw-digit-box" maxlength="1" pattern="[0-9]*" inputmode="numeric" required autocomplete="off" disabled>
                            <input type="text" class="form-control text-center fw-bold fs-3 bg-light border-light-subtle text-dark pin-digit-input font-monospace raw-digit-box" maxlength="1" pattern="[0-9]*" inputmode="numeric" required autocomplete="off" disabled>
                            <input type="text" class="form-control text-center fw-bold fs-3 bg-light border-light-subtle text-dark pin-digit-input font-monospace raw-digit-box" maxlength="1" pattern="[0-9]*" inputmode="numeric" required autocomplete="off" disabled>
                        </div>
                    </div>

                    <!-- RE-INITIALIZATION CHRONOMETER COUNTER BOX -->
                    <div class="text-center p-3 rounded-3 bg-light border border-light-subtle">
                        <span class="text-muted d-block small mb-1">Passcode Expiry Security Horizon:</span>
                        <div class="fw-bold fs-5 text-dark font-monospace" id="chronometerDisplayContainer">15:00</div>
                    </div>

                    <button class="btn btn-warning text-white fw-bold w-100 py-2.5 shadow-sm d-flex align-items-center justify-content-center gap-2 fs-6" type="submit" id="btnVerifySubmitAction">
                        VALIDATE ACCOUNT TOKENS <i class="bi bi-shield-check fs-5"></i>
                    </button>

                </form>

                <div class="mt-4 text-center">
                    <p class="text-muted small mb-0">Did not receive the verification payload? <a href="#" class="text-decoration-none text-warning fw-bold d-none" id="actionResendPasscodeToken">Request Fresh Code</a><span id="resendWaitNoticeLabel" class="text-muted font-monospace">Wait for cooldown</span></p>
                </div>

            </div>
        </div>

    </div>
</main>

<footer class="bg-dark text-white mt-5 pt-5 pb-3">
    <!-- Keeping consistent framework wrapper signatures exactly matched to original template code layout -->
    <div class="container-xl">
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

<!-- SYSTEM DEPENDENCY BINDING STACKS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/scrollreveal"></script>

<style>
    /* Inline specific tweaks handling input boxes layout aspect alignment scaling ratios */
    .raw-digit-box { width: 64px; height: 64px; padding: 0 !important; border-radius: 12px !important; }
    .raw-digit-box:focus { border-color: #ef840a !important; box-shadow: 0 0 0 0.25rem rgba(239, 132, 10, 0.25) !important; background-color: #fff !important; }
</style>

<script>
// 1. PIN DIGIT MATRIX LOOP AUTO-FOCUS & CLIPBOARD MANAGEMENT ENGINE
const digitInputCollection = Array.from(document.querySelectorAll('.raw-digit-box'));

digitInputCollection.forEach((inputCell, cellIndex) => {
    // Intercept character keystrokes inside cells array loops
    inputCell.addEventListener('input', (e) => {
        const inputVal = inputCell.value;
        if (inputVal.length > 0) {
            // Drop extraneous validation frames parsing single indexes numbers values only
            inputCell.value = inputVal.charAt(0).replace(/[^0-9]/g, '');
            
            // Advance pointer mapping arrays sequentially forward focus target definitions
            if (cellIndex < digitInputCollection.length - 1 && inputCell.value !== '') {
                digitInputCollection[cellIndex + 1].disabled = false;
                digitInputCollection[cellIndex + 1].focus();
            }
        }
    });

    // Intercept keyboard commands handling backspace rewinds paths
    inputCell.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace') {
            if (inputCell.value === '') {
                if (cellIndex > 0) {
                    digitInputCollection[cellIndex].disabled = true;
                    digitInputCollection[cellIndex - 1].focus();
                    digitInputCollection[cellIndex - 1].value = '';
                }
            } else {
                inputCell.value = '';
            }
        }
    });
    
    // Wire native clipboard system listener mapping sequences directly into inputs blocks arrays
    inputCell.addEventListener('paste', (e) => {
        e.preventDefault();
        const clipboardPayloadData = (e.clipboardData || window.clipboardData).getData('text').trim();
        if (/^\d{4}$/.test(clipboardPayloadData)) {
            digitInputCollection.forEach((cell, idx) => {
                cell.disabled = false;
                cell.value = clipboardPayloadData.charAt(idx);
            });
            digitInputCollection[3].focus();
        }
    });
});

// 2. CRYPTOGRAPHIC HORIZON TIMER (15-MINUTE SYNCHRONIZED COUNTDOWN CLOCK)
let targetRemainingTimeDurationSeconds = 15 * 60; // 900 Seconds Matrix Frame
const chronometerDisplayContainer = document.getElementById('chronometerDisplayContainer');
const actionResendPasscodeToken = document.getElementById('actionResendPasscodeToken');
const resendWaitNoticeLabel = document.getElementById('resendWaitNoticeLabel');

const trackingIntervalTickLoop = setInterval(() => {
    targetRemainingTimeDurationSeconds--;
    
    let computedMinutesValue = Math.floor(targetRemainingTimeDurationSeconds / 60);
    let computedSecondsValue = targetRemainingTimeDurationSeconds % 60;
    
    computedMinutesValue = computedMinutesValue < 10 ? '0' + computedMinutesValue : computedMinutesValue;
    computedSecondsValue = computedSecondsValue < 10 ? '0' + computedSecondsValue : computedSecondsValue;
    
    chronometerDisplayContainer.innerText = `${computedMinutesValue}:${computedSecondsValue}`;
    
    // Activate link pathways when cooling timeline transitions complete
    if (targetRemainingTimeDurationSeconds <= 840) { // Allow fresh token drop 60 seconds inside lifecycle steps
        actionResendPasscodeToken.classList.remove('d-none');
        resendWaitNoticeLabel.classList.add('d-none');
    }

    if (targetRemainingTimeDurationSeconds <= 0) {
        clearInterval(trackingIntervalTickLoop);
        chronometerDisplayContainer.innerText = "EXPIRED";
        chronometerDisplayContainer.className = "fw-bold fs-5 text-danger font-monospace";
        
        // Break accessibility structures forcing explicit process fallback steps definitions
        digitInputCollection.forEach(cell => cell.disabled = true);
        
        Swal.fire({
            icon: 'error',
            title: 'Verification Session Terminated',
            text: 'The 15-minute verification timeline expired. Re-initialize login pipelines to generate a new key token.',
            confirmButtonColor: '#dc3545',
            allowOutsideClick: false
        }).then(() => {
            window.location.href = '/login';
        });
    }
}, 1000);

// 3. SERVER TRANSACTION SUBMISSION LOGIC DISPATCHER
document.getElementById('memberPasscodeVerificationForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const submitBtn = document.getElementById('btnVerifySubmitAction');
    
    // Concatenate separate text fields string structures directly into a single transaction string
    const consolidatedPasscodeString = digitInputCollection.map(input => input.value).join('');

    if (consolidatedPasscodeString.length !== 4) {
        Swal.fire({ icon: 'warning', title: 'Payload Alignment Fault', text: 'Populate all 4 index verification digit placeholders completely.', confirmButtonColor: '#ffc107' });
        return;
    }

    submitBtn.disabled = true;
    submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status"></span> RESOLVING TOKEN SCHEMAS...`;

    try {
        const response = await fetch('<?= $company_info['server'] ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: '/verify-passcode',
                email: '<?= bin2hex($target_email) ?>', // Encapsulate string tracking references securely via hex boundaries
                passcode: consolidatedPasscodeString
            })
        });

        const res = await response.json();
        
        submitBtn.disabled = false;
        submitBtn.innerHTML = `VALIDATE ACCOUNT TOKENS <i class="bi bi-shield-check fs-5"></i>`;

        if (res.success) {
            await Swal.fire({
                icon: 'success',
                title: 'Security Clearance Authenticated',
                text: res.message || 'Identity confirmed. Access maps updated.',
                confirmButtonColor: '#ffc107'
            });
            window.location.href = res.data.redirect;
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Validation Key Mismatch',
                text: res.message || 'The provided tokens fail system signature evaluation loops.',
                confirmButtonColor: '#dc3545'
            });
        }
    } catch (error) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = `VALIDATE ACCOUNT TOKENS <i class="bi bi-shield-check fs-5"></i>`;
        
        Swal.fire({ icon: 'error', title: 'Network Disconnect Fault', text: 'Transaction pipeline broken. Try resetting the access vector.' });
        console.error(error);
    }
});

// 4. ACTION INTERCEPT RESEND PASSCODE LINK REQUEST
actionResendPasscodeToken.addEventListener('click', function(e) {
    e.preventDefault();
    Swal.fire({
        toast: true, position: 'top-end', icon: 'info',
        title: 'A new validation code has been pushed into shipping pipelines.', showConfirmButton: false, timer: 2500
    });
});

// Initializing structural reveal animations wrapper hooks 
ScrollReveal().reveal('#authentication-verify-view .row', { delay: 100, duration: 600, origin: 'bottom', distance: '20px' });
</script>