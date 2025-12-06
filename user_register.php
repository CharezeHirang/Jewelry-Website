 <?php

    $con = mysqli_connect("localhost", "root", "", "dbelarewebsite");

    ?>

 <!DOCTYPE html>
 <html>
 <head>

     <title>Sign Up</title>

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
            box-shadow: 0 6px 15px rgba(0,0,0,0.5);
            overflow: hidden;
            border: 2px solid #4a69bd;
            width: 700px;
            max-width: 95vw;
            opacity: 0;
            transform: translateY(60px);
            animation: slideIn 1s cubic-bezier(.68,-0.55,.27,1.55) forwards;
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
            animation: sideIn 1s 0.3s cubic-bezier(.68,-0.55,.27,1.55) forwards;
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
            animation: imgPop 0.7s 1s cubic-bezier(.68,-0.55,.27,1.55) forwards;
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
        .signup-form {
            padding: 40px 30px;
            width: 55%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            opacity: 0;
            transform: translateX(40px);
            animation: formIn 1s 0.6s cubic-bezier(.68,-0.55,.27,1.55) forwards;
        }
        @keyframes formIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        .signup-form label {
            font-size: 1.1rem;
            color: #dcdde1;
            font-weight: bold;
            margin-top: 10px;
        }
        .signup-form input[type="text"],
        .signup-form input[type="password"],
        .signup-form input[type="email"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px 0;
            border: 1px solid #576574;
            border-radius: 8px;
            font-size: 1rem;
            background-color: #3c3c6c;
            color: #fff;
        }
        .signup-form input[type="submit"] {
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
            animation: btnPop 0.6s 1.2s cubic-bezier(.68,-0.55,.27,1.55) forwards;
        }
        @keyframes btnPop {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        .signup-form input[type="submit"]:hover {
            background-color: #3b5998;
        }
        .login-link {
            margin-top: 20px;
            text-align: center;
            opacity: 0;
            animation: fadeIn 0.7s 1.4s forwards;
        }
        .login-link button {
            background: none;
            border: none;
            color: #4a69bd;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: underline;
            font-weight: bold;
        }
        .login-link button:hover {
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
            .side-panel, .signup-form {
                width: 100%;
                padding: 30px 15px;
            }
            .side-panel img {
                width: 160px;
                max-width: 100%;
            }
        }
    </style>

 </head>


<div class="main-container">
    <div class="side-panel">
        <img src="img_Elare -Artisinal Jewelry/img_emblem.png" alt="Logo">
        <h3>Create Account</h3>
    </div>
    <form class="signup-form" method="POST" action="">
        <label>Firstname:</label>
        <input type="text" name="firstname" required>
        <label>Lastname:</label>
        <input type="text" name="lastname" required>
        <label>Email:</label>
        <input type="email" name="email" required>
        <label>Password:</label>
        <input type="password" name="password" required>
        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>
        <input type="submit" name="btnsignup" value="Sign Up">

        <?php
            if (isset($_POST["btnsignup"])) {
                $firstname = mysqli_real_escape_string($con, $_POST["firstname"]);
                $lastname = mysqli_real_escape_string($con, $_POST["lastname"]);
                $email = mysqli_real_escape_string($con, $_POST["email"]);
                $password = $_POST["password"];
                $confirm_password = $_POST["confirm_password"];

                if ($password !== $confirm_password) {
                    echo "<div class='error-message'>Passwords do not match!</div>";
                } else {
                    $count = mysqli_num_rows(mysqli_query($con, "SELECT * FROM user WHERE email='$email'"));
                    if ($count > 0) {
                        echo "<div class='error-message'>Email already exists!</div>";
                    } else {
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                        mysqli_query($con, "INSERT INTO user (firstname, lastname, email, password) 
                            VALUES ('$firstname', '$lastname', '$email', '$hashed_password')");

                        echo "<script>alert('Signing up Successful!'); window.location = 'user_login.php';</script>";
                    }
                }
            }
        ?>
        <div class="login-link">
            <span>Already have an account?</span>
            <a href="user_login.php" class="btn btn-secondary">LOGIN</a>
        </div>
    </form>
</div>


 </body>
 </html>