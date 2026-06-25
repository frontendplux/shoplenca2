<?php
session_start();
function loadPage($path){
include __DIR__."/conn.php";
include __DIR__."/component/header_auth_php.php";
    $company_info = [
        "name" => "ShopLenca",
        "logo" => "/logo.png",
        "server" => "/api/index.php",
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
            include __DIR__."/page/index.php";
            break;

        case '/login':
            $company_info['title'] = "Log In - ShopLenca";
            $company_info['description'] = "Welcome to shoplenca. buy, sell and avertise your products.";
            $company_info['keyword'] = "login shoplenca, welcome page";
            include __DIR__."/page/member/login.php";
            break;

        case '/enter-passcode':
            $company_info['title'] = "Log In - ShopLenca";
            $company_info['description'] = "Welcome to shoplenca. buy, sell and avertise your products.";
            $company_info['keyword'] = "login shoplenca, welcome page";
            include __DIR__."/page/member/fp.php";
            break;

        case '/logout':
            include __DIR__."/page/logout.php";
            break;

        case '/member':
            include __DIR__."/page/member/index.php";
            break;

        case '/signup':
            $company_info['title'] = "sign up - ShopLenca";
            include __DIR__."/page/member/signup.php";
            break;

        case '/seller-auth':
            include __DIR__."/page/member/seller/become-seller.php";
            break;
        
        case '/seller/dashboard':
            include __DIR__."/page/member/seller/seller-dashboard.php";
            break;


        case '/admin':
            include __DIR__.'/page/admin/index.php';
            break;
        
        case '/admin/dashboard':
            include __DIR__.'/page/admin/admin-management.php';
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
}  

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$seo = loadPage($path);

?>