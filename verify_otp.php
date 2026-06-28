<?php
session_start();

if(isset($_POST['verify']))
{
    if(time() - $_SESSION['otp_time'] > 300)
    {
        echo "<script>alert('OTP Expired');</script>";
    }
    else
    {
        if($_POST['otp'] == $_SESSION['otp'])
        {
            header("Location: dashboard.php");
            exit();
        }
        else
        {
            echo "<script>alert('Wrong OTP');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>

    <style>
        body{
            font-family:Arial;
            background:#1e293b;
            color:white;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .box{
            background:white;
            color:black;
            padding:40px;
            border-radius:15px;
            width:350px;
            text-align:center;
        }

        input{
            width:100%;
            padding:10px;
            margin-top:20px;
            margin-bottom:20px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            padding:10px;
            background:#243b55;
            color:white;
            border:none;
            border-radius:5px;
        }

        #timer{
            color:red;
            font-size:20px;
            margin:15px 0;
        }
    </style>
</head>

<body>

<div class="box">

<h2>Enter OTP</h2>

<div id="timer">05:00</div>

<form method="post">

    <input type="text"
           name="otp"
           placeholder="Enter OTP"
           required>

    <button name="verify">
        Verify OTP
    </button>

</form>

</div>

<script>
var timeLeft = 300;

var timer = setInterval(function(){

    var minutes = Math.floor(timeLeft / 60);
    var seconds = timeLeft % 60;

    if(seconds < 10)
    {
        seconds = "0" + seconds;
    }

    document.getElementById("timer").innerHTML =
        minutes + ":" + seconds;

    if(timeLeft <= 0)
    {
        clearInterval(timer);

        document.getElementById("timer").innerHTML =
        "OTP Expired";

        document.querySelector("button").disabled = true;
    }

    timeLeft--;

},1000);
</script>

</body>
</html>