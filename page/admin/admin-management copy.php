<?php
$current_logged_in_user = "SuperAdminNode";

$admins = [
    [
        'id' => 1, 'uid' => 'ADM-89432-QX', 'firstname' => 'Alexander', 'lastname' => 'Vanguard',
        'username' => 'alex_vanguard', 'email' => 'a.vanguard@shopmart-ops.com', 'role_id' => 1, 'role_name' => 'Super Administrator',
        'profile_image' => 'https://i.pravatar.cc/150?img=33', 'phone' => '+1 (555) 019-2834', 'email_verified' => 1,
        'login_attempts' => 0, 'last_login' => '2026-06-15 05:12:44', 'last_ip' => '192.168.42.105', 'status' => 'active'
    ],
    [
        'id' => 2, 'uid' => 'ADM-41205-ZK', 'firstname' => 'Elena', 'lastname' => 'Rostova',
        'username' => 'elena_ops', 'email' => 'e.rostova@shopmart-ops.com', 'role_id' => 2, 'role_name' => 'Compliance Officer',
        'profile_image' => 'https://i.pravatar.cc/150?img=47', 'phone' => '+1 (555) 014-9981', 'email_verified' => 1,
        'login_attempts' => 2, 'last_login' => '2026-06-14 18:44:02', 'last_ip' => '172.56.21.89', 'status' => 'active'
    ],
    [
        'id' => 3, 'uid' => 'ADM-10924-MP', 'firstname' => 'Marcus', 'lastname' => 'Brix',
        'username' => 'marcus_support', 'email' => 'm.brix@shopmart-ops.com', 'role_id' => 3, 'role_name' => 'Support Tier 2',
        'profile_image' => null, 'phone' => '+1 (555) 012-4412', 'email_verified' => 0,
        'login_attempts' => 5, 'last_login' => '2026-06-11 09:15:30', 'last_ip' => '204.14.88.3', 'status' => 'suspended'
    ]
];

