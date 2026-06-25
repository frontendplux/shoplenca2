<?php
class Home{
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function Landing(){
        $sql = $this->conn->prepare("
            SELECT
                id,
                uid,
                name,
                slug,
                description,
                image
            FROM categories
            WHERE parent_id IS NULL
            AND status = 'active'
            ORDER BY sort_order ASC, name ASC
        ");

        $sql->execute();

        $result = $sql->get_result();

        $categories = [];

        while($row = $result->fetch_assoc()){
            $categories[] = $row;
        }

        return [
            'success' => true,
            'category' => $categories
        ];
    }
}
  $home=new Home($conn);
include __DIR__."/../component/head.php";
?>
    <!-- HERO HEADER SECTION -->
    <section id="hero-section" class="container-xl my-4">
        <div class="row g-3">
            
            <!-- 1. CATEGORY SIDEBAR (Hidden on mobile/tablet, vital for Jumia design) -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="bg-white rounded shadow-sm p-2 h-100">
                    <div class="list-group list-group-flush small">
                        <?php foreach($home->Landing()['category'] as $category): ?>
                        <a href="/<?= htmlspecialchars($category['slug']) ?>" class="list-group-item list-group-item-action border-0 py-2 text-dark d-flex align-items-center justify-content-between">
                            <span>
                                <i class="bi <?= htmlspecialchars($category['image']) ?> me-2 text-muted"></i>
                                <?= htmlspecialchars($category['name']) ?>
                            </span>
                            <i class="bi bi-chevron-right small text-muted"></i>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- 2. MAIN SWIPER SLIDER (The Hero Banner Centerpiece) -->
            <div class="col-12 col-md-8 col-lg-6">
                <!-- Swiper Slider Container -->
                <div class="swiper heroSwiper rounded shadow-sm h-100 text-white overflow-hidden" style="min-height: 380px;">
                    <div class="swiper-wrapper">
                        
                        <!-- Slide 1 -->
                        <div class="swiper-slide bg-dark d-flex flex-column justify-content-center p-5 position-relative" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('https://picsum.photos/800/450?random=1') center/cover no-repeat;">
                            <span class="badge bg-warning text-dark align-self-start mb-2 fw-bold tracking-wider">NEW ARRIVALS</span>
                            <h1 class="display-6 fw-bold mb-3">Premium Audio Collection</h1>
                            <p class="lead d-none d-sm-block mb-4">Curated directly by the store administrator. Quality sound, guaranteed authentic.</p>
                            <a href="#" class="btn btn-warning text-white fw-bold px-4 py-2 align-self-start shadow">Shop The Collection</a>
                        </div>
                        
                        <!-- Slide 2 -->
                        <div class="swiper-slide bg-secondary d-flex flex-column justify-content-center p-5 position-relative" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('https://picsum.photos/800/450?random=2') center/cover no-repeat;">
                            <span class="badge bg-danger align-self-start mb-2 fw-bold tracking-wider">LIMITED STOCK</span>
                            <h1 class="display-6 fw-bold mb-3">Next-Gen Smartphone Deals</h1>
                            <p class="lead d-none d-sm-block mb-4">Unpack global flagship devices with premium store warranties.</p>
                            <a href="#" class="btn btn-warning text-white fw-bold px-4 py-2 align-self-start shadow">Explore Devices</a>
                        </div>

                    </div>
                    <!-- Swiper navigation helpers -->
                    <div class="swiper-button-next text-warning d-none d-sm-flex"></div>
                    <div class="swiper-button-prev text-warning d-none d-sm-flex"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

            <!-- 3. RIGHT HAND QUICK CARDS (Info Hub / Jumia Utility Blocks) -->
            <div class="col-12 col-md-4 col-lg-3 d-none d-lg-flex flex-column gap-3">
                
                <!-- Quick Card 1: Customer Support Guarantee -->
                <div class="bg-white rounded shadow-sm p-3 flex-grow-1 d-flex align-items-center gap-3">
                    <div class="bg-warning-subtle text-warning rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-shield-check fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold text-dark">100% Admin Verified</h6>
                        <p class="text-muted small mb-0">Zero third-party vendors. Complete buyer protection.</p>
                    </div>
                </div>

                <!-- Quick Card 2: Return Policy Info -->
                <div class="bg-white rounded shadow-sm p-3 flex-grow-1 d-flex align-items-center gap-3">
                    <div class="bg-danger-subtle text-danger rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-truck fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold text-dark">Express Delivery</h6>
                        <p class="text-muted small mb-0">Dispatched straight from our central hub warehouse.</p>
                    </div>
                </div>

                <!-- Quick Card 3: Administrative Store Status Alert Card -->
                <div class="bg-dark text-white rounded shadow-sm p-3 flex-grow-1 d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-semibold text-warning">STORE STATUS</span>
                        <span class="badge bg-success border border-light rounded-circle p-1" style="width: 10px; height: 10px;"><span class="visually-hidden">Online</span></span>
                    </div>
                    <p class="small text-light-50 mb-2">The administrator is currently processing store arrivals. Check back hourly for fresh additions!</p>
                    <a href="#" class="text-warning text-decoration-none small fw-bold d-flex align-items-center gap-1">
                        View Catalog <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            </div>

