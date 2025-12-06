<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "dbelarewebsite");
?>
<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <style>
        body {
            font-family: 'Georgia', serif;
            background-color: #1a1a40;
            height: 100vh;
            margin: 0;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .main-container {
            display: flex;
            background: #2c2c54;
            border-radius: 18px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            border: 2px solid #4a69bd;
            width: 700px;
            max-width: 95vw;
            /* Animation */
            opacity: 0;
            transform: translateY(60px);
            animation: slideIn 1s cubic-bezier(.68, -0.55, .27, 1.55) forwards;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .side-panel {
            background: #23234a;
            padding: 40px 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 45%;
            /* Animation */
            opacity: 0;
            transform: translateX(-40px);
            animation: sideIn 1s 0.3s cubic-bezier(.68, -0.55, .27, 1.55) forwards;
        }

        @keyframes sideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .side-panel img {
            width: 240px;
            /* Increased image size */
            max-width: 100%;
            margin-bottom: 20px;
            /* Animation */
            opacity: 0;
            transform: scale(0.8);
            animation: imgPop 0.7s 1s cubic-bezier(.68, -0.55, .27, 1.55) forwards;
        }

        @keyframes imgPop {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .side-panel h3 {
            font-size: 2rem;
            color: #dcdde1;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }

        .login-form {
            padding: 40px 30px;
            width: 55%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            /* Animation */
            opacity: 0;
            transform: translateX(40px);
            animation: formIn 1s 0.6s cubic-bezier(.68, -0.55, .27, 1.55) forwards;
        }

        @keyframes formIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .login-form label {
            font-size: 1.1rem;
            color: #dcdde1;
            font-weight: bold;
            margin-top: 10px;
        }

        .login-form input[type="text"],
        .login-form input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px 0;
            border: 1px solid #576574;
            border-radius: 8px;
            font-size: 1rem;
            background-color: #3c3c6c;
            color: #fff;
        }

        .login-form input[type="submit"] {
            background-color: #4a69bd;
            color: #fff;
            border: none;
            padding: 12px 0;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 10px;
            /* Animation */
            opacity: 0;
            transform: scale(0.9);
            animation: btnPop 0.6s 1.2s cubic-bezier(.68, -0.55, .27, 1.55) forwards;
        }

        @keyframes btnPop {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .login-form input[type="submit"]:hover {
            background-color: #3b5998;
        }

        @media (max-width: 700px) {
            .main-container {
                flex-direction: column;
                width: 95vw;
            }

            .side-panel,
            .login-form {
                width: 100%;
                padding: 30px 15px;
            }

            .side-panel img {
                width: 160px;
                /* Increased image size for mobile */
                max-width: 100%;
            }
        }
    </style>

</head>

<body>

    <div class="main-container">
        <div class="side-panel">
            <img src="image/img_emblem.png" alt="Logo">
            <h3>Log in as Admin</h3>
        </div>
        <form class="login-form" method="POST">
            <label>Username:</label>
            <input type="text" name="username" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <input type="submit" name="btnlogin" value="Login">
            <?php

            $check = mysqli_query($con, "SELECT * FROM admin WHERE username='admin'");
            if (mysqli_num_rows($check) == 0) {
                mysqli_query($con, "INSERT INTO admin (username, password) VALUES ('admin', 'adminpass')");
            }

            if (isset($_POST["btnlogin"])) {

                $username = $_POST["username"];

                $password = $_POST["password"];

                $result = mysqli_query($con, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

                if (mysqli_num_rows($result) > 0) {

                    echo "<script>alert('Log in Successful!');window.location = 'admin_dashboard.php';</script>";

                } else {

                    echo "<div class='error-message'>Invalid username or password.</div>";

                }
            }
            ?>
        </form>
    </div>

</body>

</html>