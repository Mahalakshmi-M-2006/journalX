<!DOCTYPE html>
<html>
<head>
    <title>JournalX - Register</title>

    <style>
       body{
    margin:0;
    padding:0;
    font-family:Arial, sans-serif;
    background-image: url('journal.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

        
            .container{
    width:400px;
    background: rgba(255,255,255,0.9);
    padding:40px;
    border-radius:15px;
    backdrop-filter: blur(5px);
}
        

        h1{
            text-align:center;
            color:#243b55;
            margin-bottom:10px;
        }

        p{
            text-align:center;
            color:gray;
            margin-bottom:30px;
        }

        label{
            font-weight:bold;
        }

        input{
            width:100%;
            padding:12px;
            margin-top:8px;
            margin-bottom:20px;
            border:1px solid #ccc;
            border-radius:8px;
            font-size:16px;
            box-sizing:border-box;
        }

        input:focus{
            border-color:#243b55;
            outline:none;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            background:#243b55;
            color:white;
            font-size:18px;
            cursor:pointer;
        }

        button:hover{
            background:#141e30;
        }

        a{
            text-decoration:none;
            color:#243b55;
            font-weight:bold;
        }

        .login-link{
            text-align:center;
            margin-top:20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>JournalX</h1>
    <p>Create your secure journal account</p>

    <form action="save_user.php" method="post">

        <label>Full Name</label>
        <input type="text" name="fullname" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Create Account</button>

    </form>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>