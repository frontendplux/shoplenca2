CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Public User ID
    uid VARCHAR(50) NOT NULL UNIQUE,

    -- Basic Information
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(30),

    -- Authentication
    password VARCHAR(255) NOT NULL,
    log_token VARCHAR(255) DEFAULT NULL,

    -- Referral System
    referral_code VARCHAR(50) UNIQUE,
    referred_by VARCHAR(50) DEFAULT NULL,

    -- Password Reset
    forgot_token VARCHAR(255) DEFAULT NULL,
    forgot_token_expiry DATETIME DEFAULT NULL,

    -- Email Verification
    email_verified TINYINT(1) DEFAULT 0,
    email_verify_token VARCHAR(255) DEFAULT NULL,

    -- Account Status
    status ENUM(
        'active',
        'pending',
        'suspended',
        'banned',
        'deleted'
    ) DEFAULT 'pending',

    -- Security
    login_attempts INT DEFAULT 0,
    last_login DATETIME DEFAULT NULL,
    last_ip VARCHAR(45) DEFAULT NULL,

    -- Profile
    profile_picture VARCHAR(255) DEFAULT NULL,
    bio TEXT,

    -- Timestamps
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_email(email),
    INDEX idx_uid(uid),
    INDEX idx_username(username),
    INDEX idx_referral(referral_code),
    INDEX idx_referred_by(referred_by)
);

CREATE TABLE IF NOT EXISTS categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    name VARCHAR(255) NOT NULL,

    slug VARCHAR(255) NOT NULL UNIQUE,

    description TEXT,

    image VARCHAR(255) DEFAULT NULL,

    parent_id BIGINT UNSIGNED DEFAULT NULL,

    status ENUM(
        'active',
        'inactive'
    ) DEFAULT 'active',

    sort_order INT DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_parent(parent_id),
    INDEX idx_slug(slug),

    CONSTRAINT fk_category_parent
        FOREIGN KEY (parent_id)
        REFERENCES categories(id)
        ON DELETE SET NULL
);


