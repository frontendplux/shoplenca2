<?php
session_start();
include __DIR__ . "/../conn.php";
include __DIR__."/mail/mailer.php";
include __DIR__."/../component/header_auth_php.php";


header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST ?? [];

$action = trim($data['action'] ?? '/');

switch ($action) {

    case '/':
    case '/login-member':
        $email = trim($data['email'] ?? '');
        $pass  = trim($data['pass'] ?? '');

        if (empty($email) || empty($pass)) {
            echo json_encode([
                'success' => false,
                'message' => 'Email and password are required'
            ]);
            exit;
        }

        $sql = $conn->prepare("
            SELECT *
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $sql->bind_param("s", $email);
        $sql->execute();

        $result = $sql->get_result();

        if ($result->num_rows < 1) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid email or password'
            ]);
            exit;
        }

        $user = $result->fetch_assoc();

        if (!password_verify($pass, $user['password'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid email or password'
            ]);
            exit;
        }

        if ($user['status'] != 'active') {
            echo json_encode([
                'success' => false,
                'message' => 'Account is not active'
            ]);
            exit;
        }

        $log_token = bin2hex(random_bytes(32));

        $update = $conn->prepare("
            UPDATE users
            SET
                log_token = ?,
                last_login = NOW(),
                last_ip = ?
            WHERE id = ?
        ");

        $ip = $_SERVER['REMOTE_ADDR'] ?? '';

        $update->bind_param(
            "ssi",
            $log_token,
            $ip,
            $user['id']
        );

        $update->execute();

        $_SESSION['uid'] = $user['uid'];
        $_SESSION['token'] = $log_token;

        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'uid' => $user['uid'],
                'log_token' => $log_token,
                'redirect' => '/member'
            ]
        ]);
        exit;
    break;


