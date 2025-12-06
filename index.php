<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elare - Artisanal Jewelry</title>
    <style>
        body {
            font-family: 'Playfair Display', serif;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #f8f3ed, #002658, #002658, #ffffff);
            background-size: 400% 400%;
            animation: gradientAnimation 10s ease infinite;
            color: #333;
            overflow: hidden;
        }

        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .intro-text {
            position: absolute;
            font-size: 4rem;
            color: #ffffff; 
            font-weight: bold;
            animation: fadeOut 3s ease forwards;
        }

        @keyframes fadeOut {
            0% { opacity: 1; transform: scale(1); }
            100% { opacity: 0; transform: scale(0.5); }
        }

        .floating-div {
            background: linear-gradient(135deg, #f8f3ed, #d4af37);
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 400px;
            width: 100%;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            opacity: 0;
            animation: fadeIn 3s ease forwards;
            animation-delay: 3s;
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .floating-div img {
            max-width: 120px;
            height: auto;
            margin-bottom: 20px;
            border-radius: 50%;
            border: 2px solid #002658;
        }

        .floating-div h1 {
            color: #002658;
            margin-bottom: 15px;
            font-size: 2rem;
            font-weight: bold;
        }

        .floating-div h4 {
            color: #666;
            margin-bottom: 25px;
            font-size: 1.1rem;
            font-style: italic;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 30px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background-color: #002658;
            color: #fff;
            border: none;
        }

        .btn-primary:hover {
            background-color: #001d47;
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background-color: #fff;
            color: #002658;
            border: 2px solid #002658;
        }

        .btn-secondary:hover {
            background-color: #f8f3ed;
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .btn + .btn {
            margin-left: 15px;
        }
    </style>
</head>

<body>
    <div class="intro-text">WELCOME TO ELARE</div>
    <div class="floating-div">
        <img src="image/img_logo.png" alt="Elare Logo" style="max-width: 350px; height: auto;">
        <h1>Artisan Jewelry</h1>
        <h4>Login As</h4>
        <div>
            <a href="user_login.php" class="btn btn-secondary">CLIENT</a>
            <a href="admin_login.php" class="btn btn-secondary">ADMIN</a>
        </div>
    </div>
</body>

</html>