        </div>
    </section>

<section id="categories-slider-row" class="container-xl my-4">
    <div class="bg-white rounded shadow-sm p-3 border border-light">
        
        <div class="swiper categorySwiper pb-2">
            <div class="swiper-wrapper">
                
              <?php foreach($home->Landing()['category'] as $category): ?>
                <div class="swiper-slide text-center">
                    <a href="/<?= htmlspecialchars($category['slug']) ?>" class="text-decoration-none text-dark d-block group py-2">

                        <div class="bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center border border-2 border-transparent transition-all shadow-sm" style="width: 65px; height: 65px;">
                            <i class="bi <?= !empty($category['image']) ? htmlspecialchars($category['image']) : 'bi-grid' ?> fs-2 text-warning"></i>
                        </div>

                        <p class="mt-2 small fw-medium mb-0 text-truncate px-1">
                            <?= htmlspecialchars($category['name']) ?>
                        </p>

                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="swiper-button-next text-dark bg-white border shadow-sm rounded-circle" style="width:32px; height:32px; --swiper-navigation-size: 14px;"></div>
            <div class="swiper-button-prev text-dark bg-white border shadow-sm rounded-circle" style="width:32px; height:32px; --swiper-navigation-size: 14px;"></div>
        </div>

    </div>
</section>
    <!-- FLASH SALE SECTION -->
<section id="flash-sale-section" class="container-xl my-4">
    <div class="bg-white rounded shadow-sm overflow-hidden">
        
        <!-- Flash Sale Accent Header Bar -->
        <div class="bg-danger text-white p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-lightning-charge-fill fs-4 text-warning animate-pulse"></i>
                <h5 class="mb-0 fw-bold text-uppercase tracking-wide">Flash Sales</h5>
                
                <!-- Countdown Clock Widget -->
                <div class="d-flex align-items-center gap-1 ms-3 bg-dark bg-opacity-25 px-2 py-1 rounded small font-monospace">
                    <span class="fw-bold text-warning" id="flash-hours">00</span>h : 
                    <span class="fw-bold text-warning" id="flash-minutes">00</span>m : 
                    <span class="fw-bold text-warning" id="flash-seconds">00</span>s
                </div>
            </div>
            <a href="#" class="text-white text-decoration-none small fw-bold d-flex align-items-center gap-1 hover-opacity">
                SEE ALL <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        <!-- Flash Sale Swiper Carousel Container -->
        <div class="p-3 bg-light">
            <div class="swiper flashSwiper pb-4">
                <div class="swiper-wrapper">
                    
                    <!-- Product Card 1 -->
                    <div class="swiper-slide h-auto">
                        <div class="card h-100 border-0 shadow-sm position-relative overflow-hidden group">
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2 z-1">-45%</span>
                            <img src="https://picsum.photos/300/300?random=11" class="card-img-top p-2 bg-white rounded-2" alt="Product Image" style="object-fit: contain; height: 180px;">
                            <div class="card-body p-2 d-flex flex-column justify-content-between">
                                <div>
                                    <p class="text-dark text-truncate mb-1 small fw-medium">Wireless Noise-Cancelling Headphones</p>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="fs-6 fw-bold text-dark">$89.99</span>
                                        <span class="text-muted text-decoration-line-through small">$164.99</span>
                                    </div>
                                    <!-- Stock Progress Bar Indicator -->
                                    <div class="progress mb-1" style="height: 6px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="text-muted text-start d-block" style="font-size: 0.75rem;">12 items left</span>
                                </div>
                                <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 shadow-sm py-2">ADD TO CART</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 2 -->
                    <div class="swiper-slide h-auto">
                        <div class="card h-100 border-0 shadow-sm position-relative overflow-hidden">
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2 z-1">-20%</span>
                            <img src="https://picsum.photos/300/300?random=12" class="card-img-top p-2 bg-white rounded-2" alt="Product Image" style="object-fit: contain; height: 180px;">
                            <div class="card-body p-2 d-flex flex-column justify-content-between">
                                <div>
                                    <p class="text-dark text-truncate mb-1 small fw-medium">Admin Edition Mechanical Keyboard</p>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="fs-6 fw-bold text-dark">$45.00</span>
                                        <span class="text-muted text-decoration-line-through small">$56.25</span>
                                    </div>
                                    <div class="progress mb-1" style="height: 6px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="text-muted text-start d-block" style="font-size: 0.75rem;">34 items left</span>
                                </div>
                                <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 shadow-sm py-2">ADD TO CART</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 3 -->
                    <div class="swiper-slide h-auto">
                        <div class="card h-100 border-0 shadow-sm position-relative overflow-hidden">
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2 z-1">-60%</span>
                            <img src="https://picsum.photos/300/300?random=13" class="card-img-top p-2 bg-white rounded-2" alt="Product Image" style="object-fit: contain; height: 180px;">
                            <div class="card-body p-2 d-flex flex-column justify-content-between">
                                <div>
                                    <p class="text-dark text-truncate mb-1 small fw-medium">4K Ultra-HD Action Camera Waterproof</p>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="fs-6 fw-bold text-dark">$119.00</span>
                                        <span class="text-muted text-decoration-line-through small">$297.50</span>
                                    </div>
                                    <div class="progress mb-1" style="height: 6px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 90%" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="text-muted text-start d-block" style="font-size: 0.75rem;">3 items left</span>
                                </div>
                                <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 shadow-sm py-2">ADD TO CART</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 4 -->
                    <div class="swiper-slide h-auto">
                        <div class="card h-100 border-0 shadow-sm position-relative overflow-hidden">
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2 z-1">-15%</span>
                            <img src="https://picsum.photos/300/300?random=14" class="card-img-top p-2 bg-white rounded-2" alt="Product Image" style="object-fit: contain; height: 180px;">
                            <div class="card-body p-2 d-flex flex-column justify-content-between">
                                <div>
                                    <p class="text-dark text-truncate mb-1 small fw-medium">Minimalist Smart Watch V2</p>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="fs-6 fw-bold text-dark">$72.25</span>
                                        <span class="text-muted text-decoration-line-through small">$85.00</span>
                                    </div>
                                    <div class="progress mb-1" style="height: 6px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 15%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="text-muted text-start d-block" style="font-size: 0.75rem;">80 items left</span>
                                </div>
                                <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 shadow-sm py-2">ADD TO CART</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 5 -->
                    <div class="swiper-slide h-auto">
                        <div class="card h-100 border-0 shadow-sm position-relative overflow-hidden">
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2 z-1">-30%</span>
                            <img src="https://picsum.photos/300/300?random=15" class="card-img-top p-2 bg-white rounded-2" alt="Product Image" style="object-fit: contain; height: 180px;">
                            <div class="card-body p-2 d-flex flex-column justify-content-between">
                                <div>
                                    <p class="text-dark text-truncate mb-1 small fw-medium">Ergonomic Wireless Control Mouse</p>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="fs-6 fw-bold text-dark">$28.00</span>
                                        <span class="text-muted text-decoration-line-through small">$40.00</span>
                                    </div>
                                    <div class="progress mb-1" style="height: 6px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="text-muted text-start d-block" style="font-size: 0.75rem;">19 items left</span>
                                </div>
                                <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 shadow-sm py-2">ADD TO CART</button>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- Navigation Arrows -->
                <div class="swiper-button-next text-warning small-arrow"></div>
                <div class="swiper-button-prev text-warning small-arrow"></div>
                <!-- Pagination dots -->
                <div class="swiper-pagination"></div>
            </div>
        </div>

