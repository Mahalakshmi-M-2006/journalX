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
    <title>JournalX Dashboard</title>

    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#f4f6f9;
        }

        .navbar{
            background:#243b55;
            color:white;
            padding:20px;
            display:flex;
            justify-content:space-between;
        }

        .container{
            width:80%;
            margin:40px auto;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        a.button{
            background:#243b55;
            color:white;
            padding:10px 20px;
            text-decoration:none;
            border-radius:5px;
        }
    </style>
</head>

<body>

<div class="navbar">
    <h2>JournalX</h2>

    <a href="logout.php" style="color:white;">
        Logout
    </a>
</div>

<div class="container">

    <div class="card">
        <h2>
            Welcome,
            <?php echo $_SESSION['fullname']; ?>
        </h2>

        <p>Your personal journal is protected with OTP security.</p>

        <br>

        <a class="button" href="add_entry.php">
            New Journal Entry
        </a>
        
        <a class="button" href="view_entries.php">
            View My Entries
        </a>
    
    </div>

</div>

</body>
</html>