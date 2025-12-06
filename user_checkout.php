<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "dbelarewebsite");

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userid = $_SESSION['userid'];

$user_query = mysqli_query($con, "SELECT * FROM user WHERE userid = '$userid'");
$user = mysqli_fetch_array($user_query);

if (empty($user['address']) || empty($user['contactnumber'])) {
    echo "<script>alert('Address and mobile number are required to proceed to checkout. Please update your profile.'); 
    window.location='user_account.php';</script>";
    exit();
}

$query = mysqli_query($con, "
    SELECT t.transactionid, t.itemid, i.itemname, t.quantity, t.price, (t.quantity * t.price) AS subtotal
    FROM transaction t
    JOIN item i ON t.itemid = i.itemid
    WHERE t.userid = '$userid'
");

$shipping = 100;
$total = 0;
$cart_items = [];

while ($row = mysqli_fetch_assoc($query)) {
    $cart_items[] = $row;
    $total += $row['subtotal'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout | Elare Jewelry</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google Fonts for luxury feel -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <!-- Animate.css for wow effects -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-bg: #101a2b;
            --secondary-bg: #18243a;
            --border: #22304a;
            --accent: #bfa46d;
            --accent-light: #e6d8b8;
            --text-main: #f5f6fa;
            --text-muted: #8fa1c7;
            --shadow: 0 4px 24px rgba(20,30,60,0.18);
            --table-bg: #f9f6f1;
            --table-header-bg: #f5e9d7;
            --table-row-alt: #f3ede3;
            --table-row-hover: #f9e9c7;
            --gold-gradient: linear-gradient(90deg, #bfa46d 0%, #e6d8b8 100%);
        }
        body {
            background: linear-gradient(135deg, #101a2b 0%, #18243a 100%);
            font-family: 'Montserrat', Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
            animation: fadeInBody 1.2s cubic-bezier(.77,0,.18,1) 1;
        }
        @keyframes fadeInBody {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--accent);
            text-align: center;
            margin-top: 38px;
            letter-spacing: 2px;
            text-shadow: 0 2px 16px #0008;
            animation: slideDown 1s cubic-bezier(.77,0,.18,1);
        }
        @keyframes slideDown {
            from { transform: translateY(-40px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        table {
            background: var(--table-bg);
            border-radius: 22px;
            box-shadow: 0 8px 32px #bfa46d33, var(--shadow);
            margin: 32px auto 24px auto;
            width: 90%;
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            animation: fadeInTable 1.2s cubic-bezier(.77,0,.18,1);
        }
        @keyframes fadeInTable {
            from { opacity: 0; transform: scale(0.97);}
            to { opacity: 1; transform: scale(1);}
        }
        th, td {
            padding: 18px 28px;
            font-size: 1.13rem;
            border-bottom: 1px solid var(--border);
            transition: background 0.3s;
        }
        th {
            background: var(--table-header-bg);
            color: #bfa46d;
            font-family: 'Playfair Display', serif;
            font-size: 1.18rem;
            font-weight: 700;
            border-bottom: 2px solid var(--accent);
            letter-spacing: 1.5px;
            text-shadow: 0 1px 8px #e6d8b866;
            background-image: var(--gold-gradient);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            -webkit-text-fill-color: transparent;
        }
        tr {
            background: var(--table-bg);
        }
        tr:nth-child(even) {
            background: var(--table-row-alt);
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover td {
            background: var(--table-row-hover);
            color: #bfa46d;
            transition: background 0.3s, color 0.3s;
        }
        td {
            color: #222;
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 1.09rem;
            letter-spacing: 0.2px;
        }
        td strong {
            color: #bfa46d;
            font-family: 'Playfair Display', serif;
            font-size: 1.08rem;
            letter-spacing: 0.5px;
        }
        form table {
            width: 60%;
            margin-top: 10px;
            margin-bottom: 24px;
        }
        input[type="submit"] {
            background: linear-gradient(90deg, var(--accent) 60%, #e6d8b8 100%);
            color: #222;
            font-family: inherit;
            font-weight: 700;
            font-size: 1.08rem;
            border: none;
            border-radius: 6px;
            padding: 12px 38px;
            cursor: pointer;
            box-shadow: 0 2px 12px #bfa46d33;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
            letter-spacing: 1px;
            margin-top: 8px;
            animation: pulseBtn 2.5s infinite;
        }
        @keyframes pulseBtn {
            0%, 100% { box-shadow: 0 2px 12px #bfa46d33; transform: scale(1);}
            50% { box-shadow: 0 4px 24px #bfa46d66; transform: scale(1.04);}
        }
        input[type="submit"]:hover {
            background: linear-gradient(90deg, #e6d8b8 0%, var(--accent) 100%);
            color: #101a2b;
            transform: scale(1.06);
        }
        a {
            display: inline-block;
            margin: 20px auto 0 auto;
            text-align: center;
            color: var(--accent-light);
            font-weight: 600;
            text-decoration: none;
            font-size: 1.08rem;
            border-bottom: 2px solid var(--accent);
            padding-bottom: 2px;
            transition: color 0.2s, border-color 0.2s, letter-spacing 0.2s;
            letter-spacing: 0.5px;
        }
        a:hover {
            color: var(--accent);
            border-color: var(--accent-light);
            letter-spacing: 2px;
        }
        /* Responsive */
        @media (max-width: 900px) {
            table, form table { width: 98%; }
            th, td { padding: 10px 6px; font-size: 0.97rem;}
            h1 { font-size: 1.5rem; }
        }
        @media (max-width: 600px) {
            table, form table { width: 100%; }
            th, td { padding: 7px 2px; font-size: 0.93rem;}
        }
    </style>
    <script>
        // Gold sparkle effect on mouse move
        document.addEventListener('DOMContentLoaded', function() {
            document.body.addEventListener('mousemove', function(e) {
                let sparkle = document.createElement('div');
                sparkle.className = 'sparkle animate__animated animate__fadeIn';
                sparkle.style.left = (e.pageX - 9) + 'px';
                sparkle.style.top = (e.pageY - 9) + 'px';
                document.body.appendChild(sparkle);
                setTimeout(() => sparkle.remove(), 1200);
            });
        });
    </script>
</head></body>
<body>
 <br>
    <a href="user_dashboard.php" style="display:block; margin-left: 20px; text-align:left;">&larr; Back to Dashboard</a>
<h1>Checkout</h1>

<?php if (count($cart_items) == 0): ?>
    <p>Your cart is empty.</p>
    <a href="user_dashboard.php">Back to Dashboard</a>
<?php else: ?>

    <table border="1" cellpadding="10">
        <tr>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Price (Php)</th>
            <th>Subtotal (Php)</th>
        </tr>
        <?php foreach ($cart_items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['itemname']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['price'], 2) ?></td>
                <td><?= number_format($item['subtotal'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <form method="post">
        <table border="1" cellpadding="10">
            <tr><th colspan="2">Order Summary</th></tr>
            <tr><td><strong>Merchandise Subtotal:</strong></td><td>Php <?= number_format($total, 2) ?></td></tr>
            <tr><td><strong>Shipping Fee:</strong></td><td>Php <?= number_format($shipping, 2) ?></td></tr>
            <tr><td><strong>Total Payment:</strong></td><td>Php <?= number_format($total + $shipping, 2) ?></td></tr>
            <tr><td><strong>Full Name:</strong></td><td><?= $user['firstname'] . ' ' . $user['lastname'] ?></td></tr>
            <tr><td><strong>Address:</strong></td><td><?= $user['address'] ?></td></tr>
            <tr><td><strong>Email:</strong></td><td><?= $user['email'] ?></td></tr>
            <tr><td><strong>Mobile Number:</strong></td><td><?= $user['contactnumber'] ?></td></tr>
            <tr><td colspan="2" align="center"><input type="submit" name="place_order" value="Place Order"></td></tr>
        </table>
    </form>

    <?php
    if (isset($_POST['place_order'])) {
    // --- BEGIN: Quantity Check ---
    $quantity_issue = false;
    foreach ($cart_items as $item) {
        $itemid = $item['itemid'];
        $qty = $item['quantity'];
        
        // Get current stock for the item
        $stock_check = mysqli_query($con, "SELECT quantity FROM item WHERE itemid = '$itemid'");
        $stock_row = mysqli_fetch_assoc($stock_check);
        $stock_qty = $stock_row['quantity'];
        
        if ($qty > $stock_qty) {
            $quantity_issue = true;
            $item_name = htmlspecialchars($item['itemname']);
            break; // no need to check further
        }
    }

    if ($quantity_issue) {
        echo "<script>alert('Cannot place order. The quantity for item \"$item_name\" exceeds available stock.'); window.location='checkout.php';</script>";
        exit();
    }
    // --- END: Quantity Check ---
    
    $subtotal = $total;
    $shippingfee = $shipping;
    $totalamount = $subtotal + $shippingfee;
    $ordereddate = date("Y-m-d");
    $deliveryaddress = $user['address'];
    $contactnumber = $user['contactnumber'];
    $status = 'Pending';
    $insert_order = mysqli_query($con, "
        INSERT INTO orderitem (userid, subtotal, shippingfee, totalamount, ordereddate, deliveryaddress, contactnumber, status)
        VALUES ('$userid', '$subtotal', '$shippingfee', '$totalamount', '$ordereddate', '$deliveryaddress', '$contactnumber', '$status')
    ");

    if ($insert_order) {
        $orderid = mysqli_insert_id($con); // Get newly created order ID

        foreach ($cart_items as $item) {
            $itemid = $item['itemid'];
            $qty = $item['quantity'];
            $price = $item['price'];
            $sub = $item['subtotal'];

            // Insert into orderdetails
            mysqli_query($con, "
                INSERT INTO orderdetails (orderid, itemid, quantity, price, subtotal)
                VALUES ('$orderid', '$itemid', '$qty', '$price', '$sub')
            ");

            // Decrease quantity in item table
            mysqli_query($con, "
                UPDATE item SET quantity = quantity - $qty WHERE itemid = '$itemid'
            ");
        }

        // Clear user's cart
        mysqli_query($con, "DELETE FROM transaction WHERE userid = '$userid'");

        echo "<script>alert('Order placed successfully!'); window.location='user_dashboard.php';</script>";
        exit();
    } else {
        echo "<p>Error placing order: " . mysqli_error($con) . "</p>";
    }
}

    ?>
<?php endif; ?>

</body>
</html>
