<?php 
class HeaderAuth{
    private $conn;
    public function __construct($conn){
        $this->conn = $conn;
    }
public function check_if_user_is_log_in(){

    $uid = trim($_SESSION['uid'] ?? '');
    $log_token = trim($_SESSION['token'] ?? '');

    if(empty($uid) || empty($log_token)){
        return [
            'success' => false,
            'status' => null,
            'is_seller' => false,
            'seller_data' => [],
            'data' => []
        ];
    }

    // Check Member
    $sql = $this->conn->prepare("
        SELECT *
        FROM users
        WHERE uid = ?
        AND log_token = ?
        LIMIT 1
    ");

    $sql->bind_param("ss", $uid, $log_token);
    $sql->execute();

    $result = $sql->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        $seller_data = [];
        $is_seller = false;

        $seller = $this->conn->prepare("
            SELECT *
            FROM sellers
            WHERE user_id = ?
            LIMIT 1
        ");

        $seller->bind_param("i", $user['id']);
        $seller->execute();

        $seller_result = $seller->get_result();

        if($seller_result->num_rows > 0){

            $seller_data = $seller_result->fetch_assoc();
            $is_seller = true;
        }

        return [
            'success' => true,
            'status' => 'member',
            'is_seller' => $is_seller,
            'seller_data' => $seller_data,
            'data' => $user
        ];
    }

    // Check Admin
    $sql = $this->conn->prepare("
        SELECT a.*, r.name AS role_name
        FROM admins a
        LEFT JOIN admin_roles r
        ON r.id = a.role_id
        WHERE a.uid = ?
        AND a.log_token = ?
        LIMIT 1
    ");

    $sql->bind_param("ss", $uid, $log_token);
    $sql->execute();

    $result = $sql->get_result();

    if($result->num_rows > 0){

        $admin = $result->fetch_assoc();

        return [
            'success' => true,
            'status' => 'admin',
            'is_seller' => false,
            'seller_data' => [],
            'data' => $admin
        ];
    }

    return [
        'success' => false,
        'status' => null,
        'is_seller' => false,
        'seller_data' => [],
        'data' => []
    ];
}
}
$headerAuth=new HeaderAuth($conn);
?>