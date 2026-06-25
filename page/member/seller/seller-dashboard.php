<?php
$auth =$headerAuth->check_if_user_is_log_in();
if(!$auth['success']){
    header('Location:/login');
    exit;
}

if(!$auth['is_seller']){
    header('Location:/seller-auth');
    exit;
}
$store= $auth['seller_data'];
include __DIR__."/../../../component/head.php";
$verification_status = "m"; // pending, verified, rejected
?>

<?php
// Enhanced State Banner Engine for Unverified Logged-In Sessions
// Checked against your existing $verification_status variable
if ($verification_status !== 'verified'): 
?>
    <!-- MERCHANT VERIFICATION WARNING PIPELINE INFRASTRUCTURE -->
   <div class="p-3 container">
     <div class="border-0 bg-warning bg-opacity-10 rounded-4 p-4 mt-3" id="merchant-restriction-banner" style="border-left: 5px solid #ef840a !important;">
        <div class="row align-items-center">
            <!-- Icon Core Column -->
            <div class="col-auto">
                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 52px; height: 52px;">
                    <i class="bi bi-exclamation-shield-fill fs-4 text-warning" style="filter: brightness(0.65);"></i>
                </div>
            </div>
            
            <!-- Message Details Column -->
            <div class="col text-start">
                <h5 class="fw-black text-dark font-sans-serif mb-1">Marketplace Indexing Suspended</h5>
                <p class="text-secondary small mb-0 long-prose">
                    Your merchant identification pipeline is currently under review. While you can build out your catalog, manage SKUs, and configure settings, <strong class="text-dark">none of your products will appear live on the public market surfaces</strong> until your KYC application is completely approved by compliance teams.
                </p>
            </div>
            
            <!-- Action Redirect Column -->
            <div class="col-12 col-md-auto text-md-end">
                <a href="#compliance-verification" class="btn btn-dark fw-bold px-4 py-2 rounded-3 text-white font-sans-serif btn-sm shadow-sm transition-all" onclick="Swal.fire({icon: 'info', title: 'KYC Document Vault', text: 'Redirecting to your secure compliance identity stream for document evaluation routing...'});">
                    <i class="bi bi-file-earmark-lock2-fill me-1"></i> Finalize KYC Identity Verification
                </a>
            </div>
        </div>
    </div>
   </div>
<?php endif; ?>
<!-- ADVANCED SAAS SELLER CONSOLE LAYOUT DESIGN -->
<style>
    :root {
        --sm-merchant-orange: #ef840a;
        --sm-merchant-dark: #0f0f0f;
        --sm-canvas-gray: #f4f5f7;
        --sm-glass-border: rgba(0, 0, 0, 0.05);
    }
    body {
        background-color: var(--sm-canvas-gray);
    }
    /* Explicit visual separation forcing isolated card containers */
    .dashboard-isolated-aside {
        background-color: #ffffff;
        border: 1px solid var(--sm-glass-border);
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.02);
        padding: 24px;
    }
    .dashboard-isolated-main {
        background-color: #ffffff;
        border: 1px solid var(--sm-glass-border);
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.02);
        padding: 32px;
    }
    .seller-nav-node {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: #4b5563;
        font-weight: 600;
        text-decoration: none;
        border-radius: 12px;
        transition: all 0.2s ease-in-out;
    }
    .seller-nav-node:hover {
        background-color: rgba(239, 132, 10, 0.06);
        color: var(--sm-merchant-orange);
    }
    .seller-nav-node.active {
        background-color: var(--sm-merchant-dark);
        color: #ffffff;
    }
    .seller-nav-node.active .bi {
        color: var(--sm-merchant-orange) !important;
    }
    .telemetry-micro-card {
        border: 1px solid var(--sm-glass-border);
        border-radius: 14px;
        background-color: #ffffff;
        transition: transform 0.2s;
    }
    .telemetry-micro-card:hover {
        transform: translateY(-2px);
    }
</style>