    </div>
</section>


<!-- CATEGORY SHOWCASE (Double Row Grid) -->
<section class="container-xl my-5">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="fw-bold m-0">Top Picks for You</h4>
        <a href="#" class="btn btn-outline-warning btn-sm">View All</a>
    </div>

    <div class="swiper gridSwiper">
        <div class="swiper-wrapper">
            <!-- We generate 12 items, grouped into 6 slides of 2 items each -->
            <div class="swiper-slide"><div class="card h-100 border-0 shadow-sm"><img src="https://picsum.photos/200/200?random=21" class="card-img-top p-2" alt="..."><div class="card-body p-2 small">Product 1</div></div></div>
            <div class="swiper-slide"><div class="card h-100 border-0 shadow-sm"><img src="https://picsum.photos/200/200?random=22" class="card-img-top p-2" alt="..."><div class="card-body p-2 small">Product 2</div></div></div>
            <div class="swiper-slide"><div class="card h-100 border-0 shadow-sm"><img src="https://picsum.photos/200/200?random=23" class="card-img-top p-2" alt="..."><div class="card-body p-2 small">Product 3</div></div></div>
            <div class="swiper-slide"><div class="card h-100 border-0 shadow-sm"><img src="https://picsum.photos/200/200?random=24" class="card-img-top p-2" alt="..."><div class="card-body p-2 small">Product 4</div></div></div>
            <div class="swiper-slide"><div class="card h-100 border-0 shadow-sm"><img src="https://picsum.photos/200/200?random=25" class="card-img-top p-2" alt="..."><div class="card-body p-2 small">Product 5</div></div></div>
            <div class="swiper-slide"><div class="card h-100 border-0 shadow-sm"><img src="https://picsum.photos/200/200?random=26" class="card-img-top p-2" alt="..."><div class="card-body p-2 small">Product 6</div></div></div>
            <div class="swiper-slide"><div class="card h-100 border-0 shadow-sm"><img src="https://picsum.photos/200/200?random=27" class="card-img-top p-2" alt="..."><div class="card-body p-2 small">Product 7</div></div></div>
            <div class="swiper-slide"><div class="card h-100 border-0 shadow-sm"><img src="https://picsum.photos/200/200?random=28" class="card-img-top p-2" alt="..."><div class="card-body p-2 small">Product 8</div></div></div>
        </div>
        <!-- Pagination -->
        <div class="swiper-pagination mt-4 position-relative"></div>
    </div>
</section>


<!-- STANDALONE SLIDER WITH PRODUCTS SIDE MENU -->
<section id="menu-slider-row" class="container-xl my-4">
    <div class="row g-3">
        
