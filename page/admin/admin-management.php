<?php
// Mock state parameters representing active ecosystem data structures
$current_logged_in_user = "SuperAdminNode";

// Simulated dynamic metric counts across system tables
$pending_verifications_count = 3;
$active_api_keys_count = 14;
$campaigns_active_count = 2;
?>
<?php
include __DIR__."/../../component/head.php";
?>

    <style>
        :root {
            --sm-admin-blue: #0d6efd;
            --sm-admin-dark: #0f172a;
            --sm-canvas-gray: #f8fafc;
            --sm-glass-border: rgba(15, 23, 42, 0.08);
        }
        body {
            background-color: var(--sm-canvas-gray);
            font-family: system-ui, -apple-system, sans-serif;
        }
        /* Completely Isolated Card Containers matching structural guidelines */
        .dashboard-isolated-aside {
            background-color: #ffffff;
            border: 1px solid var(--sm-glass-border);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(15, 23, 42, 0.015);
            padding: 24px;
        }
        .dashboard-isolated-main {
            background-color: #ffffff;
            border: 1px solid var(--sm-glass-border);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(15, 23, 42, 0.015);
            padding: 32px;
        }
        .admin-nav-node {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #475569;
            font-weight: 600;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.2s ease-in-out;
        }
        .admin-nav-node:hover {
            background-color: rgba(13, 110, 253, 0.06);
            color: var(--sm-admin-blue);
        }
        .admin-nav-node.active {
            background-color: var(--sm-admin-dark);
            color: #ffffff;
        }
        .admin-nav-node.active .bi {
            color: #60a5fa !important;
        }
        .telemetry-pill {
            background: #ffffff;
            border: 1px solid var(--sm-glass-border);
            border-radius: 14px;
            padding: 20px;
            transition: transform 0.2s;
        }
        .telemetry-pill:hover {
            transform: translateY(-2px);
        }
        .app-view-segment {
            display: none;
        }
        .app-view-segment.active-view {
            display: block;
            animation: fadeInView 0.35s ease-in-out forwards;
        }
        @keyframes fadeInView {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="container-xl my-4 my-lg-5" id="shopmart-admin-workspace">
    
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 p-3 bg-white rounded-4 border border-light-subtle">
        <div class="d-flex align-items-center gap-3 text-start">
            <div class="bg-dark text-info rounded-3 p-2.5 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="bi bi-cpu-fill fs-4 text-info"></i>
            </div>
            <div>
                <h5 class="fw-bold text-dark mb-0.5">Shopmart Operations Hub</h5>
                <span class="text-muted small">Ecosystem Master Control System Console</span>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-sm-block">
                <span class="text-muted x-small d-block" style="font-size:0.7rem;">Active System Operator:</span>
                <strong class="text-dark font-monospace"><?= htmlspecialchars($current_logged_in_user) ?></strong>
            </div>
            <button class="btn btn-dark p-2 d-lg-none rounded-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileAdminSidebar">
                <i class="bi bi-list-nested text-info fs-5"></i>
            </button>
        </div>
    </div>

    <div class="row g-4">
        
        <aside class="col-lg-3 d-none d-lg-block text-start">
            <div class="dashboard-isolated-aside sticky-top" style="top: 24px; z-index: 10;">
                
                <div class="p-3 bg-light rounded-3 border border-light-subtle mb-4">
                    <span class="text-muted d-block font-monospace text-uppercase mb-1" style="font-size:0.62rem; letter-spacing:0.5px;">Ecosystem Telemetry</span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="spinner-grow spinner-grow-sm text-success" role="status"></span>
                        <span class="fw-bold text-dark font-monospace small">Secure Clusters Syncing</span>
                    </div>
                </div>

                <nav class="d-flex flex-column gap-1.5 small" id="adminMainControlNavStack">
                    <span class="text-muted font-monospace text-uppercase px-3 mb-1 d-block" style="font-size:0.65rem; letter-spacing:0.5px;">Core Operations</span>
                    
                    <a href="#overview-panel" class="admin-nav-node active" data-target-segment="view-overview">
                        <i class="bi bi-speedometer2 fs-5 text-muted"></i> Control Center
                    </a>
                    <a href="#seller-verifications" class="admin-nav-node position-relative" data-target-segment="view-verifications">
                        <i class="bi bi-patch-check-fill fs-5 text-muted"></i> Seller Verification
                        <span class="position-absolute end-0 me-3 badge rounded-pill bg-danger font-monospace"><?= $pending_verifications_count ?></span>
                    </a>
                    <a href="#payments-ledger" class="admin-nav-node" data-target-segment="view-payments">
                        <i class="bi bi-wallet2 fs-5 text-muted"></i> Payments & Escrow
                    </a>

                    <div class="border-top my-2.5"></div>
                    <span class="text-muted font-monospace text-uppercase px-3 mb-1 d-block" style="font-size:0.65rem; letter-spacing:0.5px;">Developer & Media</span>

                    <a href="#api-gateway" class="admin-nav-node" data-target-segment="view-api">
                        <i class="bi bi-cloud-lightning-charge-fill fs-5 text-muted"></i> API Gateways
                    </a>
                    <a href="#marketing-campaigns" class="admin-nav-node" data-target-segment="view-marketing">
                        <i class="bi bi-megaphone-fill fs-5 text-muted"></i> Newsletters & Ads
                    </a>
                    <a href="#analytics-reports" class="admin-nav-node" data-target-segment="view-reports">
                        <i class="bi bi-graph-up-arrow fs-5 text-muted"></i> System Reports
                    </a>

                    <div class="border-top my-3 pt-2"></div>
                    <a href="/logout" class="admin-nav-node text-danger">
                        <i class="bi bi-power fs-5 text-danger"></i> Terminate Session
                    </a>
                </nav>
            </div>
        </aside>

        <main class="col-12 col-lg-9 text-start">
            <div class="dashboard-isolated-main">
                
                <div class="app-view-segment active-view" id="view-overview">
                    <h4 class="fw-bold text-dark font-sans-serif mb-1">Ecosystem Status Infrastructure</h4>
                    <p class="text-muted small mb-4">Real-time status summaries across all operational microservices.</p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6 col-md-4">
                            <div class="telemetry-pill">
                                <span class="text-muted d-block font-monospace text-uppercase small mb-1">Gross Ecosystem Volume</span>
                                <h3 class="fw-black text-dark mb-0 font-monospace">$1.42M</h3>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="telemetry-pill">
                                <span class="text-muted d-block font-monospace text-uppercase small mb-1">API Node Requests</span>
                                <h3 class="fw-black text-primary mb-0 font-monospace">94.2k <span class="fs-6 fw-normal text-muted">/hr</span></h3>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-4">
                            <div class="telemetry-pill bg-dark text-white border-0">
                                <span class="text-warning d-block font-monospace text-uppercase small mb-1">Campaign Conversion</span>
                                <h3 class="fw-black text-white mb-0 font-monospace">18.4%</h3>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-4 bg-light border border-light-subtle">
                        <h6><i class="bi bi-info-circle-fill text-primary me-2"></i>Operator Instructions</h6>
                        <p class="text-secondary small mb-0 leading-relaxed">
                            Use the isolated sidebar layout menu options on the left to switch views. You can perform compliance audits, manage live application developer interfaces, generate reports, and trigger outreach marketing sweeps seamlessly.
                        </p>
                    </div>
                </div>

                <div class="app-view-segment" id="view-verifications">
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                        <div>
                            <h4 class="fw-bold text-dark font-sans-serif mb-1">Merchant Compliance Processing</h4>
                            <p class="text-muted small mb-0">Review submitted legal documentation and update seller visibility flags.</p>
                        </div>
                        <span class="badge bg-danger-subtle text-danger font-monospace fw-bold px-3 py-2 rounded-pill">3 Actions Pending</span>
                    </div>

                    <div class="p-3.5 p-3 bg-light border rounded-4 mb-3">
                        <div class="row align-items-center g-3">
                            <div class="col-md-4 text-start">
                                <h6 class="fw-bold text-dark mb-0.5">Apex Technology Distribution Hub</h6>
                                <span class="text-muted font-monospace x-small" style="font-size:0.68rem;">UID: #SEL-8942 &bull; Type: Company</span>
                            </div>
                            <div class="col-md-4 text-start">
                                <span class="text-muted x-small d-block font-monospace text-uppercase">Document Type Submitted:</span>
                                <a href="#" class="text-decoration-none text-primary small fw-bold" onclick="event.preventDefault(); Swal.fire({title: 'CAC_Certificate.pdf', imageUrl: 'https://picsum.photos/600/400?random=10', imageAlt: 'KYC Document Preview Blueprint'});">
                                    <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> business_certificate.pdf &rarr;
                                </a>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <button class="btn btn-success btn-sm fw-bold px-3 py-1.5 rounded-2 me-1 font-sans-serif text-white" onclick="Swal.fire({icon:'success', title:'Merchant Approved', text:'Storefront visibility is now set to ACTIVE.'});">Approve</button>
                                <button class="btn btn-outline-danger btn-sm fw-bold px-3 py-1.5 rounded-2 font-sans-serif" onclick="Swal.fire({title:'Reject Application', input:'text', inputLabel:'Provide reason for non-compliance flag:', confirmButtonColor:'#dc3545'});">Reject</button>
                            </div>
                        </div>
                    </div>

                    <div class="p-3.5 p-3 bg-light border rounded-4">
                        <div class="row align-items-center g-3">
                            <div class="col-md-4 text-start">
                                <h6 class="fw-bold text-dark mb-0.5">Samuel Sunday Retailers</h6>
                                <span class="text-muted font-monospace x-small" style="font-size:0.68rem;">UID: #SEL-2104 &bull; Type: Individual</span>
                            </div>
                            <div class="col-md-4 text-start">
                                <span class="text-muted x-small d-block font-monospace text-uppercase">Document Type Submitted:</span>
                                <a href="#" class="text-decoration-none text-primary small fw-bold" onclick="event.preventDefault(); Swal.fire({title: 'National_Identity_Card.png', imageUrl: 'https://picsum.photos/600/400?random=11', imageAlt: 'KYC Document Preview Blueprint'});">
                                    <i class="bi bi-image text-primary me-1"></i> national_id_card.png &rarr;
                                </a>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <button class="btn btn-success btn-sm fw-bold px-3 py-1.5 rounded-2 me-1 font-sans-serif text-white" onclick="Swal.fire({icon:'success', title:'Merchant Approved', text:'Storefront visibility is now set to ACTIVE.'});">Approve</button>
                                <button class="btn btn-outline-danger btn-sm fw-bold px-3 py-1.5 rounded-2 font-sans-serif" onclick="Swal.fire({title:'Reject Application', input:'text', inputLabel:'Provide reason for non-compliance flag:', confirmButtonColor:'#dc3545'});">Reject</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="app-view-segment" id="view-payments">
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                        <div>
                            <h4 class="fw-bold text-dark font-sans-serif mb-1">Financial Settlement Ledgers</h4>
                            <p class="text-muted small mb-0">Track transaction pipelines and process merchant payouts.</p>
                        </div>
                        <button class="btn btn-dark btn-sm fw-bold rounded-2 px-3 py-2 font-sans-serif" onclick="Swal.fire({icon:'info', title:'Export Complete Ledger', text:'Compiling current data points to CSV structural formats...'});">
                            <i class="bi bi-file-earmark-spreadsheet-fill text-success me-1"></i> Export Payroll Matrix
                        </button>
                    </div>

                    <div class="table-responsive border rounded-3 bg-white">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light font-monospace text-muted" style="font-size:0.7rem;">
                                <tr>
                                    <th scope="col" class="ps-3 py-3">Transaction Reference</th>
                                    <th scope="col" class="py-3">Merchant Target</th>
                                    <th scope="col" class="py-3">Gross Value</th>
                                    <th scope="col" class="py-3">Processor Split</th>
                                    <th scope="col" class="py-3">Settlement State</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-3 font-monospace fw-bold text-dark py-3">TXN-492014-MX</td>
                                    <td><strong>Apex Tech Hub</strong><span class="text-muted d-block x-small">GTBank &bull; 01244512</span></td>
                                    <td><span class="fw-bold font-monospace text-dark">$4,850.00</span></td>
                                    <td><span class="text-muted font-monospace">$145.50 (3%)</span></td>
                                    <td><span class="badge bg-success-subtle text-success border border-success border-opacity-10 rounded-pill font-monospace fw-bold">CLEARED_FUNDS</span></td>
                                </tr>
                                <tr>
                                    <td class="ps-3 font-monospace fw-bold text-dark py-3">TXN-109244-ZK</td>
                                    <td><strong>Samuel Sunday Retailers</strong><span class="text-muted d-block x-small">Zenith Bank &bull; 20441125</span></td>
                                    <td><span class="fw-bold font-monospace text-dark">$1,200.00</span></td>
                                    <td><span class="text-muted font-monospace">$36.00 (3%)</span></td>
                                    <td><span class="badge bg-warning-subtle text-warning border border-warning border-opacity-10 rounded-pill font-monospace fw-bold">ESCROW_HOLD</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="app-view-segment" id="view-api">
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                        <div>
                            <h4 class="fw-bold text-dark font-sans-serif mb-1">Developer API Route Keys</h4>
                            <p class="text-muted small mb-0">Generate, rotate, and restrict token keys for store synchronizations.</p>
                        </div>
                        <button class="btn btn-primary btn-sm fw-bold rounded-2 px-3 py-2 font-sans-serif" id="btnProvisionApiKey">
                            <i class="bi bi-key-fill text-warning me-1"></i> Provision Production Token
                        </button>
                    </div>

                    <div class="p-3 bg-light border border-light-subtle rounded-3 mb-3 d-flex justify-content-between align-items-center">
                        <div class="text-start">
                            <span class="badge bg-dark font-monospace text-warning mb-1.5" style="font-size:0.65rem;">Logistics Sync Key</span>
                            <h6 class="mb-0 font-monospace fw-bold text-dark">sk_live_2026_49021489104523115</h6>
                            <span class="text-muted x-small d-block mt-0.5">Assigned to: Global Fulfillment Network Nodes &bull; Scope: Read/Write</span>
                        </div>
                        <button class="btn btn-outline-danger btn-sm p-1.5 rounded-2" title="Revoke Key Access" onclick="Swal.fire({icon:'warning', title:'Revoke Token?', showCancelButton:true, confirmButtonColor:'#dc3545'});"><i class="bi bi-trash3-fill"></i></button>
                    </div>
                </div>

                <div class="app-view-segment" id="view-marketing">
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                        <div>
                            <h4 class="fw-bold text-dark font-sans-serif mb-1">Newsletter Broadcast Engine</h4>
                            <p class="text-muted small mb-0">Draft promotional messaging campaigns to segmented buyers and sellers.</p>
                        </div>
                        <button class="btn btn-dark btn-sm fw-bold rounded-2 px-3 py-2 font-sans-serif" id="btnLaunchNewsletterModal">
                            <i class="bi bi-send-fill text-warning me-1"></i> Dispatch System Broadcast
                        </button>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 text-start bg-white shadow-sm">
                                <span class="badge bg-success font-monospace fw-bold mb-2 text-uppercase" style="font-size:0.62rem;">Active Sweep</span>
                                <h6 class="fw-bold text-dark mb-1">Q2 Premium Seller Incentives</h6>
                                <p class="text-muted x-small mb-2" style="line-height:1.4;">Targeting: All Unverified and Staged Merchants &bull; Objective: Accelerate compliance uploads.</p>
                                <div class="progress rounded-pill bg-light" style="height: 6px;">
                                    <div class="progress-bar bg-success rounded-pill" role="progressbar" style="width: 74%;" aria-valuenow="74" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <span class="text-muted font-monospace mt-1.5 d-block" style="font-size:0.65rem;">74% Complete &bull; 2,400 Outbound dispatches sent</span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 text-start bg-white shadow-sm">
                                <span class="badge bg-secondary font-monospace fw-bold mb-2 text-uppercase" style="font-size:0.62rem;">Staged Template</span>
                                <h6 class="fw-bold text-dark mb-1">2026 Winter Tech Launch Clearance</h6>
                                <p class="text-muted x-small mb-2" style="line-height:1.4;">Targeting: Global Consumer Accounts &bull; Objective: Highlight verified seller electronics deals.</p>
                                <div class="progress rounded-pill bg-light" style="height: 6px;">
                                    <div class="progress-bar bg-secondary rounded-pill" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <span class="text-muted font-monospace mt-1.5 d-block" style="font-size:0.65rem;">Draft State &bull; Pending deployment schedule</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="app-view-segment" id="view-reports">
                    <h4 class="fw-bold text-dark font-sans-serif mb-1">Advanced Ledger Analytics</h4>
                    <p class="text-muted small mb-4">Export deep data analytics captures across database instances.</p>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="p-3 bg-light border rounded-3 text-center">
                                <i class="bi bi-graph-up text-primary display-6 mb-2 d-block"></i>
                                <span class="fw-bold text-dark small d-block mb-1">Merchant Performance Ledger</span>
                                <button class="btn btn-outline-primary btn-sm rounded-2 font-monospace px-3" style="font-size:0.68rem;" onclick="Swal.fire({icon:'success', title:'Report Exported', text:'Performance vectors have been processed.'});">COMPILE REPORT</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light border rounded-3 text-center">
                                <i class="bi bi-shield-lock-fill text-danger display-6 mb-2 d-block"></i>
                                <span class="fw-bold text-dark small d-block mb-1">Ecosystem Audit Log Track</span>
                                <button class="btn btn-outline-danger btn-sm rounded-2 font-monospace px-3" style="font-size:0.68rem;" onclick="Swal.fire({icon:'success', title:'Report Exported', text:'Security access matrix compiled.'});">COMPILE REPORT</button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light border rounded-3 text-center">
                                <i class="bi bi-people-fill text-success display-6 mb-2 d-block"></i>
                                <span class="fw-bold text-dark small d-block mb-1">Marketing Funnel Reports</span>
                                <button class="btn btn-outline-success btn-sm rounded-2 font-monospace px-3" style="font-size:0.68rem;" onclick="Swal.fire({icon:'success', title:'Report Exported', text:'Campaign tracking matrix processed.'});">COMPILE REPORT</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<div class="offcanvas offcanvas-start bg-white text-start" tabindex="-1" id="mobileAdminSidebar" style="width: 290px;">
    <div class="offcanvas-header border-bottom py-3">
        <div class="d-flex align-items-center gap-2.5">
            <i class="bi bi-cpu-fill fs-5 text-info"></i>
            <h6 class="offcanvas-title fw-bold text-dark mb-0">MASTER_CORE_CONSOLE</h6>
        </div>
        <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-3">
        <nav class="d-flex flex-column gap-1.5 small" id="adminMobileControlNavStack">
            <span class="text-muted font-monospace text-uppercase px-3 mb-1 d-block" style="font-size:0.62rem; letter-spacing:0.5px;">Core Operations</span>
            <a href="#overview-panel" class="admin-nav-node active" data-target-segment="view-overview" data-bs-dismiss="offcanvas"><i class="bi bi-speedometer2 fs-5 text-muted"></i> Control Center</a>
            <a href="#seller-verifications" class="admin-nav-node" data-target-segment="view-verifications" data-bs-dismiss="offcanvas"><i class="bi bi-patch-check-fill fs-5 text-muted"></i> Seller Verification</a>
            <a href="#payments-ledger" class="admin-nav-node" data-target-segment="view-payments" data-bs-dismiss="offcanvas"><i class="bi bi-wallet2 fs-5 text-muted"></i> Payments & Escrow</a>
            <div class="border-top my-3"></div>
            <span class="text-muted font-monospace text-uppercase px-3 mb-1 d-block" style="font-size:0.62rem; letter-spacing:0.5px;">Developer & Media</span>
            <a href="#api-gateway" class="admin-nav-node" data-target-segment="view-api" data-bs-dismiss="offcanvas"><i class="bi bi-cloud-lightning-charge-fill fs-5 text-muted"></i> API Gateways</a>
            <a href="#marketing-campaigns" class="admin-nav-node" data-target-segment="view-marketing" data-bs-dismiss="offcanvas"><i class="bi bi-megaphone-fill fs-5 text-muted"></i> Newsletters & Ads</a>
            <a href="#analytics-reports" class="admin-nav-node" data-target-segment="view-reports" data-bs-dismiss="offcanvas"><i class="bi bi-graph-up-arrow fs-5 text-muted"></i> System Reports</a>
            <div class="border-top my-3 pt-2"></div>
            <a href="/logout" class="admin-nav-node text-danger"><i class="bi bi-power fs-5 text-danger"></i> Terminate Session</a>
        </nav>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. ASYNCHRONOUS ENGINE VIEWPORT SWITCH ROUTER
    function configureViewportRouterStack(linksSelector, nodesCollectionSelector) {
        document.querySelectorAll(linksSelector).forEach(navigationLinkNode => {
            navigationLinkNode.addEventListener('click', function(event) {
                const targetViewId = this.getAttribute('data-target-segment');
                if(!targetViewId) return;

                event.preventDefault();

                // Synchronize Active States on Sidebar Anchors
                document.querySelectorAll(nodesCollectionSelector).forEach(link => link.classList.remove('active'));
                
                // Keep desktop and mobile sync balances active
                document.querySelectorAll(`[data-target-segment="${targetViewId}"]`).forEach(matchLink => matchLink.classList.add('active'));

                // Hide and Show Selected Workspace Views
                document.querySelectorAll('.app-view-segment').forEach(viewportCard => viewportCard.classList.remove('active-view'));
                document.getElementById(targetViewId).classList.add('active-view');
            });
        });
    }
    configureViewportRouterStack('#adminMainControlNavStack .admin-nav-node', '#adminMainControlNavStack .admin-nav-node');
    configureViewportRouterStack('#adminMobileControlNavStack .admin-nav-node', '#adminMobileControlNavStack .admin-nav-node');

    // 2. PROVISION DYNAMIC NEW API KEY MODULE
    document.getElementById('btnProvisionApiKey').addEventListener('click', function() {
        Swal.fire({
            title: 'Generate Production Routing API Key Token',
            html: `
                <div class="text-start small p-1 d-flex flex-column gap-2.5">
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">API Node Identifier Label</label>
                        <input type="text" id="apiTokenLabel" class="form-control bg-light" placeholder="e.g., DHL Shipping Sync Webhook Layer">
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#0f172a',
            confirmButtonText: 'Instantiate Token Security Key',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if(result.isConfirmed) {
                const randomHexSeed = Array.from({length: 32}, () => Math.floor(Math.random()*16).toString(16)).join('');
                Swal.fire({
                    icon: 'success',
                    title: 'Production API Key Generated',
                    html: `<p class="small text-muted">Ensure to store this cryptographic token string safely immediately:</p><input class="form-control font-monospace text-dark bg-light text-center small fw-bold" readonly value="sk_live_2026_${randomHexSeed}">`,
                    confirmButtonColor: '#0d6efd',
                    customClass: { popup: 'rounded-4' }
                });
            }
        });
    });

    // 3. LAUNCH MARKETING BROADCAST DISPATCHER FLOWS
    document.getElementById('btnLaunchNewsletterModal').addEventListener('click', function() {
        Swal.fire({
            title: 'Dispatch System-Wide Marketing Sweep',
            html: `
                <div class="text-start small p-1 d-flex flex-column gap-2.5">
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Campaign Headline Subject</label>
                        <input type="text" class="form-control bg-light" placeholder="e.g., Shopmart Platform Policy Update & Flash Deal Matrix">
                    </div>
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Target Segment Array Layout</label>
                        <select class="form-select bg-light">
                            <option>All Registered Consumer Email Nodes</option>
                            <option>Active Verified Merchant Operations Nodes</option>
                            <option>Staged/Unverified Seller Nodes Only</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Email Template Payload Configuration (HTML allowed)</label>
                        <textarea class="form-control bg-light small" rows="4" placeholder="Configure copy variations here..."></textarea>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#0f172a',
            confirmButtonText: 'Queue & Broadcast Campaign Outbound',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({icon:'success', title:'Broadcast Array Processing', text:'Newsletter campaign successfully added to system queue logs.'});
            }
        });
    });
</script>
</body>
</html>