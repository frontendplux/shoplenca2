<?php
include __DIR__."/../../component/head.php";
?>

<style>
    :root {
        --sm-premium-gold: #ef840a;
        --sm-deep-dark: #0f0f0f;
        --sm-soft-bg: #f8f9fa;
        --sm-border-color: rgba(0, 0, 0, 0.06);
    }
    body {
        background-color: var(--sm-soft-bg);
    }
    .member-sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: #555;
        font-weight: 500;
        text-decoration: none;
        border-radius: 10px;
        transition: all 0.2s ease-in-out;
    }
    .member-sidebar-link:hover {
        background-color: rgba(239, 132, 10, 0.05);
        color: var(--sm-premium-gold);
    }
    .member-sidebar-link.active {
        background-color: var(--sm-deep-dark);
        color: #fff;
    }
    .member-sidebar-link.active .bi {
        color: var(--sm-premium-gold) !important;
    }
    .premium-card {
        border: 1px solid var(--sm-border-color);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .premium-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.04);
    }
    .btn-premium-gold {
        background: var(--sm-premium-gold);
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 10px;
        transition: opacity 0.2s;
    }
    .btn-premium-gold:hover {
        opacity: 0.9;
        color: white;
    }
    .offcanvas {
        border-right: none !important;
    }
</style>

