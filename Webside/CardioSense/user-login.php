<?php 
session_start();
error_reporting(0);
include("include/config.php");

if(isset($_POST['submit'])) {
    $puname = $_POST['username'];    
    $ppwd = md5($_POST['password']);
    $ret = mysqli_query($con, "SELECT * FROM users WHERE email='$puname' and password='$ppwd'");
    $row = mysqli_fetch_assoc($ret);

    if ($row) {
        $_SESSION['login'] = $_POST['username'];
        $_SESSION['id'] = $row['id'];
        $pid = $row['id'];
        $puname = $row['fullName'];
        $uip = $_SERVER['REMOTE_ADDR'];
        $status = 1;

        if ($row["role"] == "Admin") {
            header('Location: admin/dashboard.php');
            exit();
        } else if ($row["role"] == "Patient") {
            mysqli_query($con, "insert into userlog(uid,username,userip,status) values('$pid','$puname','$uip','$status')");
            header('Location: dashboard.php');
            exit();
        } else if ($row["role"] == "Doctor") {
            mysqli_query($con,"insert into doctorslog(uid,username,userip,status) values('$pid','$puname','$uip','$status')");
            header('Location: doctor/dashboard.php');
            exit();
        }
    } else {
        $_SESSION['login'] = $_POST['username'];
        $uip = $_SERVER['REMOTE_ADDR'];
        $status = 0;
        mysqli_query($con, "insert into userlog(username,userip,status) values('$puname','$uip','$status')");
        echo "<script>alert('Invalid username or password');</script>";
        echo "<script>window.location.href='user-login.php'</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="vendor/new-css/login-style.css">
    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Raleway', sans-serif;
            height: 100%;
        }

        .login-hero {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        .bg-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .login-form-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            text-align: center;
        }

        .login-form-overlay h2 {
            margin-bottom: 10px;
            font-size: 28px;
        }

        .login-form-overlay p {
            margin-bottom: 20px;
            color: #555;
        }

        .login-form-overlay input,
        .login-form-overlay button {
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .login-form-overlay input {
            border: 1px solid #ccc;
        }

        .login-form-overlay button {
            background-color: #007bff;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }

        .login-form-overlay button:hover {
            background-color: #0056b3;
        }

        .form-links {
            text-align: right;
            margin-bottom: 10px;
        }

        .signup-link {
            margin-top: 10px;
            font-size: 0.9em;
        }

        .signup-link a {
            color: #007bff;
            text-decoration: none;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-hero">
        <img src="assets/images/human-heart-design.jpg" alt="Health Banner" class="bg-image">
        <div class="login-form-overlay">
            <h2>Welcome!</h2>
            <p>Sign in to your Account</p>
            <form method="post">
                <input type="email" name="username" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
                
                <button type="submit" name="submit">Sign In</button>
                
            </form>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="vendor/switchery/switchery.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/login.js"></script>
    <script>
        jQuery(document).ready(function() {
            Main.init();
            Login.init();
        });
    </script>
</body>
</html>