<div class="container-xl my-4 my-lg-5 animate-fade-in" id="shopmart-seller-workspace">
    <!-- TOP STATUS TIER & NOTIFICATION BAR -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 p-3 bg-white rounded-4 border border-light-subtle">
        <div class="d-flex align-items-center gap-3 text-start">
            <button class="btn btn-dark p-2 d-lg-none rounded-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSellerSidebar" aria-controls="mobileSellerSidebar" title="Toggle Navigation Panel">
                <i class="bi bi-grid-fill text-warning fs-5"></i>
            </button>
            <div>
                <h5 class="fw-black text-dark font-sans-serif mb-0.5"><?= htmlspecialchars($store['store_name']) ?></h5>
                <span class="text-muted small"><?= htmlspecialchars($store['description']) ?></span>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php if($verification_status === 'verified'): ?>
                <span class="badge bg-success-subtle text-success fw-bold font-monospace px-3 py-2 rounded-pill"><i class="bi bi-patch-check-fill me-1"></i> VERIFIED MERCHANT NODE</span>
            <?php else: ?>
                <span class="badge bg-warning-subtle text-warning fw-bold font-monospace px-3 py-2 rounded-pill"><i class="bi bi-hourglass-split me-1"></i> EVALUATION_PENDING</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        
        <!-- ======================================================= -->
        <!-- ASIDE VIEWPORT CONTAINER: ENTIRELY ISOLATED & DISTINCT -->
        <!-- ======================================================= -->
        <aside class="col-lg-3 d-none d-lg-block text-start">
            <div class="dashboard-isolated-aside sticky-top" style="top: 24px; z-index: 10;">
                
                <!-- Quick Store Metrics Unit -->
                <div class="p-3 bg-light rounded-3 border border-light-subtle mb-4">
                    <span class="text-muted d-block font-monospace x-small text-uppercase mb-1" style="font-size:0.65rem;">Live Performance</span>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-star-fill text-warning"></i>
                        <span class="fw-bold text-dark font-monospace">4.85</span>
                        <span class="text-muted x-small">(240 Orders processed)</span>
                    </div>
                </div>

                <!-- Core Navigation Action Grid -->
                <nav class="d-flex flex-column gap-1.5 small">
                    <span class="text-muted font-monospace text-uppercase px-3 mb-1.5 d-block" style="font-size:0.65rem; letter-spacing:1px;">General Tracking</span>
                    
                    <a href="#control-panel" class="seller-nav-node active">
                        <i class="bi bi-speedometer2 fs-5 text-muted"></i> Control Center
                    </a>
                    <a href="#product-vault" class="seller-nav-node">
                        <i class="bi bi-boxes fs-5 text-muted"></i> Product Catalog
                    </a>
                    <a href="#orders-ledger" class="seller-nav-node">
                        <i class="bi bi-receipt-cutoff fs-5 text-muted"></i> Order Processing
                    </a>
                    <a href="#earnings-ledger" class="seller-nav-node">
                        <i class="bi bi-wallet2 fs-5 text-muted"></i> Payouts & Escrow
                    </a>

                    <div class="border-top my-3"></div>
                    <span class="text-muted font-monospace text-uppercase px-3 mb-1.5 d-block" style="font-size:0.65rem; letter-spacing:1px;">Identity Settings</span>

                    <a href="#store-profile" class="seller-nav-node">
                        <i class="bi bi-sliders2-vertical fs-5 text-muted"></i> Store Settings
                    </a>
                    <a href="#compliance-verification" class="seller-nav-node">
                        <i class="bi bi-shield-lock-fill fs-5 text-muted"></i> KYC Documents
                    </a>

                    <div class="border-top my-2 pt-2"></div>
                    <a href="/member/dashboard" class="seller-nav-node text-warning bg-warning bg-opacity-10 mb-1">
                        <i class="bi bi-arrow-left-right fs-5 text-warning"></i> Switch to Buyer
                    </a>
                    <a href="/logout" class="seller-nav-node text-danger">
                        <i class="bi bi-box-arrow-right fs-5 text-danger"></i> Close Console
                    </a>
                </nav>
            </div>
        </aside>

        <!-- ======================================================= -->
        <!-- MAIN MAIN CONTENT WORKSPACE: DETACHED AND SELF-CONTAINED-->
        <!-- ======================================================= -->
        <main class="col-12 col-lg-9 text-start">
            <div class="dashboard-isolated-main">
                
                <!-- SUMMARY STATS OVERVIEW DECK -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-md-3">
                        <div class="p-3 telemetry-micro-card">
                            <span class="text-muted d-block font-monospace text-uppercase mb-1" style="font-size: 0.65rem;">Gross Sales Volume</span>
                            <h4 class="fw-black text-dark mb-0 font-monospace">$48,250.00</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="p-3 telemetry-micro-card">
                            <span class="text-muted d-block font-monospace text-uppercase mb-1" style="font-size: 0.65rem;">Cleared Earnings</span>
                            <h4 class="fw-black text-success mb-0 font-monospace">$39,120.45</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="p-3 telemetry-micro-card">
                            <span class="text-muted d-block font-monospace text-uppercase mb-1" style="font-size: 0.65rem;">Active Dispatches</span>
                            <h4 class="fw-black text-warning mb-0 font-monospace">18 <span class="fs-6 fw-normal text-muted">Units</span></h4>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="p-3 telemetry-micro-card">
                            <span class="text-muted d-block font-monospace text-uppercase mb-1" style="font-size: 0.65rem;">Total Catalog Scope</span>
                            <h4 class="fw-black text-dark mb-0 font-monospace">114 <span class="fs-6 fw-normal text-muted">SKUs</span></h4>
                        </div>
                    </div>
                </div>

                <!-- WORKSPACE HEADLINE CONTROLS TIER -->
                <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-3 mb-4 gap-3">
                    <div>
                        <h4 class="fw-bold text-dark font-sans-serif mb-1">Ecosystem Catalog Inventory</h4>
                        <p class="text-muted small mb-0">Monitor active physical stock limits across server zones.</p>
                    </div>
                    <button class="btn btn-warning text-white fw-bold px-4 py-2 rounded-3 d-flex align-items-center gap-2 shadow-sm font-sans-serif" id="actionBtnInitializeNewProduct">
                        <i class="bi bi-plus-circle-fill fs-5"></i> INJECT NEW PRODUCT SKU
                    </button>
                </div>

                <!-- ADAPTIVE DATA TABLE COMPONENT -->
                <div class="table-responsive border rounded-3 bg-white">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-uppercase font-monospace text-muted" style="font-size: 0.72rem;">
                            <tr>
                                <th scope="col" class="ps-3 py-3">Product Specification Identity</th>
                                <th scope="col" class="py-3">Stock Units</th>
                                <th scope="col" class="py-3">Unit Price Tag</th>
                                <th scope="col" class="py-3">Aggregate Sales</th>
                                <th scope="col" class="py-3">Status</th>
                                <th scope="col" class="pe-3 py-3 text-end">Operational Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Product Row Entry 1 -->
                            <tr>
                                <td class="ps-3 py-3">
                                    <div class="d-flex align-items-center gap-2.5">
                                        <img src="https://picsum.photos/100/100?random=40" class="rounded border border-light-subtle object-fit-cover" style="width: 42px; height: 42px;" alt="SKU Visual Node">
                                        <div>
                                            <span class="fw-bold text-dark d-block">Quantum Sound Over-Ear Headphones</span>
                                            <span class="text-muted font-monospace x-small" style="font-size: 0.68rem;">SKU: #SM-85942-X</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="fw-bold font-monospace text-dark">42</span> <span class="text-muted x-small">Available</span></td>
                                <td><span class="fw-bold font-monospace text-dark">$189.00</span></td>
                                <td><span class="text-muted font-monospace">180 Sold</span></td>
                                <td><span class="badge bg-success-subtle text-success border border-success border-opacity-10 fw-bold rounded-pill">Active</span></td>
                                <td class="pe-3 text-end">
                                    <div class="btn-group">
                                        <button class="btn btn-outline-secondary btn-sm p-1.5 px-2 rounded-2 action-grid-demo" title="Edit Catalog Attributes"><i class="bi bi-pencil-square"></i></button>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Product Row Entry 2 -->
                            <tr>
                                <td class="ps-3 py-3">
                                    <div class="d-flex align-items-center gap-2.5">
                                        <img src="https://picsum.photos/100/100?random=41" class="rounded border border-light-subtle object-fit-cover" style="width: 42px; height: 42px;" alt="SKU Visual Node">
                                        <div>
                                            <span class="fw-bold text-dark d-block">Ergonomic Mesh Task Workspace Chair</span>
                                            <span class="text-muted font-monospace x-small" style="font-size: 0.68rem;">SKU: #SM-23105-C</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="fw-bold font-monospace text-danger">04</span> <span class="text-danger x-small fw-bold">Critical Low</span></td>
                                <td><span class="fw-bold font-monospace text-dark">$225.00</span></td>
                                <td><span class="text-muted font-monospace">64 Sold</span></td>
                                <td><span class="badge bg-success-subtle text-success border border-success border-opacity-10 fw-bold rounded-pill">Active</span></td>
                                <td class="pe-3 text-end">
                                    <div class="btn-group">
                                        <button class="btn btn-outline-secondary btn-sm p-1.5 px-2 rounded-2 action-grid-demo" title="Edit Catalog Attributes"><i class="bi bi-pencil-square"></i></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>