<div class="container-xl my-4 my-lg-5 animate-fade-in" id="shopmart-member-portal">
    <div class="row g-4">
        
        <aside class="col-lg-3 d-none d-lg-block text-start">
            <div class="bg-white p-4 rounded-4 sticky-top premium-card" style="top: 24px; z-index: 10;">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="position-relative">
                        <img src="https://picsum.photos/100/100?random=88" class="rounded-circle border border-2 border-warning" style="width: 52px; height: 52px; object-fit: cover;" alt="User Profile Face">
                        <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle p-1.5" title="Authorized Session Active"></span>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 font-sans-serif">Samuel Sunday</h6>
                        <span class="text-muted x-small font-monospace" style="font-size: 0.72rem;">VIP ELITE MEMBER</span>
                    </div>
                </div>

                <nav class="d-flex flex-column gap-1.5 small">
                    <a href="#overview" class="member-sidebar-link active">
                        <i class="bi bi-grid-1x2-fill fs-5 text-muted"></i> Dashboard Overview
                    </a>
                    <a href="#orders" class="member-sidebar-link">
                        <i class="bi bi-box-seam fs-5 text-muted"></i> My Order Records
                    </a>
                    <a href="#wishlist" class="member-sidebar-link">
                        <i class="bi bi-heart fs-5 text-muted"></i> Curated Wishlist
                    </a>
                    <a href="#profile" class="member-sidebar-link">
                        <i class="bi bi-person-gear fs-5 text-muted"></i> Profile Settings
                    </a>
                    
                    <div class="my-3 border-top pt-3">
                        <span class="text-muted text-uppercase fw-bold font-monospace px-3 d-block mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">Merchant Engine</span>
                    </div>
                    <?php if($headerAuth->check_if_user_is_log_in()['is_seller']): ?>
                    <a href="/seller/dashboard" class="member-sidebar-link bg-warning bg-opacity-10 text-dark fw-bold border border-warning border-opacity-25 mb-2">
                        <i class="bi bi-shop-window fs-5 text-warning"></i> Seller Dashboard
                    </a>
                    <?php else: ?>
                    <a href="/seller-auth" class="member-sidebar-link bg-warning bg-opacity-10 text-dark fw-bold border border-warning border-opacity-25 mb-2">
                        <i class="bi bi-shop-window fs-5 text-warning"></i> Become A Seller
                    </a>
                    <?php endif ?>

                    <div class="border-top pt-2 mt-2"></div>
                    <a href="#help" class="member-sidebar-link">
                        <i class="bi bi-question-circle fs-5 text-muted"></i> Support Desk
                    </a>
                    <a href="/logout" class="member-sidebar-link text-danger hover-bg-danger-subtle">
                        <i class="bi bi-power fs-5 text-danger"></i> Terminate Session
                    </a>
                </nav>
            </div>
        </aside>

        <main class="col-12 col-lg-9 text-start">
            
            <div class="d-lg-none bg-white p-3 rounded-4 premium-card d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-2.5">
                    <button class="btn btn-dark p-2 rounded-3 d-flex align-items-center justify-content-center" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMemberSidebar" aria-controls="mobileMemberSidebar" title="Launch Navigation Slate">
                        <i class="bi bi-list-nested fs-4 text-warning"></i>
                    </button>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 font-sans-serif" style="font-size: 0.9rem;">Samuel Sunday</h6>
                        <span class="text-muted x-small font-monospace" style="font-size: 0.68rem;">Dashboard Hub</span>
                    </div>
                </div>
                <img src="https://picsum.photos/100/100?random=88" class="rounded-circle border border-2 border-warning" style="width: 38px; height: 38px; object-fit: cover;" alt="User Face">
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="bg-white p-3.5 p-3 rounded-4 premium-card">
                        <span class="text-muted font-monospace text-uppercase d-block mb-1" style="font-size: 0.65rem;">Active Orders</span>
                        <div class="d-flex align-items-baseline gap-1.5">
                            <h3 class="fw-black text-dark mb-0 font-monospace">03</h3>
                            <span class="text-success x-small fw-bold"><i class="bi bi-arrow-up-right"></i> In-Route</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="bg-white p-3.5 p-3 rounded-4 premium-card">
                        <span class="text-muted font-monospace text-uppercase d-block mb-1" style="font-size: 0.65rem;">Wishlist Deck</span>
                        <div class="d-flex align-items-baseline gap-1.5">
                            <h3 class="fw-black text-dark mb-0 font-monospace">14</h3>
                            <span class="text-muted x-small">Items Retained</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="bg-white p-3.5 p-3 rounded-4 premium-card">
                        <span class="text-muted font-monospace text-uppercase d-block mb-1" style="font-size: 0.65rem;">Total Financed</span>
                        <div class="d-flex align-items-baseline gap-1.5">
                            <h3 class="fw-black text-dark mb-0 font-monospace">$1.2k</h3>
                            <span class="text-muted x-small">2026 Ledger</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="bg-white p-3.5 p-3 rounded-4 premium-card bg-dark text-white border-0">
                        <span class="text-warning font-monospace text-uppercase d-block mb-1" style="font-size: 0.65rem;">Seller Tier</span>
                        <div class="d-flex align-items-baseline gap-1.5">
                            <h6 class="fw-bold text-white mb-0 font-sans-serif">INACTIVE</h6>
                            <span class="text-warning x-small font-monospace" style="font-size:0.6rem;">0% Commission</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-4 rounded-4 premium-card mb-4">
                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom mb-3.5">
                    <div>
                        <h6 class="fw-bold text-dark text-uppercase small tracking-wider mb-0">
                            <i class="bi bi-box-seam text-warning me-1.5"></i> Recent Order Logs
                        </h6>
                    </div>
                    <a href="#orders" class="text-decoration-none text-warning small fw-semibold">View All Shipments &rarr;</a>
                </div>

                <div class="p-3 rounded-3 bg-light border border-light-subtle d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-2.5">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-white rounded p-1 border border-light-subtle" style="width: 50px; height: 50px; flex-shrink:0;">
                            <img src="https://picsum.photos/100/100?random=11" class="w-100 h-100 rounded object-fit-cover" alt="Item row file preview image">
                        </div>
                        <div>
                            <h6 class="mb-0 text-dark small fw-bold font-sans-serif">Quantum Sound ANC Headphones Wireless</h6>
                            <span class="text-muted font-monospace x-small d-block" style="font-size:0.68rem;">SKU: #SM-85942 &bull; Qty: 1</span>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-3 justify-content-between justify-content-md-end">
                        <div class="font-monospace text-md-end">
                            <span class="text-dark d-block fw-bold small">$189.00</span>
                            <span class="text-muted x-small d-block" style="font-size:0.65rem;">Visa **4251</span>
                        </div>
                        <span class="badge bg-warning text-white fw-bold px-2.5 py-1.5 rounded-pill font-monospace" style="font-size:0.68rem;">IN_TRANSIT</span>
                    </div>
                </div>

                <div class="p-3 rounded-3 bg-light border border-light-subtle d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-white rounded p-1 border border-light-subtle" style="width: 50px; height: 50px; flex-shrink:0;">
                            <img src="https://picsum.photos/100/100?random=12" class="w-100 h-100 rounded object-fit-cover" alt="Item row file preview image">
                        </div>
                        <div>
                            <h6 class="mb-0 text-dark small fw-bold font-sans-serif">Ergonomic Mesh Task Office Infrastructure Chair</h6>
                            <span class="text-muted font-monospace x-small d-block" style="font-size:0.68rem;">SKU: #SM-23105 &bull; Qty: 2</span>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-3 justify-content-between justify-content-md-end">
                        <div class="font-monospace text-md-end">
                            <span class="text-dark d-block fw-bold small">$450.00</span>
                            <span class="text-muted x-small d-block" style="font-size:0.65rem;">Transfer Reference</span>
                        </div>
                        <span class="badge bg-success-subtle text-success fw-bold px-2.5 py-1.5 rounded-pill font-monospace" style="font-size:0.68rem;">DELIVERED</span>
                    </div>
                </div>
            </div>

            <div class="bg-dark text-white p-4 rounded-4 premium-card position-relative overflow-hidden mb-4 border-0">
                <div class="position-absolute top-0 end-0 p-3 opacity-10"><i class="bi bi-graph-up-arrow text-warning display-1"></i></div>
                <div class="row align-items-center position-relative z-1">
                    <div class="col-md-8">
                        <span class="badge bg-warning text-dark font-monospace fw-bold mb-2" style="font-size: 0.65rem;">SHOPMART SUPPLY CHAIN INVITATION</span>
                        <h5 class="fw-bolder font-sans-serif text-white mb-1.5">Monetize Your Warehouse Inventory Pipeline</h5>
                        <p class="text-white-50 small mb-3 mb-md-0" style="max-width: 500px; line-height: 1.5;">Configure your own merchant profile node to deploy products, control item valuation price tags, and access verified global customer traffic arrays instantly.</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <button class="btn btn-premium-gold px-4 py-2.5 w-100 w-md-auto text-uppercase tracking-wider small" id="btnLaunchSellerOnboarding">Initialize Merchant Engine</button>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<div class="offcanvas offcanvas-start bg-white text-start" tabindex="-1" id="mobileMemberSidebar" aria-labelledby="mobileMemberSidebarLabel" style="width: 290px;">
    <div class="offcanvas-header border-bottom py-3">
        <div class="d-flex align-items-center gap-2.5">
            <div class="bg-warning text-dark rounded-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-terminal-fill fs-6"></i>
            </div>
            <h6 class="offcanvas-title fw-black text-dark font-monospace mb-0" id="mobileMemberSidebarLabel">CORE_MEMBER_HUB</h6>
        </div>
        <button type="button" class="btn-close text-reset shadow-none" data-bs-transform="scale(0.8)" data-bs-dismiss="offcanvas" aria-label="Close Mobile Navigation Slate"></button>
    </div>
    
    <div class="offcanvas-body p-3">
        <div class="p-3 bg-light rounded-3 border border-light-subtle d-flex align-items-center gap-3 mb-3.5">
            <img src="https://picsum.photos/100/100?random=88" class="rounded-circle border border-2 border-warning" style="width: 44px; height: 44px; object-fit: cover;" alt="User Face">
            <div>
                <h6 class="fw-bold text-dark mb-0 font-sans-serif small">Samuel Sunday</h6>
                <span class="text-muted d-block font-monospace x-small" style="font-size:0.62rem;">#MEM-2026-X8</span>
            </div>
        </div>

        <nav class="d-flex flex-column gap-1.5 small">
            <a href="#overview" class="member-sidebar-link active" data-bs-dismiss="offcanvas">
                <i class="bi bi-grid-1x2-fill fs-5 text-muted"></i> Dashboard Overview
            </a>
            <a href="#orders" class="member-sidebar-link" data-bs-dismiss="offcanvas">
                <i class="bi bi-box-seam fs-5 text-muted"></i> My Order Records
            </a>
            <a href="#wishlist" class="member-sidebar-link" data-bs-dismiss="offcanvas">
                <i class="bi bi-heart fs-5 text-muted"></i> Curated Wishlist
            </a>
            <a href="#profile" class="member-sidebar-link" data-bs-dismiss="offcanvas">
                <i class="bi bi-person-gear fs-5 text-muted"></i> Profile Settings
            </a>
            
            <div class="my-3 border-top pt-3">
                <span class="text-muted text-uppercase fw-bold font-monospace px-3 d-block mb-1.5" style="font-size: 0.62rem; letter-spacing: 0.5px;">Merchant Engine</span>
            </div>
 <?php if($headerAuth->check_if_user_is_log_in()['is_seller']): ?>
                    <a href="/seller/dashboard" class="member-sidebar-link bg-warning bg-opacity-10 text-dark fw-bold border border-warning border-opacity-25 mb-2">
                        <i class="bi bi-shop-window fs-5 text-warning"></i> Seller Dashboard
                    </a>
                    <?php else: ?>
                    <a href="/seller-auth" class="member-sidebar-link bg-warning bg-opacity-10 text-dark fw-bold border border-warning border-opacity-25 mb-2">
                        <i class="bi bi-shop-window fs-5 text-warning"></i> Become A Seller
                    </a>
                    <?php endif ?>

            <div class="border-top pt-2"></div>
            <a href="#help" class="member-sidebar-link" data-bs-dismiss="offcanvas">
                <i class="bi bi-question-circle fs-5 text-muted"></i> Support Desk
            </a>
            <a href="/logout" class="member-sidebar-link text-danger">
                <i class="bi bi-power fs-5 text-danger"></i> Terminate Session
            </a>
        </nav>
    </div>
