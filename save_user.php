<?php
require_once "DBConfig.php";

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];

$sql = "INSERT INTO users(fullname,email,username,password)
VALUES('$fullname','$email','$username','$password')";

if(mysqli_query($link,$sql))
{
    echo "<script>
    alert('Registration Successful');
    window.location='login.php';
    </script>";
}
else
{
    echo "Error: ".mysqli_error($link);
}
?>