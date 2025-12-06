<?php


$con = mysqli_connect("localhost", "root", "", "dbelarewebsite");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userid = (int)$_SESSION['userid']; 

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $userid = $_SESSION['userid']; 

    $delete_query = "DELETE FROM transaction WHERE transactionid = $id AND userid = $userid";
    if (mysqli_query($con, $delete_query)) {
        echo "<script>
            alert('Item removed from cart.');
            window.location = 'user_dashboard.php?pg=user_cart';
        </script>";
        exit();
    } else {
        echo "<script>
            alert('Failed to remove item.');
            window.location = 'user_dashboard.php?pg=user_cart';
        </script>";
        exit();
    }
}   

$query = mysqli_query($con, "
    SELECT t.transactionid, i.itemname, t.quantity, t.price, (t.quantity * t.price) AS subtotal
    FROM transaction t
    JOIN item i ON t.itemid = i.itemid
    WHERE t.userid = $userid
");

?>

<!DOCTYPE html>
<html>

<head>
    <title>Your Cart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap');

        body {
            background: linear-gradient(135deg, #f8f6f0 0%, #e3d9c6 100%);
            font-family: 'Montserrat', Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #7c5e2c;
            text-align: center;
            margin-top: 40px;
            letter-spacing: 2px;
            animation: fadeInDown 1s;
        }

        table {
            margin: 40px auto 0 auto;
            border-collapse: separate;
            border-spacing: 0;
            width: 80%;
            background: rgba(255,255,255,0.95);
            border-radius: 18px;
            box-shadow: 0 8px 32px 0 rgba(60, 40, 10, 0.15);
            overflow: hidden;
            animation: fadeInUp 1.2s;
        }

        th, td {
            padding: 18px 20px;
            text-align: center;
        }

        th {
            background: linear-gradient(90deg, #bfa46a 0%, #e7d6b0 100%);
            color: #fff;
            font-size: 1.1rem;
            letter-spacing: 1px;
            font-family: 'Montserrat', sans-serif;
        }

        tr {
            transition: background 0.3s;
        }

        tr:hover {
            background: #f7f1e3;
        }

        td {
            color: #5a4a2c;
            font-size: 1rem;
        }

        a {
            color: #bfa46a;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        a:hover {
            color: #7c5e2c;
            text-shadow: 0 2px 8px #e7d6b0;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(90deg, #bfa46a 0%, #e7d6b0 100%);
            color: #fff;
            padding: 12px 32px;
            border-radius: 30px;
            font-family: 'Montserrat', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 1px;
            margin: 20px 10px 0 10px;
            box-shadow: 0 4px 16px 0 rgba(191, 164, 106, 0.18);
            border: none;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            text-decoration: none;
            animation: fadeIn 1.5s;
        }

        .btn:hover {
            background: linear-gradient(90deg, #7c5e2c 0%, #bfa46a 100%);
            transform: translateY(-2px) scale(1.04);
        }

        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-40px);}
            100% { opacity: 1; transform: translateY(0);}
        }

        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(40px);}
            100% { opacity: 1; transform: translateY(0);}
        }

        @keyframes fadeIn {
            0% { opacity: 0;}
            100% { opacity: 1;}
        }

        @media (max-width: 900px) {
            table { width: 98%; }
            th, td { padding: 10px 6px; font-size: 0.95rem; }
        }

        @media (max-width: 600px) {
            h1 { font-size: 1.5rem; }
            table { width: 100%; font-size: 0.9rem; }
            .btn { padding: 10px 18px; font-size: 1rem; }
        }
    </style>
</head>

<body>
    <h1>Your Cart</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Price (Php)</th>
            <th>Subtotal (Php)</th>
            <th>Action</th>
        </tr>

        <?php
        $total = 0;
        $hasItems = false;

        if (mysqli_num_rows($query) > 0) {
            $hasItems = true;
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['itemname']) . "</td>";
                echo "<td>" . (int)$row['quantity'] . "</td>";
                echo "<td>" . number_format($row['price'], 2) . "</td>";
                echo "<td>" . number_format($row['subtotal'], 2) . "</td>";
                echo "<td>
    <a href='user_dashboard.php?pg=user_cart&delete=" . (int)$row['transactionid'] . "' 
    onclick=\"return confirm('Are you sure you want to remove this item?');\">Remove</a>
</td>";
echo "</tr>";

                $total += $row['subtotal'];
            }
        } else {
            echo "<tr><td colspan='5'>Your cart is empty.</td></tr>";
        }
        ?>

        <?php if ($hasItems): ?>
            <tr>
                <td colspan="3" align="right"><strong>Total:</strong></td>
                <td><strong>Php <?php echo number_format($total, 2); ?></strong></td>
                <td></td>
            </tr>
        <?php endif; ?>
    </table>

    <br>

    <?php if ($hasItems): ?>
        <a href="user_dashboard.php?pg=user_checkout">Proceed to Checkout</a> |
    <?php endif; ?>

    <a href="user_dashboard.php">Back to Dashboard</a>
</body>

</html>
