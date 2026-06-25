<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($company_info['title']) ?></title>
    <!-- SEO -->
    <meta name="description" content="<?= htmlspecialchars($company_info['description']) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($company_info['keyword']) ?>">
    <meta name="author" content="<?= htmlspecialchars($company_info['name']) ?>">
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($company_info['title']) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($company_info['description']) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($company_info['image']) ?>">
    <meta property="og:url" content="<?= htmlspecialchars('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>">
    <meta property="og:site_name" content="<?= htmlspecialchars($company_info['name']) ?>">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($company_info['title']) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($company_info['description']) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($company_info['image']) ?>">
    <!-- Canonical URL -->
    <link rel="canonical" href="<?= htmlspecialchars('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        /* Applying Google Font globally without custom styling layout */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>

    <div class="bg-warning text-dark text-center py-1 small fw-bold shadow-sm">
        <i class="bi bi-star-fill me-1"></i> Only Verified Admin Products. Free Delivery on Select Items!
    </div>

    <header class="bg-white sticky-top py-3">
        <div class="container-xl">
            <div class="row align-items-center gy-2">
                <div class="col-6 col-md-2 order-1">
                    <a href="/" class="d-flex align-items-center text-decoration-none text-dark fw-bolder fs-3 tracking-tight">
                        <?= $company_info['name'] ?>
                    </a>
                </div>

                <div class="col-12 col-md-6 order-3 order-md-2">
                    <form class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="search" class="form-control bg-light border-start-0 ps-0 text-dark" placeholder="Search products, brands and categories..." aria-label="Search">
                        <button class="btn btn-warning px-4 fw-bold text-white shadow-sm" type="submit">SEARCH</button>
                    </form>
                </div>

                <div class="col-6 col-md-4 order-2 order-md-3 text-end d-flex align-items-center justify-content-end gap-3">
                    
                    <div class="dropdown d-none">
                        <button class="btn btn-outline-dark dropdown-toggle border-0 fw-medium d-flex align-items-center gap-1" type="button" id="adminDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-fill-gear fs-5 text-warning"></i>
                            <span class="d-none d-lg-inline">Admin Panel</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="adminDropdown">
                            <li><h6 class="dropdown-header">Store Management</h6></li>
                            <li><a class="dropdown-item py-2" href="#" id="btnNewProduct"><i class="bi bi-plus-circle me-2 text-success"></i>Add New Product</a></li>
                            <li><a class="dropdown-item py-2" href="#"><i class="bi bi-grid-3x3-gap me-2 text-primary"></i>Manage Inventory</a></li>
                            <li><a class="dropdown-item py-2" href="#" id="btnViewSales"><i class="bi bi-graph-up me-2 text-info"></i>Sales Analytics</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>

                    <?php
$auth = $headerAuth->check_if_user_is_log_in();
?>

<?php if($auth['success'] && $auth['status'] == 'admin'): ?>

<div class="dropdown">
    <button class="btn btn-outline-dark dropdown-toggle border-0 fw-medium d-flex align-items-center gap-1"
        type="button"
        id="adminDropdown"
        data-bs-toggle="dropdown"
        aria-expanded="false">

        <i class="bi bi-person-fill-gear fs-5 text-warning"></i>
        <span class="d-none d-lg-inline">
            <?= htmlspecialchars($auth['data']['firstname']) ?>
        </span>

    </button>

    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
        <li>
            <h6 class="dropdown-header">
                Admin Panel
            </h6>
        </li>

        <li>
            <a class="dropdown-item py-2" href="#" id="btnNewProduct">
                <i class="bi bi-plus-circle me-2 text-success"></i>
                Add New Product
            </a>
        </li>

        <li>
            <a class="dropdown-item py-2" href="#">
                <i class="bi bi-grid-3x3-gap me-2 text-primary"></i>
                Manage Inventory
            </a>
        </li>

        <li>
            <a class="dropdown-item py-2" href="#" id="btnViewSales">
                <i class="bi bi-graph-up me-2 text-info"></i>
                Sales Analytics
            </a>
        </li>

        <li><hr class="dropdown-divider"></li>

        <li>
            <a class="dropdown-item py-2 text-danger" href="/logout">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </a>
        </li>
    </ul>
</div>

<?php elseif($auth['success'] && $auth['status'] == 'member'): ?>

<div class="dropdown">
    <button class="btn btn-outline-dark dropdown-toggle border-0 fw-medium d-flex align-items-center gap-2"
        type="button"
        data-bs-toggle="dropdown">

        <i class="bi bi-person-circle fs-5"></i>

        <span class="d-none d-lg-inline">
            <?= htmlspecialchars($auth['data']['firstname']) ?>
        </span>

    </button>

    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
        <li>
            <h6 class="dropdown-header">
                My Account
            </h6>
        </li>

        <li>
            <a class="dropdown-item" href="/member">
                <i class="bi bi-person me-2"></i>
                Overview 
            </a>
        </li>

        <li>
            <a class="dropdown-item" href="/orders">
                <i class="bi bi-bag me-2"></i>
                My Orders
            </a>
        </li>

        <li>
            <a class="dropdown-item" href="/wishlist">
                <i class="bi bi-heart me-2"></i>
                Wishlist
            </a>
        </li>

        <li><hr class="dropdown-divider"></li>

        <li>
            <a class="dropdown-item text-danger" href="/logout">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </a>
        </li>
    </ul>
</div>

<?php else: ?>

<a href="/login" class="btn btn-outline-dark">
    Login/signup
</a>

<?php endif; ?>

                    <div class="dropdown d-none d-sm-inline">
                        <button class="btn btn-light bg-transparent border-0 fw-medium d-flex align-items-center gap-1" type="button" id="helpDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-question-circle fs-5"></i>
                            <span class="d-none d-lg-inline">Help</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="helpDropdown">
                            <li><a class="dropdown-item" href="#">FAQs</a></li>
                            <li><a class="dropdown-item" href="#">Track Order</a></li>
                            <li><a class="dropdown-item" href="#">Contact Support</a></li>
                        </ul>
                    </div>

                    <a href="#" class="btn btn-light bg-transparent border-0 fw-medium d-flex align-items-center gap-2 position-relative text-dark text-decoration-none">
                        <i class="bi bi-cart3 fs-5 text-warning"></i>
                        <span class="d-none d-lg-inline">Cart</span>
                        <span class="position-absolute top-0 start-50 translate-middle-x badge rounded-pill bg-danger small">
                            0
                        </span>
                    </a>

                </div>
            </div>
        </div>
    </header>