</div>

<!-- ======================================================= -->
<!-- ASIDE SLIDER PANEL: MOBILE OFF-CANVAS CONTROL CANVAS    -->
<!-- ======================================================= -->
<div class="offcanvas offcanvas-start bg-white text-start" tabindex="-1" id="mobileSellerSidebar" aria-labelledby="mobileSellerSidebarLabel" style="width: 290px;">
    <div class="offcanvas-header border-bottom py-3">
        <div class="d-flex align-items-center gap-2.5">
            <div class="bg-warning text-dark rounded-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-shop-window fs-6"></i>
            </div>
            <h6 class="offcanvas-title fw-black text-dark font-monospace mb-0" id="mobileSellerSidebarLabel">SELLER_CONSOLE_HUB</h6>
        </div>
        <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas" aria-label="Close Mobile Navigation Panel"></button>
    </div>
    
    <div class="offcanvas-body p-3">
        <!-- Live Rating Block For Mobile Slider -->
        <div class="p-3 bg-light rounded-3 border border-light-subtle d-flex align-items-center justify-content-between mb-4">
            <span class="text-muted font-monospace small">Merchant Index Score:</span>
            <div class="d-flex align-items-center gap-1">
                <i class="bi bi-star-fill text-warning small"></i>
                <span class="fw-bold text-dark font-monospace small">4.85</span>
            </div>
        </div>

        <nav class="d-flex flex-column gap-1.5 small">
            <span class="text-muted font-monospace text-uppercase px-3 mb-1 d-block" style="font-size:0.62rem; letter-spacing:1px;">General Tracking</span>
            
            <a href="#control-panel" class="seller-nav-node active" data-bs-dismiss="offcanvas">
                <i class="bi bi-speedometer2 fs-5 text-muted"></i> Control Center
            </a>
            <a href="#product-vault" class="seller-nav-node" data-bs-dismiss="offcanvas">
                <i class="bi bi-boxes fs-5 text-muted"></i> Product Catalog
                    </a>
            <a href="#orders-ledger" class="seller-nav-node" data-bs-dismiss="offcanvas">
                <i class="bi bi-receipt-cutoff fs-5 text-muted"></i> Order Processing
            </a>
            <a href="#earnings-ledger" class="seller-nav-node" data-bs-dismiss="offcanvas">
                <i class="bi bi-wallet2 fs-5 text-muted"></i> Payouts & Escrow
            </a>

            <div class="border-top my-3"></div>
            <span class="text-muted font-monospace text-uppercase px-3 mb-1 d-block" style="font-size:0.62rem; letter-spacing:1px;">Identity Settings</span>

            <a href="#store-profile" class="seller-nav-node" data-bs-dismiss="offcanvas">
                <i class="bi bi-sliders2-vertical fs-5 text-muted"></i> Store Settings
            </a>
            <a href="#compliance-verification" class="seller-nav-node" data-bs-dismiss="offcanvas">
                <i class="bi bi-shield-lock-fill fs-5 text-muted"></i> KYC Documents
            </a>

            <div class="border-top my-2 pt-2"></div>
            <a href="/member/dashboard" class="seller-nav-node text-warning bg-warning bg-opacity-10 mb-1">
                <i class="bi bi-arrow-left-right fs-5 text-warning"></i> Switch to Buyer
            </a>
            <a href="/logout" class="seller-nav-node text-danger">
                <i class="bi bi-box-arrow-right fs-5 text-danger"></i> Close Console
            </a>
        </nav>
    </div>