        <!-- SIDE MENU: SUB-FILTERS (Spans 3 columns on desktop, hidden on mobile) -->
        <div class="col-lg-3 d-none d-lg-block">
            <div class="bg-white rounded shadow-sm p-3 h-100 border border-light">
                <h6 class="fw-bold text-dark mb-3 text-uppercase tracking-wider small">
                    <i class="bi bi-filter-square-fill text-warning me-2"></i>Quick Filter Menu
                </h6>
                <div class="nav flex-column nav-pills small" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active text-start py-2.5 mb-1 fw-medium btn-warning" data-category="all">
                        <i class="bi bi-grid-fill me-2"></i>All Admin Stock
                    </button>
                    <button class="nav-link text-start py-2.5 mb-1 fw-medium text-dark bg-light-hover" data-category="trending">
                        <i class="bi bi-fire me-2 text-danger"></i>Trending Now
                    </button>
                    <button class="nav-link text-start py-2.5 mb-1 fw-medium text-dark bg-light-hover" data-category="new">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Recently Uploaded
                    </button>
                    <button class="nav-link text-start py-2.5 mb-1 fw-medium text-dark bg-light-hover" data-category="clearance">
                        <i class="bi bi-tags-fill me-2 text-success"></i>Clearance Shelf
                    </button>
                </div>
                
                <!-- Quick Info Toast inside menu -->
                <div class="bg-warning-subtle text-warning-emphasis rounded p-2 mt-4 small border border-warning-subtle">
                    <i class="bi bi-info-circle-fill me-1"></i> Pressing menu tags triggers structural feedback toasts.
                </div>
            </div>
        </div>

        <!-- RIGHT CAROUSEL ROW (Spans full width on mobile, 9 columns on desktop) -->
        <div class="col-12 col-lg-9">
            <div class="bg-white rounded shadow-sm p-3 h-100 border border-light position-relative">
                
                <!-- Swiper Slider wrapper space -->
                <div class="swiper productMenuSwiper pb-4">
                    <div class="swiper-wrapper">
                        
                        <!-- Catalog Item 1 -->
                        <div class="swiper-slide">
                            <div class="card h-100 border-0 bg-light p-2 rounded-3 hover-shadow-transition">
                                <img src="https://picsum.photos/300/300?random=31" class="card-img-top mx-auto mix-blend-multiply" alt="Gadget" style="object-fit: contain; height: 140px;">
                                <div class="card-body p-1 mt-2 d-flex flex-column justify-content-between">
                                    <div>
                                        <span class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.65rem;">ELECTRONICS</span>
                                        <p class="text-dark text-truncate mb-1 small fw-bold">Pro Soundbar System 2.1</p>
                                        <p class="text-warning fw-bolder mb-0">$145.00</p>
                                    </div>
                                    <button class="btn btn-dark btn-sm w-100 py-1.5 mt-2 fw-medium tracking-wide small" style="font-size: 0.75rem;">
                                        <i class="bi bi-cart-plus me-1"></i>BUY
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Catalog Item 2 -->
                        <div class="swiper-slide">
                            <div class="card h-100 border-0 bg-light p-2 rounded-3">
                                <img src="https://picsum.photos/300/300?random=32" class="card-img-top mx-auto mix-blend-multiply" alt="Gadget" style="object-fit: contain; height: 140px;">
                                <div class="card-body p-1 mt-2 d-flex flex-column justify-content-between">
                                    <div>
                                        <span class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.65rem;">COMPUTERS</span>
                                        <p class="text-dark text-truncate mb-1 small fw-bold">Ergonomic Wireless Trackpad</p>
                                        <p class="text-warning fw-bolder mb-0">$62.00</p>
                                    </div>
                                    <button class="btn btn-dark btn-sm w-100 py-1.5 mt-2 fw-medium tracking-wide small" style="font-size: 0.75rem;">
                                        <i class="bi bi-cart-plus me-1"></i>BUY
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Catalog Item 3 -->
                        <div class="swiper-slide">
                            <div class="card h-100 border-0 bg-light p-2 rounded-3">
                                <img src="https://picsum.photos/300/300?random=33" class="card-img-top mx-auto mix-blend-multiply" alt="Gadget" style="object-fit: contain; height: 140px;">
                                <div class="card-body p-1 mt-2 d-flex flex-column justify-content-between">
                                    <div>
                                        <span class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.65rem;">SMART HOME</span>
                                        <p class="text-dark text-truncate mb-1 small fw-bold">Ambient Ambient LED Strip Kit</p>
                                        <p class="text-warning fw-bolder mb-0">$29.99</p>
                                    </div>
                                    <button class="btn btn-dark btn-sm w-100 py-1.5 mt-2 fw-medium tracking-wide small" style="font-size: 0.75rem;">
                                        <i class="bi bi-cart-plus me-1"></i>BUY
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Catalog Item 4 -->
                        <div class="swiper-slide">
                            <div class="card h-100 border-0 bg-light p-2 rounded-3">
                                <img src="https://picsum.photos/300/300?random=34" class="card-img-top mx-auto mix-blend-multiply" alt="Gadget" style="object-fit: contain; height: 140px;">
                                <div class="card-body p-1 mt-2 d-flex flex-column justify-content-between">
                                    <div>
                                        <span class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.65rem;">PHONES</span>
                                        <p class="text-dark text-truncate mb-1 small fw-bold">Fast Charging Power Cube 65W</p>
                                        <p class="text-warning fw-bolder mb-0">$39.50</p>
                                    </div>
                                    <button class="btn btn-dark btn-sm w-100 py-1.5 mt-2 fw-medium tracking-wide small" style="font-size: 0.75rem;">
                                        <i class="bi bi-cart-plus me-1"></i>BUY
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Catalog Item 5 -->
                        <div class="swiper-slide">
                            <div class="card h-100 border-0 bg-light p-2 rounded-3">
                                <img src="https://picsum.photos/300/300?random=35" class="card-img-top mx-auto mix-blend-multiply" alt="Gadget" style="object-fit: contain; height: 140px;">
                                <div class="card-body p-1 mt-2 d-flex flex-column justify-content-between">
                                    <div>
                                        <span class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.65rem;">AUDIO</span>
                                        <p class="text-dark text-truncate mb-1 small fw-bold">Waterproof Travel Minispeaker</p>
                                        <p class="text-warning fw-bolder mb-0">$48.00</p>
                                    </div>
                                    <button class="btn btn-dark btn-sm w-100 py-1.5 mt-2 fw-medium tracking-wide small" style="font-size: 0.75rem;">
                                        <i class="bi bi-cart-plus me-1"></i>BUY
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                    
                    <!-- Swiper controls configured natively -->
                    <div class="swiper-button-next text-dark bg-white border shadow-sm rounded-circle p-3 small" style="width:35px; height:35px; top:45%;"></div>
                    <div class="swiper-button-prev text-dark bg-white border shadow-sm rounded-circle p-3 small" style="width:35px; height:35px; top:45%;"></div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>
        </div>

