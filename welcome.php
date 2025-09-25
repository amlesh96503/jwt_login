<?php 
require "vendor/autoload.php";
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$key = "Qwe1Rty2Uio3Pas5Dfg6Hjk7Lxc8Vbn9Mlp0";

if(isset($_COOKIE["token"])){
    $token = $_COOKIE["token"];
    try {
        $decoded = JWT::decode($token, new Key($key,'HS256'));
    } catch(Exception $e) {
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<h1>Welcome <b><?php echo $decoded->data->user_name; ?></b></h1>
<a href="logout.php">Logout</a>
