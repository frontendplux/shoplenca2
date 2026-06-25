<?php 
$host = $_SERVER['HTTP_HOST'] ?? '';

if ($host === 'localhost' || str_contains($host, '127.0.0.1') || str_contains($host, '172.20.10.10') || str_contains($host, 'localhost')) {

    define('db_host', 'localhost');
    define('db_user', 'root');
    define('db_pass', '');
    define('db_name', 'soplenca2');

} else {

    define('db_host', 'sql101.infinityfree.com');
    define('db_user', 'if0_41818595');
    define('db_pass', 'ULT6dDX79E14A2C');
    define('db_name', 'if0_41818595_shop');
}
   $conn=new mysqli(db_host,db_user,db_pass) or die('unknow database connection');
   $conn->query('create database if not exists '. db_name);
   $conn->select_db(db_name);
?>