    </div>
</section>




<!-- MAIN PRODUCTS GRID SECTION -->
<section id="products-catalog-grid" class="container-xl my-4">
    
    <!-- Grid Label Headline Bar -->
    <div class="d-flex align-items-center justify-content-between mb-3 bg-white p-3 rounded shadow-sm border border-light">
        <h6 class="fw-bold text-dark text-uppercase tracking-wider m-0 small">
            <i class="bi bi-grid-3x3-gap-fill text-warning me-2"></i>Admin Catalog Storefront
        </h6>
        <span class="badge bg-dark text-white px-2.5 py-1.5 rounded fw-medium small">Total Items: 9</span>
    </div>

    <!-- 3-Row Architecture Setup (3 columns on small screens, 4 on desktop) -->
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        
        <!-- CARD ROW 1 / ITEM 1 -->
        <div class="col product-card-node">
            <div class="card h-100 border-0 shadow-sm bg-white p-2 rounded-3">
                <img src="https://picsum.photos/300/300?random=41" class="card-img-top mx-auto p-2" alt="Product" style="object-fit: contain; height: 160px;">
                <div class="card-body p-2 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-dark text-truncate mb-1 small fw-bold">Ultra-Wide Gaming Monitor 34"</p>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <i class="bi bi-star-fill text-warning small" style="font-size:0.75rem;"></i>
                            <span class="text-muted small" style="font-size:0.75rem;">4.9 (42 reviews)</span>
                        </div>
                        <h5 class="text-dark fw-bolder mb-0">$349.99</h5>
                    </div>
                    <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 py-2 shadow-sm action-add-btn">ADD TO CART</button>
                </div>
            </div>
        </div>

        <!-- CARD ROW 1 / ITEM 2 -->
        <div class="col product-card-node">
            <div class="card h-100 border-0 shadow-sm bg-white p-2 rounded-3">
                <img src="https://picsum.photos/300/300?random=42" class="card-img-top mx-auto p-2" alt="Product" style="object-fit: contain; height: 160px;">
                <div class="card-body p-2 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-dark text-truncate mb-1 small fw-bold">Leather Smart Travel Backpack</p>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <i class="bi bi-star-fill text-warning small" style="font-size:0.75rem;"></i>
                            <span class="text-muted small" style="font-size:0.75rem;">4.6 (18 reviews)</span>
                        </div>
                        <h5 class="text-dark fw-bolder mb-0">$85.00</h5>
                    </div>
                    <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 py-2 shadow-sm action-add-btn">ADD TO CART</button>
                </div>
            </div>
        </div>

        <!-- CARD ROW 1 / ITEM 3 -->
        <div class="col product-card-node">
            <div class="card h-100 border-0 shadow-sm bg-white p-2 rounded-3">
                <img src="https://picsum.photos/300/300?random=43" class="card-img-top mx-auto p-2" alt="Product" style="object-fit: contain; height: 160px;">
                <div class="card-body p-2 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-dark text-truncate mb-1 small fw-bold">Wireless Charging Desk Mat</p>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <i class="bi bi-star-fill text-warning small" style="font-size:0.75rem;"></i>
                            <span class="text-muted small" style="font-size:0.75rem;">4.2 (11 reviews)</span>
                        </div>
                        <h5 class="text-dark fw-bolder mb-0">$29.50</h5>
                    </div>
                    <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 py-2 shadow-sm action-add-btn">ADD TO CART</button>
                </div>
            </div>
        </div>

