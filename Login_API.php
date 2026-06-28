<?php
session_start();
require_once "DBConfig.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users
        WHERE username='$username'
        AND password='$password'";

$result = mysqli_query($link,$sql);

if(mysqli_num_rows($result) > 0)
{
    $row = mysqli_fetch_assoc($result);

    $_SESSION['user_id'] = $row['id'];
    $_SESSION['fullname'] = $row['fullname'];
    $_SESSION['email'] = $row['email'];

    $_SESSION['otp'] = rand(100000,999999);
    $_SESSION['otp_time'] = time();

    include("send_otp.php");

    header("Location: verify_otp.php");
    exit();
}
else
{
    echo "<script>
    alert('Invalid Username or Password');
    window.location='login.php';
    </script>";
}
?>