</div>

<footer class="bg-dark text-white mt-5 pt-5 pb-3">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/scrollreveal"></script>

<script>
    // 1. BECOME A SELLER ONBOARDING FORM HANDLER HOOK
    document.getElementById('btnLaunchSellerOnboarding').addEventListener('click', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: '<i class="bi bi-shop text-warning me-1.5"></i> Initializing Merchant Engine',
            html: `
                <div class="text-start small p-1 font-sans-serif d-flex flex-column gap-2.5">
                    <p class="text-muted mb-2">Set up your store identification schema details below:</p>
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Legal Business Naming String</label>
                        <input type="text" id="merchantShopName" class="form-control bg-light border-light-subtle text-dark" placeholder="e.g., Apex Tech Distribution Hub">
                    </div>
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Inventory Hub Node Location Target</label>
                        <select id="merchantLocation" class="form-select bg-light border-light-subtle text-dark">
                            <option value="NG-LOS">Lagos Shard Warehouse (NG-LOS)</option>
                            <option value="US-E">United States East (US-E)</option>
                            <option value="EU-W">Europe West Hub (EU-W)</option>
                        </select>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#212529',
            confirmButtonText: 'Deploy Store Channel',
            cancelButtonColor: '#6c757d',
            cancelButtonText: 'Abort',
            customClass: { popup: 'rounded-4' },
            preConfirm: () => {
                const shopName = document.getElementById('merchantShopName').value.trim();
                if (!shopName) {
                    Swal.showValidationMessage('Populate the merchant business name to configure directories.');
                    return false;
                }
                return { shopName, location: document.getElementById('merchantLocation').value };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Merchant Registry Active!',
                    text: `Storefront identity "${result.value.shopName}" has successfully locked index routes inside the Shopmart logistics matrix.`,
                    confirmButtonColor: '#ffc107'
                });
            }
        });
    });

    // 2. BACKBONE LINK INTERFACE ACTION HOOK PREVIEWS
    document.querySelectorAll('.member-sidebar-link').forEach(link => {
        link.addEventListener('click', function(e) {
            // Drop traditional anchor routing behaviors for demonstration purposes
            if(this.getAttribute('href').startsWith('#') && this.getAttribute('href') !== '#overview' && this.getAttribute('href') !== '#become-seller') {
                e.preventDefault();
                const nodeLabel = this.textContent.trim();
                Swal.fire({
                    title: `${nodeLabel} Routing Module`,
                    text: `Synchronizing application viewports directly with data logs from segment: ${this.getAttribute('href')}`,
                    icon: 'info',
                    confirmButtonColor: '#ffc107',
                    toast: true, position: 'top-end', showConfirmButton: false, timer: 3000
                });
            }
        });
    });

    // Initializing high-end layout presentation reveal mechanics
    ScrollReveal().reveal('#shopmart-member-portal', { delay: 100, duration: 500, origin: 'bottom', distance: '15px' });
</script>