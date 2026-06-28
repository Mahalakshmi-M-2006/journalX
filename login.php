<!DOCTYPE html>
<html>
<head>
    <title>JournalX Login</title>

    <style>
        body{
            margin:0;
            font-family:Arial;
            background-image:url('journal.jpg');
            background-size:cover;
            background-position:center;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .box{
            width:400px;
            background:rgba(255,255,255,0.9);
            padding:40px;
            border-radius:15px;
        }

        h2{
            text-align:center;
        }

        input{
            width:100%;
            padding:12px;
            margin-top:10px;
            margin-bottom:20px;
            border:1px solid #ccc;
            border-radius:8px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            background:#243b55;
            color:white;
            font-size:18px;
            border-radius:8px;
            cursor:pointer;
        }

        a{
            text-decoration:none;
        }
    </style>
</head>

<body>

<div class="box">

<h2>JournalX Login</h2>

<form action="Login_API.php" method="post">

    <input type="text" name="username" placeholder="Username" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Login</button>

</form>

<br>

<center>
Don't have an account?
<a href="register.php">Register</a>
</center>

</div>

</body>
</html>