        <!-- CARD ROW 1 / ITEM 4 -->
        <div class="col product-card-node">
            <div class="card h-100 border-0 shadow-sm bg-white p-2 rounded-3">
                <img src="https://picsum.photos/300/300?random=44" class="card-img-top mx-auto p-2" alt="Product" style="object-fit: contain; height: 160px;">
                <div class="card-body p-2 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-dark text-truncate mb-1 small fw-bold">Noise-Cancelling Earbuds Pro</p>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <i class="bi bi-star-fill text-warning small" style="font-size:0.75rem;"></i>
                            <span class="text-muted small" style="font-size:0.75rem;">4.8 (120 reviews)</span>
                        </div>
                        <h5 class="text-dark fw-bolder mb-0">$119.00</h5>
                    </div>
                    <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 py-2 shadow-sm action-add-btn">ADD TO CART</button>
                </div>
            </div>
        </div>

        <!-- CARD ROW 2 / ITEM 5 -->
        <div class="col product-card-node">
            <div class="card h-100 border-0 shadow-sm bg-white p-2 rounded-3">
                <img src="https://picsum.photos/300/300?random=45" class="card-img-top mx-auto p-2" alt="Product" style="object-fit: contain; height: 160px;">
                <div class="card-body p-2 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-dark text-truncate mb-1 small fw-bold">Stainless Smart Water Flask</p>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <i class="bi bi-star-fill text-warning small" style="font-size:0.75rem;"></i>
                            <span class="text-muted small" style="font-size:0.75rem;">4.4 (31 reviews)</span>
                        </div>
                        <h5 class="text-dark fw-bolder mb-0">$38.00</h5>
                    </div>
                    <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 py-2 shadow-sm action-add-btn">ADD TO CART</button>
                </div>
            </div>
        </div>

        <!-- CARD ROW 2 / ITEM 6 -->
        <div class="col product-card-node">
            <div class="card h-100 border-0 shadow-sm bg-white p-2 rounded-3">
                <img src="https://picsum.photos/300/300?random=46" class="card-img-top mx-auto p-2" alt="Product" style="object-fit: contain; height: 160px;">
                <div class="card-body p-2 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-dark text-truncate mb-1 small fw-bold">Aluminum Desktop Laptop Stand</p>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <i class="bi bi-star-fill text-warning small" style="font-size:0.75rem;"></i>
                            <span class="text-muted small" style="font-size:0.75rem;">4.7 (95 reviews)</span>
                        </div>
                        <h5 class="text-dark fw-bolder mb-0">$42.50</h5>
                    </div>
                    <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 py-2 shadow-sm action-add-btn">ADD TO CART</button>
                </div>
            </div>
        </div>

        <!-- CARD ROW 2 / ITEM 7 -->
        <div class="col product-card-node">
            <div class="card h-100 border-0 shadow-sm bg-white p-2 rounded-3">
                <img src="https://picsum.photos/300/300?random=47" class="card-img-top mx-auto p-2" alt="Product" style="object-fit: contain; height: 160px;">
                <div class="card-body p-2 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-dark text-truncate mb-1 small fw-bold">4K 60FPS Streaming Webcam</p>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <i class="bi bi-star-fill text-warning small" style="font-size:0.75rem;"></i>
                            <span class="text-muted small" style="font-size:0.75rem;">4.5 (53 reviews)</span>
                        </div>
                        <h5 class="text-dark fw-bolder mb-0">$79.00</h5>
                    </div>
                    <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 py-2 shadow-sm action-add-btn">ADD TO CART</button>
                </div>
            </div>
        </div>

        <!-- CARD ROW 2 / ITEM 8 -->
        <div class="col product-card-node">
            <div class="card h-100 border-0 shadow-sm bg-white p-2 rounded-3">
                <img src="https://picsum.photos/300/300?random=48" class="card-img-top mx-auto p-2" alt="Product" style="object-fit: contain; height: 160px;">
                <div class="card-body p-2 d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-dark text-truncate mb-1 small fw-bold">Portable SSD Storage Drive 1TB</p>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <i class="bi bi-star-fill text-warning small" style="font-size:0.75rem;"></i>
                            <span class="text-muted small" style="font-size:0.75rem;">4.9 (210 reviews)</span>
                        </div>
                        <h5 class="text-dark fw-bolder mb-0">$105.00</h5>
                    </div>
                    <button class="btn btn-warning text-white btn-sm fw-bold w-100 mt-2 py-2 shadow-sm action-add-btn">ADD TO CART</button>
                </div>
            </div>
        </div>

    </div>
</section>


<footer class="bg-dark text-white mt-5 pt-5 pb-3">
    <div class="container-xl">
        
