<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "dbelarewebsite");

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit;
}

$userid = $_SESSION['userid'];

if (!isset($_GET['orderid'])) {
    echo "No order ID specified.";
    exit;
}

$orderid = intval($_GET['orderid']);

// Get transaction info for this user and orderid
$query = mysqli_query($con, "SELECT t.*, u.firstname, u.lastname 
    FROM orderitem t
    JOIN user u ON t.userid = u.userid
    WHERE t.orderid = $orderid AND t.userid = $userid");

if (mysqli_num_rows($query) == 0) {
    echo "Transaction not found or you do not have permission to view it.";
    exit;
}

$transaction = mysqli_fetch_array($query);

// Get order details (items)
$orderDetailsQuery = mysqli_query($con, "SELECT od.*, i.itemname 
    FROM orderdetails od
    JOIN item i ON od.itemid = i.itemid
    WHERE od.orderid = $orderid");

$total = 0;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Details - Order #<?php echo $orderid; ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@700&display=swap');

        body {
            background: linear-gradient(135deg, #f9f6f2 0%, #f3e6d7 100%);
            font-family: 'Montserrat', Arial, sans-serif;
            color: #3d2c19;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 850px;
            margin: 48px auto 32px auto;
            background: rgba(255,255,255,0.98);
            border-radius: 22px;
            box-shadow: 0 8px 36px 0 rgba(180,156,102,0.13);
            padding: 48px 40px 40px 40px;
            text-align: center;
            border: 2px solid #e9d7b8;
        }
        h2, h3 {
            font-family: 'Playfair Display', serif;
            color: #bfa046;
            letter-spacing: 1px;
            margin-bottom: 12px;
            animation: fadeInDown 1s;
            text-shadow: 0 2px 8px #f7e9c6;
        }
        h2 {
            font-size: 2.7em;
            margin-top: 0;
        }
        h3 {
            font-size: 1.7em;
            margin-top: 36px;
            margin-bottom: 18px;
        }
        .client-info-block {
            display: inline-block;
            background: #f9f6f2;
            border-radius: 16px;
            box-shadow: 0 2px 12px 0 rgba(191,164,109,0.11);
            padding: 32px 38px 24px 38px;
            margin-bottom: 24px;
            margin-top: 10px;
            text-align: center;
            font-size: 1.25em;
            border: 1.5px solid #e9d7b8;
        }
        .client-info-block p {
            margin: 16px 0;
            font-size: 1.18em;
            font-weight: 600;
            color: #4d3a1e;
        }
        .client-info-block b {
            color: #bfa046;
            font-size: 1.08em;
        }
        table {
            width: 100%;
            margin: 36px 0 0 0;
            border-collapse: separate;
            border-spacing: 0;
            background: rgba(255,255,255,0.97);
            border-radius: 18px;
            box-shadow: 0 6px 32px 0 rgba(191,164,109,0.10);
            overflow: hidden;
            animation: fadeInUp 1.2s;
            font-size: 1.18em;
            border: 1.5px solid #e9d7b8;
        }
        th, td {
            padding: 18px 22px;
            border-bottom: 1px solid #f3e6d7;
            text-align: center;
        }
        th {
            background: linear-gradient(90deg, #fffbe6 60%, #f3e6d7 100%);
            color: #bfa046;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.18em;
            border-bottom: 2px solid #bfa04633;
            letter-spacing: 0.5px;
        }
        tr:last-child td {
            border-bottom: none;
        }
        td b {
            color: #bfa046;
        }
        .btn-cancel {
            background: linear-gradient(90deg, #bfa046 0%, #e9d7b8 100%);
            color: #fff;
            padding: 16px 44px;
            border: none;
            border-radius: 30px;
            font-family: 'Montserrat', sans-serif;
            font-size: 1.25em;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: 0 2px 12px 0 rgba(191,164,109,0.13);
            transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
            margin-top: 28px;
            animation: fadeIn 1.3s;
            display: block;
            margin-left: auto;
            margin-right: auto;
            border: 1.5px solid #bfa046;
        }
        .btn-cancel:hover {
            background: linear-gradient(90deg, #e9d7b8 0%, #bfa046 100%);
            color: #bfa046;
            border: 1.5px solid #bfa046;
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 6px 24px 0 rgba(191,164,109,0.18);
        }
        a {
            color: #bfa046;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.18em;
            transition: color 0.2s;
            display: inline-block;
            margin-top: 32px;
        }
        a:hover {
            color: #8c7a3a;
            text-decoration: underline;
        }
        /* Animations */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px);}
            to { opacity: 1; transform: translateY(0);}
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px);}
            to { opacity: 1; transform: translateY(0);}
        }
        @keyframes fadeIn {
            from { opacity: 0;}
            to { opacity: 1;}
        }
        hr {
            border: none;
            border-top: 2px solid #bfa04644;
            width: 60%;
            margin: 24px auto;
        }
        @media (max-width: 700px) {
            .container {
                padding: 12px 2vw 18px 2vw;
                max-width: 99vw;
            }
            table, th, td { font-size: 1em; }
            h2 { font-size: 1.4em; }
            h3 { font-size: 1.1em; }
            th, td { padding: 10px 6px; }
            .client-info-block {
                padding: 16px 4vw 12px 4vw;
                font-size: 1em;
            }
        }
        body, .container, table, th, td, p {
            box-sizing: border-box;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Transaction Details — Order #<?php echo $orderid; ?></h2>
    <h3>Client Info</h3>
    <div class="client-info-block" style="padding:0;">
        <table style="width:100%; border:none; background:transparent; box-shadow:none; font-size:1.13em;">
            <tr>
                <td style="text-align:left; font-weight:bold; color:#bfa046; width:38%;">Name:</td>
                <td style="text-align:left;"><?php echo htmlspecialchars($transaction['firstname']." ".$transaction['lastname']); ?></td>
            </tr>
            <tr>
                <td style="text-align:left; font-weight:bold; color:#bfa046;">Delivery Address:</td>
                <td style="text-align:left;"><?php echo htmlspecialchars($transaction['deliveryaddress']); ?></td>
            </tr>
            <tr>
                <td style="text-align:left; font-weight:bold; color:#bfa046;">Contact Number:</td>
                <td style="text-align:left;"><?php echo htmlspecialchars($transaction['contactnumber']); ?></td>
            </tr>
            <tr>
                <td style="text-align:left; font-weight:bold; color:#bfa046;">Order Date:</td>
                <td style="text-align:left;"><?php echo htmlspecialchars($transaction['ordereddate']); ?></td>
            </tr>
            <tr>
                <td style="text-align:left; font-weight:bold; color:#bfa046;">Status:</td>
                <td style="text-align:left;"><?php echo htmlspecialchars($transaction['status']); ?></td>
            </tr>
        </table>
    </div>

    <h3>Order Items</h3>
    <table>
        <tr>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Price (₱)</th>
            <th>Subtotal (₱)</th>
        </tr>
        <?php while($item = mysqli_fetch_array($orderDetailsQuery)) {
            $total += $item['subtotal'];
        ?>
        <tr>
            <td><?php echo $item['itemname']; ?></td>
            <td><?php echo $item['quantity']; ?></td>
            <td><?php echo number_format($item['price'], 2); ?></td>
            <td><?php echo number_format($item['subtotal'], 2); ?></td>
        </tr>
        <?php } ?>
        <tr>
            <td colspan="3" style="text-align:right;"><b>Total Amount:</b></td>
            <td><b>₱<?php echo number_format($total, 2); ?></b></td>
        </tr>
    </table>

    <?php 
    // Show Cancel button only if status is Pending or Approved
    $status = strtolower($transaction['status']);
    if ($status == 'pending' || $status == 'approved') { 
    ?>
    <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this transaction?');" style="margin-top:20px;">
        <input type="hidden" name="cancel_orderid" value="<?php echo $orderid; ?>">
        <button type="submit" name="cancel" class="btn-cancel">Cancel Transaction</button>
    </form>
    <?php } ?>

    <p><a href="user_dashboard.php?pg=user_account">Back to Account</a></p>
</div>
<?php
// Handle cancel form submission
if (isset($_POST['cancel'])) {
    $cancel_orderid = intval($_POST['cancel_orderid']);
    
    // Check again if this order belongs to user and is cancelable
    $checkQuery = mysqli_query($con, "SELECT status FROM orderitem WHERE orderid = $cancel_orderid AND userid = $userid");
    
    if (mysqli_num_rows($checkQuery) > 0) {
        $row = mysqli_fetch_array($checkQuery);
        $currStatus = strtolower($row['status']);
        if ($currStatus == 'pending' || $currStatus == 'approved') {
            mysqli_query($con, "UPDATE orderitem SET status = 'Cancelled' WHERE orderid = $cancel_orderid");
            echo "<script>alert('Transaction cancelled successfully.'); window.location='transaction_view.php?orderid=$cancel_orderid';</script>";
            exit;
        } else {
            echo "<script>alert('This transaction cannot be cancelled.');</script>";
        }
    } else {
        echo "<script>alert('Transaction not found.');</script>";
    }
}
?>
</body>
</html>