</div>

<footer class="bg-dark text-white mt-5 pt-5 pb-3">
    <div class="container-xl">
        <div class="row align-items-center text-center small text-light-50">
            <div class="col-md-6 text-md-start mb-2 mb-md-0">
                <p class="mb-0">&copy; 2026 SHOPMART Logistics & Distribution Systems.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-0 text-muted" style="font-size: 0.75rem;">Inventory ledger nodes sync continuously via global edge clusters.</p>
            </div>
        </div>
    </div>
</footer>

<!-- SYSTEM DEPENDENCY BINDING STACKS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/scrollreveal"></script>

<script>
    // 1. INJECT PRODUCT INTERACTIVE FLOW TRIGGER (SWAL INTERACTION VAULT)
    document.getElementById('actionBtnInitializeNewProduct').addEventListener('click', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: '<span class="font-sans-serif fw-bold fs-5 text-dark">Queue New Stock Allocation</span>',
            html: `
                <div class="text-start small p-1 font-sans-serif d-flex flex-column gap-2.5">
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Product Label Name *</label>
                        <input type="text" id="newSkuTitle" class="form-control bg-light border-light-subtle text-dark" placeholder="e.g., Ultra-Wide Curved IPS Display 34'">
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Base Valuation (USD) *</label>
                            <input type="number" id="newSkuPrice" class="form-control bg-light border-light-subtle text-dark font-monospace fw-bold" placeholder="599.00">
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Stock Units Qty *</label>
                            <input type="number" id="newSkuStock" class="form-control bg-light border-light-subtle text-dark font-monospace" placeholder="50">
                        </div>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#0f0f0f',
            confirmButtonText: 'Deploy to Catalog Pipeline',
            cancelButtonColor: '#6c757d',
            cancelButtonText: 'Abort',
            customClass: { popup: 'rounded-4' },
            preConfirm: () => {
                const skuTitle = document.getElementById('newSkuTitle').value.trim();
                const skuPrice = document.getElementById('newSkuPrice').value.trim();
                const skuStock = document.getElementById('newSkuStock').value.trim();
                
                if (!skuTitle || !skuPrice || !skuStock) {
                    Swal.showValidationMessage('Ensure all required validation fields are populated complete.');
                    return false;
                }
                return { skuTitle, skuPrice, skuStock };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'SKU Channel Active',
                    text: `Successfully staged inventory node "${result.value.skuTitle}" into the distribution logs.`,
                    confirmButtonColor: '#ffc107',
                    customClass: { popup: 'rounded-4' }
                });
            }
        });
    });

    // 2. BACKBONE TOAST EVENT NOTIFICATIONS FOR STAGED ELEMENTS
    document.querySelectorAll('.action-grid-demo, .seller-nav-node').forEach(triggerNode => {
        triggerNode.addEventListener('click', function(e) {
            if(this.getAttribute('href') && !this.getAttribute('href').startsWith('#')) return;
            
            e.preventDefault();
            Swal.fire({
                toast: true, position: 'top-end', showConfirmButton: false, timer: 2000,
                icon: 'info', title: 'Data Interface Routing Stream Active'
            });
        });
    });

    // Component Screen Initialization Reveal Engine Hook
    ScrollReveal().reveal('.dashboard-isolated-aside, .dashboard-isolated-main', { delay: 100, duration: 400, origin: 'bottom', distance: '12px', interval: 80 });
</script>