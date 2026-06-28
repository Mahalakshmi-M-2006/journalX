<?php
session_start();
require_once "DBConfig.php";

$user_id = $_SESSION['user_id'];

$title = $_POST['title'];
$mood = $_POST['mood'];
$content = $_POST['content'];

$sql = "INSERT INTO journal_entries
(user_id,title,mood,content)
VALUES
('$user_id','$title','$mood','$content')";

if(mysqli_query($link,$sql))
{
    header("Location: view_entries.php");
}
else
{
    echo "Error: ".mysqli_error($link);
}
?>