$login_logs = [
    ['id' => 450, 'username' => 'alex_vanguard', 'ip_address' => '192.168.42.105', 'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)...', 'status' => 'success', 'created_at' => '2026-06-15 05:12:44'],
    ['id' => 449, 'username' => 'marcus_support', 'ip_address' => '204.14.88.9', 'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)...', 'status' => 'failed', 'created_at' => '2026-06-15 04:33:12'],
    ['id' => 448, 'username' => 'elena_ops', 'ip_address' => '172.56.21.89', 'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X)...', 'status' => 'success', 'created_at' => '2026-06-14 18:44:02']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IAM Security Control Center</title>
    <!-- Dependencies Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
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
        .security-telemetry-pill {
            background: #f1f5f9;
            border-radius: 12px;
            border: 1px solid var(--sm-glass-border);
        }
    </style>
</head>
<body>

<div class="container-xl my-4 my-lg-5" id="shopmart-admin-workspace">
    
    <!-- TOP STATUS TIER & SYSTEM INFO -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 p-3 bg-white rounded-4 border border-light-subtle">
        <div class="d-flex align-items-center gap-3 text-start">
            <div class="bg-dark text-info rounded-3 p-2.5 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="bi bi-shield-lock-fill fs-4 text-primary"></i>
            </div>
            <div>
                <h5 class="fw-bold text-dark mb-0.5">IAM Identity Core</h5>
                <span class="text-muted small">System Operations & Security Management</span>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-sm-block">
                <span class="text-muted x-small d-block" style="font-size:0.7rem;">Active Node Operator:</span>
                <strong class="text-dark font-monospace"><?= htmlspecialchars($current_logged_in_user) ?></strong>
            </div>
            <button class="btn btn-dark p-2 d-lg-none rounded-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileAdminSidebar" title="Toggle System Navigation Map">
                <i class="bi bi-list-nested text-primary fs-5"></i>
            </button>
        </div>
    </div>

    <div class="row g-4">
        
        <!-- ======================================================= -->
        <!-- ASIDE VIEWPORT CONTAINER: ENTIRELY ISOLATED & DISTINCT -->
        <!-- ======================================================= -->
        <aside class="col-lg-3 d-none d-lg-block text-start">
            <div class="dashboard-isolated-aside sticky-top" style="top: 24px; z-index: 10;">
                
                <div class="p-3 bg-light rounded-3 border border-light-subtle mb-4">
                    <span class="text-muted d-block font-monospace text-uppercase mb-1" style="font-size:0.65rem; letter-spacing:0.5px;">Global Architecture Status</span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="spinner-grow spinner-grow-sm text-success" role="status"></span>
                        <span class="fw-bold text-dark font-monospace small">Secure Clusters Operational</span>
                    </div>
                </div>

                <!-- Control Map Hierarchy -->
                <nav class="d-flex flex-column gap-1.5 small">
                    <span class="text-muted font-monospace text-uppercase px-3 mb-1.5 d-block" style="font-size:0.65rem; letter-spacing:1px;">Identity Vault</span>
                    
                    <a href="#admin-ledger" class="admin-nav-node active">
                        <i class="bi bi-people-fill fs-5 text-muted"></i> Admin Accounts
                    </a>
                    <a href="#role-matrix" class="admin-nav-node">
                        <i class="bi bi-person-workspace fs-5 text-muted"></i> Role Definitions
                    </a>
                    <a href="#permission-keys" class="admin-nav-node">
                        <i class="bi bi-key-fill fs-5 text-muted"></i> Global Access Matrix
                    </a>

                    <div class="border-top my-3"></div>
                    <span class="text-muted font-monospace text-uppercase px-3 mb-1.5 d-block" style="font-size:0.65rem; letter-spacing:1px;">Security Monitoring</span>

                    <a href="#login-audit-logs" class="admin-nav-node">
                        <i class="bi bi-terminal-split fs-5 text-muted"></i> Authentication Logs
                    </a>
                    <a href="#system-settings" class="admin-nav-node">
                        <i class="bi bi-cpu-fill fs-5 text-muted"></i> Kernel Settings
                    </a>

                    <div class="border-top my-3 pt-2"></div>
                    <a href="/logout" class="admin-nav-node text-danger">
                        <i class="bi bi-power fs-5 text-danger"></i> Destroy Session
                    </a>
                </nav>
            </div>
        </aside>

        <!-- ======================================================= -->
        <!-- MAIN ADMINISTRATIVE WORKSPACE                           -->
        <!-- ======================================================= -->
        <main class="col-12 col-lg-9 text-start">
            <div class="dashboard-isolated-main">
                
                <!-- PRIMARY ACTION BANNER TIER -->
                <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-3 mb-4 gap-3">
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Administrative Node Registry</h4>
                        <p class="text-muted small mb-0">Provision and audit system identities mapped within your core schema.</p>
                    </div>
                    <button class="btn btn-primary fw-bold px-4 py-2 rounded-3 d-flex align-items-center gap-2 shadow-sm" id="btnSpawnAdminNode">
                        <i class="bi bi-person-plus-fill fs-5"></i> Provision Admin Identity
                    </button>
                </div>

                <!-- SYSTEM ACCOUNTS DATA TABLE -->
                <div class="table-responsive border rounded-3 bg-white mb-5">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-uppercase font-monospace text-muted" style="font-size: 0.7rem;">
                            <tr>
                                <th scope="col" class="ps-3 py-3">Administrator Identity</th>
                                <th scope="col" class="py-3">Contact Payload</th>
                                <th scope="col" class="py-3">Security Clearances</th>
                                <th scope="col" class="py-3">Last Active Context</th>
                                <th scope="col" class="py-3">Status Block</th>
                                <th scope="col" class="pe-3 py-3 text-end">Operations</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($admins as $row): ?>
                            <tr>
                                <td class="ps-3 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <?php if (!empty($row['profile_image'])): ?>
                                            <img src="<?= htmlspecialchars($row['profile_image']) ?>" class="rounded-circle border" style="width: 40px; height: 40px; object-fit: cover;" alt="">
                                        <?php else: ?>
                                            <div class="bg-secondary-subtle text-secondary rounded-circle d-flex align-items-center justify-content-center font-bold font-monospace" style="width: 40px; height: 40px;">
                                                <?= strtoupper(substr($row['firstname'], 0, 1) . substr($row['lastname'], 0, 1)) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <span class="fw-bold text-dark d-block"><?= htmlspecialchars($row['firstname'] . ' ' . $row['lastname']) ?></span>
                                            <span class="text-muted font-monospace x-small" style="font-size: 0.68rem;">u: <?= htmlspecialchars($row['username']) ?> | ID: <?= htmlspecialchars($row['uid']) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-dark d-block"><?= htmlspecialchars($row['email']) ?></span>
                                    <span class="text-muted font-monospace x-small" style="font-size: 0.68rem;"><?= htmlspecialchars($row['phone'] ?? 'No Direct Phone Line') ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary fw-bold px-2.5 py-1.5 rounded-3 mb-1 d-inline-block">
                                        <i class="bi bi-shield-check me-1"></i> <?= htmlspecialchars($row['role_name'] ?? 'Unassigned Role') ?>
                                    </span>
                                    <div class="x-small font-monospace text-muted" style="font-size:0.65rem;">
                                        <?php if($row['email_verified']): ?>
                                            <span class="text-success"><i class="bi bi-check-circle-fill"></i> Email Confirmed</span>
                                        <?php else: ?>
                                            <span class="text-warning"><i class="bi bi-exclamation-circle-fill"></i> Pending Verification</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-dark d-block font-monospace" style="font-size: 0.75rem;"><?= htmlspecialchars($row['last_login'] ?? 'Never Synced') ?></span>
                                    <span class="text-muted font-monospace x-small" style="font-size: 0.68rem;">IP: <?= htmlspecialchars($row['last_ip'] ?? '0.0.0.0') ?></span>
                                </td>
                                <td>
                                    <?php 
                                    $statusStyle = match($row['status']) {
                                        'active' => 'bg-success-subtle text-success border-success',
                                        'inactive' => 'bg-warning-subtle text-warning border-warning',
                                        'suspended' => 'bg-danger-subtle text-danger border-danger',
                                        default => 'bg-secondary-subtle text-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $statusStyle ?> border border-opacity-10 fw-bold rounded-pill text-uppercase px-2.5 py-1.5">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </td>
                                <td class="pe-3 text-end">
                                    <button class="btn btn-outline-secondary btn-sm rounded-2 py-1 px-2" onclick="Swal.fire({icon: 'info', title: 'Edit Node Configurations', text: 'Staging configuration modifications for Admin Entry UID: <?= $row['uid'] ?>'});">
                                        <i class="bi bi-sliders"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- LIVE SECURITY ACCESS AUDIT TRACK TIER -->
                <div class="border-top pt-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-0.5"><i class="bi bi-terminal-dash text-danger me-1"></i> Live Kernel Auth Logs</h5>
                            <p class="text-muted small mb-0">Real-time mapping of historical connection updates bound to your `admin_login_logs` dataset.</p>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2.5">
                        <?php foreach($login_logs as $log): ?>
                        <div class="p-3 security-telemetry-pill d-flex flex-wrap align-items-center justify-content-between gap-3 text-start">
                            <div class="d-flex align-items-center gap-3">
                                <?php if($log['status'] === 'success'): ?>
                                    <span class="badge bg-success p-2 rounded-circle d-flex align-items-center justify-content-center" style="width:28px; height:28px;"><i class="bi bi-check-lg text-white"></i></span>
                                <?php else: ?>
                                    <span class="badge bg-danger p-2 rounded-circle d-flex align-items-center justify-content-center" style="width:28px; height:28px;"><i class="bi bi-shield-x text-white"></i></span>
                                <?php endif; ?>
                                <div>
                                    <span class="text-dark d-block small">Operator Identifier Session: <strong class="font-monospace"><?= htmlspecialchars($log['username']) ?></strong></span>
                                    <span class="text-muted x-small d-block text-truncate font-monospace" style="max-width: 450px; font-size:0.68rem;"><?= htmlspecialchars($log['user_agent']) ?></span>
                                </div>
                            </div>
                            <div class="text-md-end font-monospace">
                                <span class="badge bg-dark text-light small px-2 py-1 rounded mb-1 d-block text-md-end">IP: <?= htmlspecialchars($log['ip_address']) ?></span>
                                <span class="text-muted x-small d-block" style="font-size:0.65rem;"><?= htmlspecialchars($log['created_at']) ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<!-- ======================================================= -->
<!-- MOBILE RESPONSIVE SIDEBAR OFF-CANVAS BACKDROP           -->
<!-- ======================================================= -->
<div class="offcanvas offcanvas-start bg-white text-start" tabindex="-1" id="mobileAdminSidebar" style="width: 290px;">
    <div class="offcanvas-header border-bottom py-3">
        <div class="d-flex align-items-center gap-2.5">
            <i class="bi bi-shield-lock-fill fs-5 text-primary"></i>
            <h6 class="offcanvas-title fw-bold text-dark mb-0">IAM_CORE_CONSOLE</h6>
        </div>
        <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-3">
        <nav class="d-flex flex-column gap-1.5 small">
            <span class="text-muted font-monospace text-uppercase px-3 mb-1 d-block" style="font-size:0.62rem; letter-spacing:1px;">Identity Vault</span>
            <a href="#admin-ledger" class="admin-nav-node active" data-bs-dismiss="offcanvas"><i class="bi bi-people-fill fs-5 text-muted"></i> Admin Accounts</a>
            <a href="#role-matrix" class="admin-nav-node" data-bs-dismiss="offcanvas"><i class="bi bi-person-workspace fs-5 text-muted"></i> Role Definitions</a>
            <a href="#permission-keys" class="admin-nav-node" data-bs-dismiss="offcanvas"><i class="bi bi-key-fill fs-5 text-muted"></i> Global Access Matrix</a>
            <div class="border-top my-3"></div>
            <span class="text-muted font-monospace text-uppercase px-3 mb-1 d-block" style="font-size:0.62rem; letter-spacing:1px;">Security Monitoring</span>
            <a href="#login-audit-logs" class="admin-nav-node" data-bs-dismiss="offcanvas"><i class="bi bi-terminal-split fs-5 text-muted"></i> Authentication Logs</a>
            <a href="#system-settings" class="admin-nav-node" data-bs-dismiss="offcanvas"><i class="bi bi-cpu-fill fs-5 text-muted"></i> Kernel Settings</a>
            <div class="border-top my-3 pt-2"></div>
            <a href="/logout" class="admin-nav-node text-danger"><i class="bi bi-power fs-5 text-danger"></i> Destroy Session</a>
        </nav>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // ASYNCHRONOUS FORM INPUT GENERATION WITH PRE-VALIDATION ROUTINES VIA SWEETALERT2
    document.getElementById('btnSpawnAdminNode').addEventListener('click', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: '<span class="fw-bold fs-5 text-dark">Provision Administrative Node</span>',
            html: `
                <div class="text-start small p-1 d-flex flex-column gap-2.5" style="font-family:inherit;">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Firstname *</label>
                            <input type="text" id="admFirstname" class="form-control bg-light text-dark" placeholder="John">
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Lastname *</label>
                            <input type="text" id="admLastname" class="form-control bg-light text-dark" placeholder="Doe">
                        </div>
                    </div>
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Unique Username *</label>
                        <input type="text" id="admUsername" class="form-control bg-light text-dark font-monospace" placeholder="j_doe_ops">
                    </div>
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Official Operations Email *</label>
                        <input type="email" id="admEmail" class="form-control bg-light text-dark" placeholder="j.doe@shopmart-ops.com">
                    </div>
                    <div>
                        <label class="form-label text-muted fw-bold text-uppercase mb-1" style="font-size:0.65rem;">Assigned Structural Clearance Role *</label>
                        <select id="admRole" class="form-select bg-light text-dark">
                            <option value="1">Super Administrator</option>
                            <option value="2">Compliance Officer</option>
                            <option value="3">Support Tier 2</option>
                        </select>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#0f172a',
            confirmButtonText: 'Generate Master Node Account',
            cancelButtonText: 'Abort',
            customClass: { popup: 'rounded-4' },
            preConfirm: () => {
                const fn = document.getElementById('admFirstname').value.trim();
                const ln = document.getElementById('admLastname').value.trim();
                const un = document.getElementById('admUsername').value.trim();
                const em = document.getElementById('admEmail').value.trim();
                const rl = document.getElementById('admRole').value;
                
                if (!fn || !ln || !un || !em) {
                    Swal.showValidationMessage('Execution blocked: Ensure all primary identity attributes are filled.');
                    return false;
                }
                return { fn, ln, un, em, rl };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Provisioning Completed',
                    text: 'Master profile payload successfully injected to staging logs.',
                    confirmButtonColor: '#0d6efd',
                    customClass: { popup: 'rounded-4' }
                });
            }
        });
    });
</script>
</body>
</html>