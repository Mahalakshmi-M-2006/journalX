<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>New Journal Entry</title>

    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
        }

        .container{
            width:600px;
            margin:50px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px gray;
        }

        input, select, textarea{
            width:100%;
            padding:10px;
            margin-top:10px;
            margin-bottom:20px;
            box-sizing:border-box;
        }

        button{
            background:#243b55;
            color:white;
            padding:12px;
            border:none;
            width:100%;
        }
    </style>
</head>

<body>

<div class="container">

<h2>New Journal Entry</h2>

<form action="save_entry.php" method="post">

    Title:
    <input type="text" name="title" required>

    Mood:
    <select name="mood">
        <option>😊 Happy</option>
        <option>😢 Sad</option>
        <option>😴 Tired</option>
        <option>😡 Angry</option>
        <option>🤔 Thinking</option>
    </select>

    Journal:
    <textarea name="content" rows="8" required></textarea>

    <button type="submit">
        Save Entry
    </button>

</form>

</div>

</body>
</html>