CREATE TABLE IF NOT EXISTS sellers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    user_id BIGINT UNSIGNED NOT NULL,

    store_name VARCHAR(255) NOT NULL,

    store_slug VARCHAR(255) NOT NULL UNIQUE,

    business_name VARCHAR(255) DEFAULT NULL,

    business_type ENUM(
        'individual',
        'company'
    ) DEFAULT 'individual',

    description TEXT,

    logo VARCHAR(255) DEFAULT NULL,

    banner VARCHAR(255) DEFAULT NULL,

    email VARCHAR(255) DEFAULT NULL,

    phone VARCHAR(50) DEFAULT NULL,

    website VARCHAR(255) DEFAULT NULL,

    country VARCHAR(100) DEFAULT NULL,

    state VARCHAR(100) DEFAULT NULL,

    city VARCHAR(100) DEFAULT NULL,

    address TEXT,

    referral_code VARCHAR(50) DEFAULT NULL,

    referred_by VARCHAR(50) DEFAULT NULL,

    total_products INT DEFAULT 0,

    total_orders INT DEFAULT 0,

    total_sales DECIMAL(18,2) DEFAULT 0.00,

    total_earnings DECIMAL(18,2) DEFAULT 0.00,

    rating DECIMAL(3,2) DEFAULT 0.00,

    total_reviews INT DEFAULT 0,

    verification_status ENUM(
        'pending',
        'verified',
        'rejected'
    ) DEFAULT 'pending',

    status ENUM(
        'active',
        'inactive',
        'suspended',
        'banned'
    ) DEFAULT 'active',

    bank_name VARCHAR(255) DEFAULT NULL,

    account_name VARCHAR(255) DEFAULT NULL,

    account_number VARCHAR(50) DEFAULT NULL,

    last_login DATETIME DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_user(user_id),
    INDEX idx_store_slug(store_slug),
    INDEX idx_status(status),

    CONSTRAINT fk_seller_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS seller_documents (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    seller_id BIGINT UNSIGNED NOT NULL,

    document_type ENUM(
        'national_id',
        'passport',
        'drivers_license',
        'business_certificate',
        'utility_bill'
    ) NOT NULL,

    document_file VARCHAR(255) NOT NULL,

    verification_status ENUM(
        'pending',
        'approved',
        'rejected'
    ) DEFAULT 'pending',

    reviewed_at DATETIME DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (seller_id)
    REFERENCES sellers(id)
    ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    seller_id BIGINT UNSIGNED NOT NULL,

    category_id BIGINT UNSIGNED NOT NULL,

    name VARCHAR(255) NOT NULL,

    slug VARCHAR(255) NOT NULL UNIQUE,

    short_description TEXT,

    description LONGTEXT,

    sku VARCHAR(100) UNIQUE,

    barcode VARCHAR(100) DEFAULT NULL,

    product_type ENUM(
        'physical',
        'digital',
        'service'
    ) DEFAULT 'physical',

    brand VARCHAR(255) DEFAULT NULL,

    price DECIMAL(18,2) NOT NULL,

    sale_price DECIMAL(18,2) DEFAULT NULL,

    cost_price DECIMAL(18,2) DEFAULT NULL,

    quantity INT DEFAULT 0,

    min_quantity INT DEFAULT 1,

    weight DECIMAL(10,2) DEFAULT NULL,

    length DECIMAL(10,2) DEFAULT NULL,

    width DECIMAL(10,2) DEFAULT NULL,

    height DECIMAL(10,2) DEFAULT NULL,

    thumbnail VARCHAR(255) DEFAULT NULL,

    featured TINYINT(1) DEFAULT 0,

    views BIGINT DEFAULT 0,

    total_sales BIGINT DEFAULT 0,

    total_reviews BIGINT DEFAULT 0,

    average_rating DECIMAL(3,2) DEFAULT 0.00,

    status ENUM(
        'draft',
        'pending',
        'active',
        'inactive',
        'out_of_stock',
        'deleted'
    ) DEFAULT 'draft',

    meta_title VARCHAR(255) DEFAULT NULL,

    meta_keywords TEXT,

    meta_description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_seller(seller_id),
    INDEX idx_category(category_id),
    INDEX idx_status(status),
    INDEX idx_slug(slug),

    CONSTRAINT fk_product_seller
        FOREIGN KEY (seller_id)
        REFERENCES sellers(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_product_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS product_images (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    product_id BIGINT UNSIGNED NOT NULL,

    image VARCHAR(255) NOT NULL,

    sort_order INT DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS product_variants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    product_id BIGINT UNSIGNED NOT NULL,

    variant_name VARCHAR(100) NOT NULL,

    variant_value VARCHAR(100) NOT NULL,

    price DECIMAL(18,2) DEFAULT NULL,

    quantity INT DEFAULT 0,

    sku VARCHAR(100) DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS product_reviews (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    product_id BIGINT UNSIGNED NOT NULL,

    user_id BIGINT UNSIGNED NOT NULL,

    rating TINYINT NOT NULL,

    review TEXT,

    status ENUM(
        'pending',
        'approved',
        'rejected'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS promotions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    title VARCHAR(255) NOT NULL,

    description TEXT,

    promo_type ENUM(
        'banner',
        'flash_sale',
        'product_discount',
        'category_discount',
        'seller_discount',
        'coupon'
    ) NOT NULL,

    discount_type ENUM(
        'percentage',
        'fixed'
    ) DEFAULT NULL,

    discount_value DECIMAL(18,2) DEFAULT 0.00,

    banner_image VARCHAR(255) DEFAULT NULL,

    promo_code VARCHAR(100) DEFAULT NULL,

    minimum_order_amount DECIMAL(18,2) DEFAULT 0.00,

    maximum_discount DECIMAL(18,2) DEFAULT NULL,

    usage_limit INT DEFAULT NULL,

    used_count INT DEFAULT 0,

    start_date DATETIME NOT NULL,

    end_date DATETIME NOT NULL,

    status ENUM(
        'draft',
        'active',
        'expired',
        'disabled'
    ) DEFAULT 'draft',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS promotion_products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    promotion_id BIGINT UNSIGNED NOT NULL,

    product_id BIGINT UNSIGNED NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY(promotion_id, product_id),

    FOREIGN KEY (promotion_id)
        REFERENCES promotions(id)
        ON DELETE CASCADE,

    FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS promotion_categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    promotion_id BIGINT UNSIGNED NOT NULL,

    category_id BIGINT UNSIGNED NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY(promotion_id, category_id),

    FOREIGN KEY (promotion_id)
        REFERENCES promotions(id)
        ON DELETE CASCADE,

    FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS promotion_sellers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    promotion_id BIGINT UNSIGNED NOT NULL,

    seller_id BIGINT UNSIGNED NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY(promotion_id, seller_id),

    FOREIGN KEY (promotion_id)
        REFERENCES promotions(id)
        ON DELETE CASCADE,

    FOREIGN KEY (seller_id)
        REFERENCES sellers(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS promotion_usage (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    promotion_id BIGINT UNSIGNED NOT NULL,

    user_id BIGINT UNSIGNED NOT NULL,

    order_id BIGINT UNSIGNED DEFAULT NULL,

    discount_amount DECIMAL(18,2) DEFAULT 0.00,

    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (promotion_id)
        REFERENCES promotions(id)
        ON DELETE CASCADE,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);




CREATE TABLE IF NOT EXISTS carts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    user_id BIGINT UNSIGNED NOT NULL,

    total_items INT DEFAULT 0,

    total_amount DECIMAL(18,2) DEFAULT 0.00,

    status ENUM(
        'active',
        'ordered',
        'abandoned'
    ) DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY(user_id),

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS cart_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    cart_id BIGINT UNSIGNED NOT NULL,

    product_id BIGINT UNSIGNED NOT NULL,

    seller_id BIGINT UNSIGNED NOT NULL,

    quantity INT NOT NULL DEFAULT 1,

    unit_price DECIMAL(18,2) NOT NULL,

    total_price DECIMAL(18,2) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (cart_id)
        REFERENCES carts(id)
        ON DELETE CASCADE,

    FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE CASCADE,

    FOREIGN KEY (seller_id)
        REFERENCES sellers(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS wishlists (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT UNSIGNED NOT NULL,

    product_id BIGINT UNSIGNED NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY(user_id, product_id),

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    order_number VARCHAR(100) NOT NULL UNIQUE,

    user_id BIGINT UNSIGNED NOT NULL,

    subtotal DECIMAL(18,2) DEFAULT 0.00,

    shipping_fee DECIMAL(18,2) DEFAULT 0.00,

    tax DECIMAL(18,2) DEFAULT 0.00,

    discount DECIMAL(18,2) DEFAULT 0.00,

    total_amount DECIMAL(18,2) DEFAULT 0.00,

    payment_method VARCHAR(100),

    payment_reference VARCHAR(255),

    payment_status ENUM(
        'pending',
        'paid',
        'failed',
        'refunded'
    ) DEFAULT 'pending',

    order_status ENUM(
        'pending',
        'processing',
        'shipped',
        'delivered',
        'cancelled',
        'returned'
    ) DEFAULT 'pending',

    customer_name VARCHAR(255),

    customer_email VARCHAR(255),

    customer_phone VARCHAR(50),

    shipping_address TEXT,

    notes TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_user(user_id),
    INDEX idx_order(order_number),

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    order_id BIGINT UNSIGNED NOT NULL,

    product_id BIGINT UNSIGNED NOT NULL,

    seller_id BIGINT UNSIGNED NOT NULL,

    product_name VARCHAR(255) NOT NULL,

    sku VARCHAR(100),

    quantity INT NOT NULL,

    unit_price DECIMAL(18,2) NOT NULL,

    total_price DECIMAL(18,2) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id)
        REFERENCES orders(id)
        ON DELETE CASCADE,

    FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE CASCADE,

    FOREIGN KEY (seller_id)
        REFERENCES sellers(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_tracking (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    order_id BIGINT UNSIGNED NOT NULL,

    status VARCHAR(100) NOT NULL,

    comment TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id)
        REFERENCES orders(id)
        ON DELETE CASCADE
);



CREATE TABLE IF NOT EXISTS admins (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    firstname VARCHAR(100) NOT NULL,

    lastname VARCHAR(100) NOT NULL,

    username VARCHAR(100) NOT NULL UNIQUE,

    email VARCHAR(255) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    log_token VARCHAR(255) DEFAULT NULL,

    role_id BIGINT UNSIGNED DEFAULT NULL,

    profile_image VARCHAR(255) DEFAULT NULL,

    phone VARCHAR(30) DEFAULT NULL,

    two_factor_secret VARCHAR(255) DEFAULT NULL,

    email_verified TINYINT(1) DEFAULT 0,

    login_attempts INT DEFAULT 0,

    last_login DATETIME DEFAULT NULL,

    last_ip VARCHAR(45) DEFAULT NULL,

    status ENUM(
        'active',
        'inactive',
        'suspended'
    ) DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_email(email),
    INDEX idx_username(username),
    INDEX idx_role(role_id)
);


CREATE TABLE IF NOT EXISTS admin_roles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL UNIQUE,

    description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS admin_permissions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    permission_key VARCHAR(100) NOT NULL UNIQUE,

    description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin_role_permissions (
    role_id BIGINT UNSIGNED NOT NULL,

    permission_id BIGINT UNSIGNED NOT NULL,

    PRIMARY KEY(role_id, permission_id),

    FOREIGN KEY (role_id)
        REFERENCES admin_roles(id)
        ON DELETE CASCADE,

    FOREIGN KEY (permission_id)
        REFERENCES admin_permissions(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS admin_login_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    admin_id BIGINT UNSIGNED NOT NULL,

    ip_address VARCHAR(45),

    user_agent TEXT,

    status ENUM(
        'success',
        'failed'
    ) DEFAULT 'success',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (admin_id)
        REFERENCES admins(id)
        ON DELETE CASCADE
);

ALTER TABLE admins
ADD CONSTRAINT fk_admin_role
FOREIGN KEY (role_id)
REFERENCES admin_roles(id)
ON DELETE SET NULL;



CREATE TABLE IF NOT EXISTS ads (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    seller_id BIGINT UNSIGNED DEFAULT NULL,

    product_id BIGINT UNSIGNED DEFAULT NULL,

    title VARCHAR(255) NOT NULL,

    description TEXT,

    image VARCHAR(255) NOT NULL,

    target_url VARCHAR(500) NOT NULL,

    placement ENUM(
        'homepage_top',
        'homepage_middle',
        'homepage_bottom',
        'category_page',
        'product_page',
        'search_page',
        'sidebar',
        'popup'
    ) NOT NULL,

    ad_type ENUM(
        'banner',
        'product',
        'video',
        'sponsored'
    ) DEFAULT 'banner',

    pricing_model ENUM(
        'cpc',
        'cpm',
        'fixed'
    ) DEFAULT 'fixed',

    budget DECIMAL(18,2) DEFAULT 0.00,

    amount_spent DECIMAL(18,2) DEFAULT 0.00,

    impressions BIGINT DEFAULT 0,

    clicks BIGINT DEFAULT 0,

    status ENUM(
        'pending',
        'approved',
        'active',
        'paused',
        'expired',
        'rejected'
    ) DEFAULT 'pending',

    start_date DATETIME NOT NULL,

    end_date DATETIME NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_seller(seller_id),
    INDEX idx_product(product_id),
    INDEX idx_status(status),

    FOREIGN KEY (seller_id)
        REFERENCES sellers(id)
        ON DELETE SET NULL,

    FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS ad_clicks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    ad_id BIGINT UNSIGNED NOT NULL,

    user_id BIGINT UNSIGNED DEFAULT NULL,

    ip_address VARCHAR(45),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (ad_id)
        REFERENCES ads(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS ad_impressions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    ad_id BIGINT UNSIGNED NOT NULL,

    user_id BIGINT UNSIGNED DEFAULT NULL,

    ip_address VARCHAR(45),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (ad_id)
        REFERENCES ads(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS ad_payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    ad_id BIGINT UNSIGNED NOT NULL,

    seller_id BIGINT UNSIGNED NOT NULL,

    amount DECIMAL(18,2) NOT NULL,

    payment_reference VARCHAR(255),

    payment_method VARCHAR(100),

    status ENUM(
        'pending',
        'paid',
        'failed',
        'refunded'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (ad_id)
        REFERENCES ads(id)
        ON DELETE CASCADE,

    FOREIGN KEY (seller_id)
        REFERENCES sellers(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS payment_gateways (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    name VARCHAR(100) NOT NULL,

    code VARCHAR(100) NOT NULL UNIQUE,

    description TEXT,

    logo VARCHAR(255) DEFAULT NULL,

    public_key TEXT,

    secret_key TEXT,

    encryption_key TEXT,

    webhook_secret TEXT,

    sandbox_mode TINYINT(1) DEFAULT 1,

    status ENUM(
        'active',
        'inactive'
    ) DEFAULT 'active',

    sort_order INT DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    user_id BIGINT UNSIGNED DEFAULT NULL,

    order_id BIGINT UNSIGNED DEFAULT NULL,

    gateway_id BIGINT UNSIGNED NOT NULL,

    amount DECIMAL(18,2) NOT NULL,

    currency VARCHAR(10) DEFAULT 'NGN',

    gateway_reference VARCHAR(255) DEFAULT NULL,

    transaction_reference VARCHAR(255) NOT NULL UNIQUE,

    payment_method VARCHAR(100) DEFAULT NULL,

    status ENUM(
        'pending',
        'successful',
        'failed',
        'cancelled',
        'refunded'
    ) DEFAULT 'pending',

    paid_at DATETIME DEFAULT NULL,

    gateway_response LONGTEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_user(user_id),
    INDEX idx_order(order_id),
    INDEX idx_gateway(gateway_id),

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL,

    FOREIGN KEY (order_id)
        REFERENCES orders(id)
        ON DELETE SET NULL,

    FOREIGN KEY (gateway_id)
        REFERENCES payment_gateways(id)
        ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS withdrawals (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    uid VARCHAR(50) NOT NULL UNIQUE,

    seller_id BIGINT UNSIGNED NOT NULL,

    amount DECIMAL(18,2) NOT NULL,

    bank_name VARCHAR(255) NOT NULL,

    account_name VARCHAR(255) NOT NULL,

    account_number VARCHAR(50) NOT NULL,

    status ENUM(
        'pending',
        'approved',
        'paid',
        'rejected'
    ) DEFAULT 'pending',

    processed_by BIGINT UNSIGNED DEFAULT NULL,

    processed_at DATETIME DEFAULT NULL,

    notes TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (seller_id)
        REFERENCES sellers(id)
        ON DELETE CASCADE,

    FOREIGN KEY (processed_by)
        REFERENCES admins(id)
        ON DELETE SET NULL
);