        <div class="row align-items-center pb-4 mb-4 border-bottom border-secondary gy-3 text-center text-md-start">
            <div class="col-md-6">
                <h5 class="fw-bold text-warning mb-1">New to SHOPMART?</h5>
                <p class="text-light-50 small mb-0">Subscribe to our admin newsletter to get updates on verified restocks and exclusive clearance drops.</p>
            </div>
            <div class="col-md-6">
                <form class="input-group" id="newsletterForm">
                    <input type="email" class="form-control bg-secondary bg-opacity-25 border-secondary text-white small" placeholder="Enter E-mail Address" aria-label="E-mail" required>
                    <button class="btn btn-warning text-white fw-bold px-4" type="submit">MALE</button>
                    <button class="btn btn-outline-warning fw-bold px-4" type="submit">FEMALE</button>
                </form>
            </div>
        </div>

        <div class="row g-4 text-center text-sm-start">
            
            <div class="col-12 col-sm-6 col-md-3">
                <h6 class="text-uppercase fw-bold text-warning mb-3 small tracking-wider">LET US HELP YOU</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 text-light-50">
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Help Center</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Contact Us</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">How to Shop on Shopmart</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Delivery Timelines</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Return & Refund Policy</a></li>
                </ul>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <h6 class="text-uppercase fw-bold text-warning mb-3 small tracking-wider">ABOUT THE STORE</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 text-light-50">
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">About Us</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Admin Delivery Hubs</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Terms & Conditions</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Privacy Notice</a></li>
                    <li><a href="#" class="text-reset text-decoration-none hover-warning">Flash Sale Schedule</a></li>
                </ul>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <h6 class="text-uppercase fw-bold text-warning mb-3 small tracking-wider">SECURE PAYMENT</h6>
                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-sm-start mb-3">
                    <span class="badge bg-secondary bg-opacity-25 p-2 px-3 border border-secondary text-white small"><i class="bi bi-credit-card-2-back me-1 text-warning"></i> Mastercard</span>
                    <span class="badge bg-secondary bg-opacity-25 p-2 px-3 border border-secondary text-white small"><i class="bi bi-wallet2 me-1 text-warning"></i> Visa</span>
                    <span class="badge bg-secondary bg-opacity-25 p-2 px-3 border border-secondary text-white small"><i class="bi bi-bank me-1 text-warning"></i> Transfer</span>
                </div>
                <p class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-shield-lock-fill text-success me-1"></i> All payment gateways are direct-to-admin encrypted checkout logs.</p>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <h6 class="text-uppercase fw-bold text-warning mb-3 small tracking-wider">CONNECT WITH US</h6>
                <div class="d-flex justify-content-center justify-content-sm-start gap-3 fs-5 mb-3">
                    <a href="#" class="text-white hover-warning"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white hover-warning"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white hover-warning"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-white hover-warning"><i class="bi bi-youtube"></i></a>
                </div>
                <span class="badge bg-warning text-dark fw-bold px-3 py-2 small d-inline-block">ADMIN STORE FRONT</span>
            </div>

        </div>

        <hr class="border-secondary my-4">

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
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        // SweetAlert Test on clicking "Add New Product"
        document.getElementById('btnNewProduct').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Add New Store Item',
                text: 'This feature will display a product creation form modal next!',
                icon: 'info',
                confirmButtonColor: '#ffc107' // Matching Bootstrap warning color
            });
        });

        // SweetAlert Test for Sales Analytics
        document.getElementById('btnViewSales').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Admin Analytics Dashboard',
                text: 'Chart.js visualizations will load inside this wrapper.',
                icon: 'success',
                confirmButtonColor: '#212529'
            });
        });
    </script>

    <script>
        // Initialize Swiper Carousel
const swiper = new Swiper('.heroSwiper', {
    loop: true,
    autoplay: {
        delay: 4000,
        disableOnInteraction: false,
    },
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
});

// Initialize ScrollReveal Layout Animations
ScrollReveal().reveal('#hero-section', {
    delay: 200,
    distance: '30px',
    origin: 'bottom',
    duration: 800,
    easing: 'ease-out',
    reset: false
});



// Initialize Multi-item Flash Sale Carousel 
const flashSwiper = new Swiper('.flashSwiper', {
    slidesPerView: 2,
    spaceBetween: 12,
    loop: false,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    breakpoints: {
        // When window width is >= 576px (Small Tablets)
        576: { slidesPerView: 3, spaceBetween: 12 },
        // When window width is >= 768px (Tablets)
        768: { slidesPerView: 4, spaceBetween: 16 },
        // When window width is >= 1200px (Desktops)
        1200: { slidesPerView: 5, spaceBetween: 16 }
    }
});

// Structural Flash Sale Countdown Engine (Simulating a dynamic 8-hour loop window)
function runFlashTimer() {
    const hoursElem = document.getElementById('flash-hours');
    const minsElem = document.getElementById('flash-minutes');
    const secsElem = document.getElementById('flash-seconds');

    let totalSeconds = 8 * 60 * 60; // 8 Hours configuration countdown

    const timerInterval = setInterval(() => {
        if (totalSeconds <= 0) {
            totalSeconds = 8 * 60 * 60; // Reset looping layout countdown
        }

        let hours = Math.floor(totalSeconds / 3600);
        let minutes = Math.floor((totalSeconds % 3600) / 60);
        let seconds = totalSeconds % 60;

        hoursElem.textContent = String(hours).padStart(2, '0');
        minsElem.textContent = String(minutes).padStart(2, '0');
        secsElem.textContent = String(seconds).padStart(2, '0');

        totalSeconds--;
    }, 1000);
}
runFlashTimer();

