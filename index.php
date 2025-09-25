<?php 
require "vendor/autoload.php";
use Firebase\JWT\JWT;

$error = "";

if(isset($_POST["login"])){
    $connect = new PDO("mysql:host=localhost;dbname=jwt_login","root","");

    if(empty($_POST["email"])){
        $error = "Please enter email.";
    } elseif(empty($_POST["password"])){
        $error = "Please enter password.";
    } else {
        $statement = $connect->prepare("SELECT * FROM login WHERE email = ?");
        $statement->execute([$_POST['email']]);
        $data = $statement->fetch(PDO::FETCH_ASSOC);

        if($data && $data["password"] === $_POST["password"]){
            $key = "Qwe1Rty2Uio3Pas5Dfg6Hjk7Lxc8Vbn9Mlp0";
            $payload = [
                'iat' => time(),
                'nbf' => time(),
                'exp' => time() + 3600,
                'data' => [
                    'user_id' => $data['id'],
                    'user_name' => $data['username']
                ]
            ];
            $token = JWT::encode($payload, $key, 'HS256');
            setcookie('token', $token, time()+3600, '/', '', true, true);
            header("Location: welcome.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<form method="post" action="">
    <?php if($error !== '') { echo "<p>".$error."</p>"; } ?>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="submit" value="Login" name="login">
</form>
