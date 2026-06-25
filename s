CREATE TABLE IF NOT EXISTS promotions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    user_id BIGINT UNSIGNED DEFAULT NULL,

    title VARCHAR(255) NOT NULL,

    description TEXT,

    image VARCHAR(255) DEFAULT NULL,

    link VARCHAR(500) DEFAULT NULL,

    ad_type ENUM(
        'banner',
        'popup',
        'sidebar',
        'homepage',
        'category',
        'product',
        'social_post'
    ) DEFAULT 'banner',

    placement VARCHAR(100) DEFAULT NULL,

    target_category_id BIGINT UNSIGNED DEFAULT NULL,

    target_country VARCHAR(100) DEFAULT NULL,
    target_state VARCHAR(100) DEFAULT NULL,
    target_city VARCHAR(100) DEFAULT NULL,

    budget DECIMAL(12,2) DEFAULT 0.00,
    amount_spent DECIMAL(12,2) DEFAULT 0.00,

    views BIGINT DEFAULT 0,
    clicks BIGINT DEFAULT 0,

    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,

    status ENUM(
        'pending',
        'active',
        'paused',
        'expired',
        'rejected'
    ) DEFAULT 'pending',

    approved_by BIGINT UNSIGNED DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_status(status),
    INDEX idx_user(user_id),
    INDEX idx_category(target_category_id),
    INDEX idx_dates(start_date,end_date)
);


CREATE TABLE IF NOT EXISTS promotion_payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    promotion_id BIGINT UNSIGNED NOT NULL,

    user_id BIGINT UNSIGNED NOT NULL,

    amount DECIMAL(12,2) NOT NULL,

    currency VARCHAR(10) DEFAULT 'NGN',

    payment_method VARCHAR(50),

    transaction_ref VARCHAR(255),

    status ENUM(
        'pending',
        'success',
        'failed',
        'refunded'
    ) DEFAULT 'pending',

    paid_at DATETIME DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_promotion(promotion_id),
    INDEX idx_user(user_id)
);


CREATE TABLE IF NOT EXISTS promotion_stats (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    promotion_id BIGINT UNSIGNED NOT NULL,

    user_id BIGINT UNSIGNED DEFAULT NULL,

    action ENUM(
        'view',
        'click'
    ) NOT NULL,

    ip_address VARCHAR(45),

    user_agent TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_promotion(promotion_id),
    INDEX idx_action(action)
);

$uid = 'ADS' . time() . rand(1000,9999);

$ctr = ($clicks > 0 && $views > 0)
    ? round(($clicks / $views) * 100, 2)
    : 0;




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
    <button class="btn btn-outline-dark dropdown-toggle border-0 fw-medium d-flex align-items-center gap-1"
        type="button"
        data-bs-toggle="dropdown">

        <i class="bi bi-person-circle fs-5 text-primary"></i>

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
            <a class="dropdown-item" href="/account">
                <i class="bi bi-person me-2"></i>
                Profile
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
    Login
</a>

<a href="/signup" class="btn btn-warning ms-2">
    Sign Up
</a>

<?php endif; ?>