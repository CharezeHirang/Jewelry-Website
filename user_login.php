<?php

session_start();

$con = mysqli_connect("localhost", "root", "", "dbelarewebsite");



?>

<!DOCTYPE html>

<html>

<head>

    <title>Login</title>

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
            max-width: 100%;
            margin-bottom: 20px;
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

        .signup-link {
            margin-top: 20px;
            text-align: center;
            opacity: 0;
            animation: fadeIn 0.7s 1.4s forwards;
        }

        .signup-link button {
            background: none;
            border: none;
            color: #4a69bd;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: underline;
            font-weight: bold;
        }

        .signup-link button:hover {
            color: #82ccdd;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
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
                max-width: 100%;
            }
        }
    </style>

    <div class="main-container">
        <div class="side-panel">
            <img src="image/img_emblem.png" alt="Logo">
            <h3>Client Login</h3>
        </div>
        <form class="login-form" method="POST">
            <label>Email:</label>
            <input type="text" name="email" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <input type="submit" name="btnlogin" value="Login">
            <div class="signup-link">
                <span>Don't have an account?</span>
                <button type="button" onclick="window.location.href='user_register.php'">Create Account</button>
            </div>


            <?php

           if (isset($_POST["btnlogin"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $con->prepare("SELECT userid, password FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = mysqli_fetch_array($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION["email"] = $email;
            $_SESSION['userid'] = $row['userid']; 
            echo "<script>
                alert('Login successful!');
                window.location.href='user_dashboard.php';
            </script>";
        } else {
            echo "<script>alert('Incorrect email or password.');</script>";
        }
    } else {
        echo "<script>alert('Incorrect email or password.');</script>";
    }
}

            ?>

        </form>
    </div>



    </body>

</html>