case '/forgot-password':

    $email = trim($data['email'] ?? '');

    if (empty($email)) {
        echo json_encode([
            'success' => false,
            'message' => 'Email is required'
        ]);
        exit;
    }

    $sql = $conn->prepare("
        SELECT id, firstname, lastname, email
        FROM users
        WHERE email = ?
        LIMIT 1
    ");

    $sql->bind_param("s", $email);
    $sql->execute();

    $result = $sql->get_result();

    if ($result->num_rows < 1) {
        echo json_encode([
            'success' => false,
            'message' => 'Email does not exist'
        ]);
        exit;
    }

    $user = $result->fetch_assoc();

    // Generate 4-digit passcode
    $forgot_token = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

    // 15 minutes expiry
    $forgot_token_expiry = date(
        'Y-m-d H:i:s',
        strtotime('+15 minutes')
    );

    $update = $conn->prepare("
        UPDATE users
        SET
            forgot_token = ?,
            forgot_token_expiry = ?
        WHERE id = ?
    ");

    $update->bind_param(
        "ssi",
        $forgot_token,
        $forgot_token_expiry,
        $user['id']
    );

    $update->execute();

    $title = "Password Reset Verification Code";

    $message = '
    <div style="font-family:Arial,sans-serif;padding:20px;">
        <h2>Password Reset Request</h2>

        <p>Hello '.$user['firstname'].',</p>

        <p>Your password reset code is:</p>

        <div style="
            font-size:32px;
            font-weight:bold;
            letter-spacing:8px;
            padding:15px;
            background:#f5f5f5;
            display:inline-block;
            margin:10px 0;
        ">
            '.$forgot_token.'
        </div>

        <p>
            This code will expire in
            <strong>15 minutes</strong>.
        </p>

        <p>
            If you did not request this reset,
            please ignore this email.
        </p>
    </div>
    ';

    sendMailByMe(
        $user['email'],
        $title,
        $message
    );

    echo json_encode([
        'success' => true,
        'message' => 'Verification code sent to your email',
        'data' => [
            'redirect' => '/enter-passcode?u='.urlencode($email)
        ]
    ]);
    exit;

break;

 case '/verify-passcode':

    $email = trim(hex2bin($data['email'] ?? ''));
    $passcode = trim($data['passcode'] ?? '');

    if (empty($email) || empty($passcode)) {
        echo json_encode([
            'success' => false,
            'message' => 'Email and passcode are required'
        ]);
        exit;
    }

    $sql = $conn->prepare("
        SELECT *
        FROM users
        WHERE email = ?
        AND forgot_token = ?
        LIMIT 1
    ");

    $sql->bind_param(
        "ss",
        $email,
        $passcode
    );

    $sql->execute();

    $result = $sql->get_result();

    if ($result->num_rows < 1) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid verification code'
        ]);
        exit;
    }

    $user = $result->fetch_assoc();

    if (
        empty($user['forgot_token_expiry']) ||
        strtotime($user['forgot_token_expiry']) < time()
    ) {
        echo json_encode([
            'success' => false,
            'message' => 'Verification code has expired'
        ]);
        exit;
    }

    $log_token = bin2hex(random_bytes(32));

    $update = $conn->prepare("
        UPDATE users
        SET
            log_token = ?,
            forgot_token = NULL,
            forgot_token_expiry = NULL,
            last_login = NOW(),
            last_ip = ?
        WHERE id = ?
    ");

    $ip = $_SERVER['REMOTE_ADDR'] ?? '';

    $update->bind_param(
        "ssi",
        $log_token,
        $ip,
        $user['id']
    );

    $update->execute();

    $_SESSION['uid'] = $user['uid'];
    $_SESSION['token'] = $log_token;

    $title = "Welcome Back To Your Account";

    $message = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
    </head>
    <body style="margin:0;padding:0;background:#f5f7fa;font-family:Arial,sans-serif;">

        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td align="center" style="padding:40px 20px;">

                    <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;">

                        <tr>
                            <td align="center" style="background:#ffc107;padding:30px;">
                                <h1 style="margin:0;color:#000;">
                                    Welcome Back
                                </h1>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding:40px;">

                                <h2 style="margin-top:0;">
                                    Hello '.$user['firstname'].',
                                </h2>

                                <p style="font-size:16px;line-height:1.8;color:#555;">
                                    Your account verification was successful and
                                    you have been securely logged into your account.
                                </p>

                                <p style="font-size:16px;line-height:1.8;color:#555;">
                                    For your security, we strongly recommend
                                    updating your password immediately from your
                                    account settings.
                                </p>

                                <div style="text-align:center;margin:35px 0;">
                                    <a href="https://yourdomain.com/member/settings"
                                        style="
                                            background:#ffc107;
                                            color:#000;
                                            text-decoration:none;
                                            padding:14px 30px;
                                            border-radius:8px;
                                            display:inline-block;
                                            font-weight:bold;
                                        ">
                                        Update Password
                                    </a>
                                </div>

                                <p style="font-size:14px;color:#888;">
                                    Login Time:
                                    '.date('F d, Y h:i A').'
                                </p>

                                <p style="font-size:14px;color:#888;">
                                    IP Address:
                                    '.$ip.'
                                </p>

                                <hr style="border:none;border-top:1px solid #eee;">

                                <p style="font-size:13px;color:#999;">
                                    If you did not perform this action,
                                    contact support immediately.
                                </p>

                            </td>
                        </tr>

                    </table>

                </td>
            </tr>
        </table>

    </body>
    </html>
    ';

    sendMailByMe(
        $user['email'],
        $title,
        $message
    );

    echo json_encode([
        'success' => true,
        'message' => 'Verification successful',
        'data' => [
            'uid' => $user['uid'],
            'log_token' => $log_token,
            'redirect' => '/member'
        ]
    ]);

    exit;

break;


    case '/signup-member':

    $firstname = trim($data['firstname'] ?? '');
    $lastname  = trim($data['lastname'] ?? '');
    $email     = strtolower(trim($data['email'] ?? ''));
    $password  = trim($data['password'] ?? '');
    $referral  = trim($data['referral'] ?? '');

    if(strlen($firstname) < 2){
        echo json_encode([
            'success' => false,
            'message' => 'Firstname must be at least 2 characters'
        ]);
        exit;
    }

    if(strlen($lastname) < 2){
        echo json_encode([
            'success' => false,
            'message' => 'Lastname must be at least 2 characters'
        ]);
        exit;
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email address'
        ]);
        exit;
    }

    if(
        strlen($password) < 6 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ){
        echo json_encode([
            'success' => false,
            'message' => 'Password must contain uppercase, lowercase, number and be at least 6 characters'
        ]);
        exit;
    }

    $check = $conn->prepare("
        SELECT id
        FROM users
        WHERE email = ?
        LIMIT 1
    ");

    $check->bind_param("s", $email);
    $check->execute();

    if($check->get_result()->num_rows > 0){
        echo json_encode([
            'success' => false,
            'message' => 'Email already exists'
        ]);
        exit;
    }

    // Validate referral code
    if(!empty($referral)){

        $refCheck = $conn->prepare("
            SELECT id
            FROM users
            WHERE referral_code = ?
            LIMIT 1
        ");

        $refCheck->bind_param("s", $referral);
        $refCheck->execute();

        if($refCheck->get_result()->num_rows < 1){
            $referral = null;
        }
    }

    // Generate Unique UID
    do{

        $uid = 'USR' . strtoupper(bin2hex(random_bytes(4)));

        $uidCheck = $conn->prepare("
            SELECT id
            FROM users
            WHERE uid = ?
            LIMIT 1
        ");

        $uidCheck->bind_param("s", $uid);
        $uidCheck->execute();

    }while($uidCheck->get_result()->num_rows > 0);

    // Generate Unique Referral Code
    do{

        $referral_code =
            strtoupper(substr($firstname,0,3))
            . rand(1000,9999);

        $codeCheck = $conn->prepare("
            SELECT id
            FROM users
            WHERE referral_code = ?
            LIMIT 1
        ");

        $codeCheck->bind_param("s", $referral_code);
        $codeCheck->execute();

    }while($codeCheck->get_result()->num_rows > 0);

    $password_hash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $log_token = bin2hex(random_bytes(32));

    $ip = $_SERVER['REMOTE_ADDR'] ?? '';

    $status = 'active';
    $email_verified = 1;
    $now = date('Y-m-d H:i:s');

    $insert = $conn->prepare("
        INSERT INTO users(
            uid,
            firstname,
            lastname,
            email,
            password,
            log_token,
            referral_code,
            referred_by,
            email_verified,
            status,
            last_login,
            last_ip
        )
        VALUES(
            ?,?,?,?,?,?,?,?,?,?,?,?
        )
    ");

    $insert->bind_param(
        "ssssssssisss",
        $uid,
        $firstname,
        $lastname,
        $email,
        $password_hash,
        $log_token,
        $referral_code,
        $referral,
        $email_verified,
        $status,
        $now,
        $ip
    );

    if(!$insert->execute()){

        echo json_encode([
            'success' => false,
            'message' => 'Unable to create account'
        ]);
        exit;
    }

    $_SESSION['uid'] = $uid;
    $_SESSION['token'] = $log_token;

    $title = "Welcome to ShopLenca";

    $message = '
    <div style="background:#f4f4f4;padding:40px;font-family:Arial,sans-serif;">
        <div style="max-width:650px;margin:auto;background:#ffffff;border-radius:12px;padding:40px;">

            <h1 style="margin-top:0;color:#f0ad00;">
                Welcome '.$firstname.' 🎉
            </h1>

            <p>
                Your ShopLenca account has been successfully created.
            </p>

            <p>
                You are now signed in and can start shopping immediately.
            </p>

            <div style="margin:25px 0;padding:20px;background:#fafafa;border-radius:8px;">
                <strong>Your Referral Code:</strong>
                '.$referral_code.'
            </div>

            <div style="text-align:center;margin:30px 0;">
                <a href="https://yourdomain.com/member"
                style="
                    background:#ffc107;
                    color:#000;
                    padding:14px 28px;
                    text-decoration:none;
                    border-radius:6px;
                    font-weight:bold;
                ">
                    Go To My Account
                </a>
            </div>

            <p>
                Invite friends using your referral code and earn rewards.
            </p>

            <hr>

            <p style="font-size:12px;color:#888;">
                If you did not create this account, please contact support immediately.
            </p>

        </div>
    </div>';

    sendMailByMe(
        $email,
        $title,
        $message
    );

    echo json_encode([
        'success' => true,
        'message' => 'Account created successfully',
        'data' => [
            'uid' => $uid,
            'log_token' => $log_token,
            'referral_code' => $referral_code,
            'redirect' => '/member'
        ]
    ]);
    exit;

break;

case '/register-seller':

    $auth = $headerAuth->check_if_user_is_log_in();

    if(!$auth['success']){
        echo json_encode([
            'success' => false,
            'message' => 'Please login first'
        ]);
        exit;
    }

    $user = $auth['data'];

    $checkSeller = $conn->prepare("
        SELECT id
        FROM sellers
        WHERE user_id = ?
        LIMIT 1
    ");

    $checkSeller->bind_param(
        "i",
        $user['id']
    );

    $checkSeller->execute();

    if($checkSeller->get_result()->num_rows > 0){

        echo json_encode([
            'success' => false,
            'message' => 'Seller account already exists'
        ]);

        exit;
    }

    $store_name = trim($_POST['store_name'] ?? '');
    $store_slug = trim($_POST['store_slug'] ?? '');
    $business_name = trim($_POST['business_name'] ?? '');
    $business_type = trim($_POST['business_type'] ?? 'individual');
    $description = trim($_POST['description'] ?? '');

    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $website = trim($_POST['website'] ?? '');

    $country = trim($_POST['country'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $bank_name = trim($_POST['bank_name'] ?? '');
    $account_name = trim($_POST['account_name'] ?? '');
    $account_number = trim($_POST['account_number'] ?? '');

    $referred_by = trim($_POST['referred_by'] ?? '');

    $document_type = trim($_POST['document_type'] ?? '');

    if(empty($store_name)){
        echo json_encode([
            'success'=>false,
            'message'=>'Store name is required'
        ]);
        exit;
    }

    if(empty($store_slug)){
        echo json_encode([
            'success'=>false,
            'message'=>'Store slug is required'
        ]);
        exit;
    }

    if(empty($country) || empty($state) || empty($city)){
        echo json_encode([
            'success'=>false,
            'message'=>'Location information is required'
        ]);
        exit;
    }

    if(empty($address)){
        echo json_encode([
            'success'=>false,
            'message'=>'Address is required'
        ]);
        exit;
    }

    if(empty($bank_name)){
        echo json_encode([
            'success'=>false,
            'message'=>'Bank name is required'
        ]);
        exit;
    }

    if(empty($account_name)){
        echo json_encode([
            'success'=>false,
            'message'=>'Account name is required'
        ]);
        exit;
    }

    if(empty($account_number)){
        echo json_encode([
            'success'=>false,
            'message'=>'Account number is required'
        ]);
        exit;
    }

    $slugCheck = $conn->prepare("
        SELECT id
        FROM sellers
        WHERE store_slug = ?
        LIMIT 1
    ");

    $slugCheck->bind_param(
        "s",
        $store_slug
    );

    $slugCheck->execute();

    if($slugCheck->get_result()->num_rows > 0){

        echo json_encode([
            'success'=>false,
            'message'=>'Store slug already exists'
        ]);

        exit;
    }

    $seller_uid = 'SEL'.time().rand(1000,9999);

    $seller_referral_code =
    'SELLER'.rand(10000,99999);

    $logo = null;
    $banner = null;
    $document_file = null;

    $uploadDir =
    __DIR__.'/../uploads/sellers/';

    if(!is_dir($uploadDir)){
        mkdir($uploadDir,0777,true);
    }

    if(
        isset($_FILES['logo_file']) &&
        $_FILES['logo_file']['error'] == 0
    ){

        $logo =
        uniqid().'_logo_'.
        basename($_FILES['logo_file']['name']);

        move_uploaded_file(
            $_FILES['logo_file']['tmp_name'],
            $uploadDir.$logo
        );
    }

    if(
        isset($_FILES['banner_file']) &&
        $_FILES['banner_file']['error'] == 0
    ){

        $banner =
        uniqid().'_banner_'.
        basename($_FILES['banner_file']['name']);

        move_uploaded_file(
            $_FILES['banner_file']['tmp_name'],
            $uploadDir.$banner
        );
    }

    if(
        isset($_FILES['document_file']) &&
        $_FILES['document_file']['error'] == 0
    ){

        $document_file =
        uniqid().'_doc_'.
        basename($_FILES['document_file']['name']);

        move_uploaded_file(
            $_FILES['document_file']['tmp_name'],
            $uploadDir.$document_file
        );
    }

    $last_login =
    date('Y-m-d H:i:s');

    $insert = $conn->prepare("
        INSERT INTO sellers(
            uid,
            user_id,
            store_name,
            store_slug,
            business_name,
            business_type,
            description,
            logo,
            banner,
            email,
            phone,
            website,
            country,
            state,
            city,
            address,
            referral_code,
            referred_by,
            verification_status,
            status,
            bank_name,
            account_name,
            account_number,
            last_login
        )
        VALUES(
            ?,?,?,?,?,?,?,?,?,?,
            ?,?,?,?,?,?,?,?,?,?,
            ?,?,?,?
        )
    ");

    $verification_status = 'pending';
    $status = 'active';

    $insert->bind_param(
        "sissssssssssssssssssssss",
        $seller_uid,
        $user['id'],
        $store_name,
        $store_slug,
        $business_name,
        $business_type,
        $description,
        $logo,
        $banner,
        $email,
        $phone,
        $website,
        $country,
        $state,
        $city,
        $address,
        $seller_referral_code,
        $referred_by,
        $verification_status,
        $status,
        $bank_name,
        $account_name,
        $account_number,
        $last_login
    );

    if(!$insert->execute()){

        echo json_encode([
            'success'=>false,
            'message'=>'Unable to create seller account'
        ]);

        exit;
    }

    $seller_id = $conn->insert_id;

    if(
        !empty($document_type) &&
        !empty($document_file)
    ){

        $docInsert = $conn->prepare("
            INSERT INTO seller_documents(
                seller_id,
                document_type,
                document_file
            )
            VALUES(
                ?,?,?
            )
        ");

        $docInsert->bind_param(
            "iss",
            $seller_id,
            $document_type,
            $document_file
        );

        $docInsert->execute();
    }

    $title = "Seller Account Created";

    $message = "
    <h2>Hello {$user['firstname']}</h2>

    <p>
        Your seller application has been submitted successfully.
    </p>

    <p>
        Store Name:
        <strong>{$store_name}</strong>
    </p>

    <p>
        Store URL:
        <strong>/shop/{$store_slug}</strong>
    </p>

    <p>
        Referral Code:
        <strong>{$seller_referral_code}</strong>
    </p>

    <p>
        Our team will review your documents shortly.
    </p>

    <p>
        Thank you for choosing ShopLenca.
    </p>
    ";

    sendMailByMe(
        $user['email'],
        $title,
        $message
    );

    echo json_encode([
        'success'=>true,
        'message'=>'Seller account created successfully',
        'data'=>[
            'seller_id'=>$seller_id,
            'redirect'=>'/seller/dashboard'
        ]
    ]);

    exit;

break;

case '/login-admin':

    $email =
    trim($data['email'] ?? '');

    $password =
    trim($data['password'] ?? '');

    if(
        empty($email)
    ){
        echo json_encode([
            'success'=>false,
            'message'=>'Email is required'
        ]);
        exit;
    }

    if(
        empty($password)
    ){
        echo json_encode([
            'success'=>false,
            'message'=>'Password is required'
        ]);
        exit;
    }

    $sql = $conn->prepare("
        SELECT *
        FROM admins
        WHERE email = ?
        LIMIT 1
    ");

    $sql->bind_param(
        "s",
        $email
    );

    $sql->execute();

    $result =
    $sql->get_result();

    if(
        $result->num_rows < 1
    ){
        echo json_encode([
            'success'=>false,
            'message'=>'Invalid login credentials'
        ]);
        exit;
    }

    $admin =
    $result->fetch_assoc();

    if(
        !password_verify(
            $password,
            $admin['password']
        )
    ){
        echo json_encode([
            'success'=>false,
            'message'=>'Invalid login credentials'
        ]);
        exit;
    }

    if(
        $admin['status'] != 'active'
    ){
        echo json_encode([
            'success'=>false,
            'message'=>'Admin account is inactive'
        ]);
        exit;
    }

    $log_token =
    bin2hex(
        random_bytes(32)
    );

    $ip =
    $_SERVER['REMOTE_ADDR']
    ?? '';

    $last_login =
    date('Y-m-d H:i:s');

    $update =
    $conn->prepare("
        UPDATE admins
        SET
        log_token=?,
        last_login=?,
        last_ip=?
        WHERE id=?
    ");

    $update->bind_param(
        "sssi",
        $log_token,
        $last_login,
        $ip,
        $admin['id']
    );

    $update->execute();

    $_SESSION['uid'] =
    $admin['uid'];

    $_SESSION['token'] =
    $log_token;

    echo json_encode([
        'success'=>true,
        'message'=>'Welcome back '.$admin['firstname'],
        'data'=>[
            'uid'=>$admin['uid'],
            'log_token'=>$log_token,
            'redirect'=>'/admin/dashboard'
        ]
    ]);

    exit;

break;

case '/admin-forgot-password':

    $email = trim($data['email'] ?? '');

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email address'
        ]);
        exit;
    }

    $sql = $conn->prepare("
        SELECT *
        FROM admins
        WHERE email = ?
        LIMIT 1
    ");

    $sql->bind_param("s",$email);
    $sql->execute();

    $result = $sql->get_result();

    if($result->num_rows < 1){

        echo json_encode([
            'success' => false,
            'message' => 'Email not found'
        ]);
        exit;
    }

    $admin = $result->fetch_assoc();

    // Generate temporary password
    $temporaryPassword =
        strtoupper(substr(md5(time()),0,4))
        . rand(1000,9999);

    $passwordHash = password_hash(
        $temporaryPassword,
        PASSWORD_DEFAULT
    );

    $update = $conn->prepare("
        UPDATE admins
        SET password = ?
        WHERE id = ?
        LIMIT 1
    ");

    $update->bind_param(
        "si",
        $passwordHash,
        $admin['id']
    );

    if(!$update->execute()){

        echo json_encode([
            'success' => false,
            'message' => 'Unable to reset password'
        ]);
        exit;
    }

    $title = "Admin Password Reset";

    $message = '
    <div style="
        font-family:Arial,sans-serif;
        background:#f5f5f5;
        padding:40px;
    ">
        <div style="
            max-width:600px;
            margin:auto;
            background:#ffffff;
            padding:40px;
            border-radius:10px;
        ">

            <h2 style="color:#212529;">
                Password Reset Successful
            </h2>

            <p>Hello '.$admin['firstname'].',</p>

            <p>
                A temporary administrator password has been generated for your account.
            </p>

            <div style="
                background:#fff3cd;
                border:1px solid #ffe69c;
                padding:20px;
                text-align:center;
                border-radius:8px;
                margin:20px 0;
            ">
                <h1 style="
                    margin:0;
                    color:#212529;
                    letter-spacing:2px;
                ">
                    '.$temporaryPassword.'
                </h1>
            </div>

            <p>
                Sign in immediately using this temporary password and change it after login.
            </p>

            <p>
                If you did not request this reset, contact the system administrator immediately.
            </p>

            <hr>

            <small style="color:#777;">
                ShopLenca Administration Security System
            </small>

        </div>
    </div>';

    sendMailByMe(
        $email,
        $title,
        $message
    );

    echo json_encode([
        'success' => true,
        'message' => 'Temporary password has been sent to your email'
    ]);
    exit;

break;




    default:

        echo json_encode([
            'success' => false,
            'message' => 'Invalid action'
        ]);
        exit;

    break;
}