// Add ScrollReveal support 
ScrollReveal().reveal('#flash-sale-section', {
    delay: 200,
    distance: '20px',
    origin: 'bottom',
    duration: 800,
    easing: 'ease-out'
});
// Initialize Grid Swiper
const gridSwiper = new Swiper('.gridSwiper', {
    slidesPerView: 2,
    grid: {
        rows: 2,
        fill: 'row'
    },
    spaceBetween: 15,
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    breakpoints: {
        768: {
            slidesPerView: 4,
            grid: { rows: 2 }
        },
        1200: {
            slidesPerView: 6,
            grid: { rows: 2 }
        }
    }
});


// Initialize Standalone Menu-Attached Carousel Row
const productMenuSwiper = new Swiper('.productMenuSwiper', {
    slidesPerView: 2,
    spaceBetween: 12,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    breakpoints: {
        576: { slidesPerView: 2, spaceBetween: 12 },
        768: { slidesPerView: 3, spaceBetween: 16 },
        1200: { slidesPerView: 4, spaceBetween: 16 }
    }
});

// Interactive Menu Filter System Wire-up
document.querySelectorAll('#v-pills-tab button').forEach(button => {
    button.addEventListener('click', function() {
        // Toggle active design styles cleanly without arbitrary css additions
        document.querySelectorAll('#v-pills-tab button').forEach(btn => {
            btn.classList.remove('active', 'btn-warning');
            btn.classList.add('text-dark');
        });
        this.classList.add('active', 'btn-warning');
        this.classList.remove('text-dark');

        const filterName = this.innerText.trim();

        // Triggering standard SweetAlert Toast feedback for immediate UI validation
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
        
        Toast.fire({
            icon: 'success',
            title: `Loading category: ${filterName}`
        });
    });
});

// Load Reveal Hook animation
ScrollReveal().reveal('#menu-slider-row', { delay: 200, duration: 800, origin: 'bottom', distance: '15px' });

// Initialize Round Badge Category Slider
const categorySwiper = new Swiper('.categorySwiper', {
    slidesPerView: 3,
    spaceBetween: 10,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    breakpoints: {
        // Mobile Landscape
        480: { slidesPerView: 4, spaceBetween: 10 },
        // Tablets
        768: { slidesPerView: 5, spaceBetween: 15 },
        // Laptops
        1024: { slidesPerView: 6, spaceBetween: 20 },
        // Large Screen Desktops
        1200: { slidesPerView: 7, spaceBetween: 20 }
    }
});

// Dynamic hover effect simulation using vanilla JS (since we are avoiding custom CSS)
document.querySelectorAll('.categorySwiper .swiper-slide a').forEach(item => {
    const circle = item.querySelector('.rounded-circle');
    item.addEventListener('mouseenter', () => {
        circle.classList.remove('bg-light');
        circle.classList.add('bg-warning-subtle', 'border-warning');
    });
    item.addEventListener('mouseleave', () => {
        circle.classList.add('bg-light');
        circle.classList.remove('bg-warning-subtle', 'border-warning');
    });
});

// Animate entry layout smoothly
ScrollReveal().reveal('#categories-slider-row', { delay: 150, duration: 700, origin: 'bottom', distance: '10px' });

// Add Interactive Click Action to all Catalog Grid Items
document.querySelectorAll('.action-add-btn').forEach((button) => {
    button.addEventListener('click', function() {
        const productTitle = this.closest('.card-body').querySelector('.text-truncate').innerText;
        
        // SweetAlert Instant Confirmation Toast
        const GridToast = Swal.mixin({
            toast: true,
            position: 'bottom-start',
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });
        
        GridToast.fire({
            icon: 'success',
            title: `Added to cart`,
            text: productTitle
        });
        
        // Simple Top Cart Counter Badge Increment Simulation Logic
        const badge = document.querySelector('.badge.rounded-pill.bg-danger');
        if(badge) {
            let count = parseInt(badge.innerText);
            badge.innerText = count + 1;
        }
    });
});

// ScrollReveal Multi-Node Sequence Reveal Engine
ScrollReveal().reveal('.product-card-node', {
    delay: 100,
    duration: 600,
    origin: 'bottom',
    distance: '25px',
    interval: 80 // Staggers each single card load sequentially for premium effect!
});


// Newsletter Mock Form Interactions Wire-up
document.getElementById('newsletterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const emailVal = this.querySelector('input[type="email"]').value;
    
    // Fire SweetAlert Confirmation
    Swal.fire({
        title: 'Subscription Active!',
        text: `Thank you! ${emailVal} has been registered to receive inventory alerts directly from the Admin hub.`,
        icon: 'success',
        confirmButtonColor: '#ffc107', // Warning layout match
        customClass: {
            popup: 'rounded-4 border-0 shadow-lg'
        }
    });
    
    this.reset();
});

// Animate foot elements softly upon landing near viewport bottom lines
ScrollReveal().reveal('footer .row', {
    delay: 100,
    duration: 600,
    origin: 'bottom',
    distance: '15px',
    interval: 100
});
    </script>
</body>
</html>