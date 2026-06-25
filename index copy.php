<?php
function loadPage($path){
    $company_info = [
        "name" => "ShopLenca",
        "logo" => "/logo.png",
        "image" => "/assets/images/default-banner.jpg",
        "title" => "ShopLenca - Online Shopping Platform",
        "keyword" => "shop, ecommerce, fashion, shoes, bags, electronics",
        "description" => "ShopLenca is your trusted online marketplace for fashion, electronics, accessories, and more."
    ];

    switch ($path) {

        case '/':
            $company_info['title'] = "ShopLenca - Home";
            $company_info['description'] = "Buy quality products at affordable prices on ShopLenca.";
            $company_info['keyword'] = "online shopping, ecommerce, fashion, electronics";
            break;

        case '/about':
            $company_info['title'] = "About Us - ShopLenca";
            $company_info['description'] = "Learn more about ShopLenca and our mission.";
            $company_info['keyword'] = "about shoplenca, company information";
            break;

        case '/contact':
            $company_info['title'] = "Contact Us - ShopLenca";
            $company_info['description'] = "Get in touch with the ShopLenca support team.";
            $company_info['keyword'] = "contact shoplenca, customer support";
            break;

        case '/products':
            $company_info['title'] = "Products - ShopLenca";
            $company_info['description'] = "Browse thousands of products on ShopLenca.";
            $company_info['keyword'] = "products, online store, shopping";
            break;

        default:
            $company_info['title'] = "Page Not Found - ShopLenca";
            $company_info['description'] = "The page you are looking for does not exist.";
            $company_info['keyword'] = "404 page";
            break;
    }

    ?>
    
    <title><?= htmlspecialchars($company_info['title']) ?></title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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

    <?php

    return $company_info;
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$seo = loadPage($path);

?>