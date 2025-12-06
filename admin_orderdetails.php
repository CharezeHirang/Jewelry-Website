<?php
$con = mysqli_connect("localhost", "root", "", "dbelarewebsite");
// Handle Approve
if (isset($_POST['approve']) && isset($_POST['approve_orderid'])) {
    $id = $_POST['approve_orderid'];
    mysqli_query($con, "UPDATE orderitem SET status = 'Approved' WHERE orderid = '$id'");
    echo "<script>window.location.href='admin_dashboard.php?pg=admin_orders&view=$id';</script>";
    exit;
}

// Handle Cancel
if (isset($_POST['cancel']) && isset($_POST['cancel_orderid'])) {
    $id = $_POST['cancel_orderid'];
    mysqli_query($con, "UPDATE orderitem SET status = 'Cancelled' WHERE orderid = '$id'");
    echo "<script>window.location.href='admin_dashboard.php?pg=admin_orders&view=$id';</script>";
    exit;
}

// Handle Complete
if (isset($_POST['complete']) && isset($_POST['complete_orderid'])) {
    $id = $_POST['complete_orderid'];
    mysqli_query($con, "UPDATE orderitem SET status = 'Completed' WHERE orderid = '$id'");
    echo "<script>window.location.href='admin_dashboard.php?pg=admin_orders&view=$id';</script>";
    exit;
}



if (isset($_GET['view'])) {
    $orderid = $_GET['view'];

    // Get order info + user info
    $order_query = "SELECT o.*, u.firstname, u.lastname 
                    FROM orderitem o 
                    JOIN user u ON o.userid = u.userid 
                    WHERE o.orderid = '$orderid'";
    $order_result = mysqli_query($con, $order_query);
    $order = mysqli_fetch_array($order_result);

    // Get ordered items
    $items_query = "SELECT oi.*, i.itemname, i.price 
                    FROM orderdetails oi 
                    JOIN item i ON oi.itemid = i.itemid 
                    WHERE oi.orderid = '$orderid'";
    $items_result = mysqli_query($con, $items_query);
    ?>

    <style>
        body {
            background: linear-gradient(135deg, #f8e1e7 0%, #fffbe6 100%);
            font-family: 'Segoe UI', 'Arial', sans-serif;
            color: #3d2c29;
            margin: 0;
            padding: 0;
        }
        .order-container {
            max-width: 700px;
            margin: 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(60, 40, 20, 0.15);
            padding: 40px 36px 30px 36px;
        }
        h2 {
            color: #bfa14a;
            font-family: 'Playfair Display', serif;
            letter-spacing: 1px;
            margin-bottom: 18px;
            text-shadow: 0 2px 8px #f8e1e7;
        }
        h3, h4 {
            color: #7c5e2c;
            font-family: 'Playfair Display', serif;
            margin-top: 24px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 18px;
            background: #fdf6e3;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px #f8e1e7;
        }
        th, td {
            padding: 12px 14px;
            text-align: left;
        }
        th {
            background: #e7d6b7;
            color: #7c5e2c;
            font-weight: 600;
            border-bottom: 2px solid #bfa14a;
        }
        td {
            border-bottom: 1px solid #f0e6d2;
        }
        tr:last-child td {
            border-bottom: none;
        }
        p {
            margin: 8px 0;
            font-size: 1.05em;
        }
        strong {
            color: #bfa14a;
        }
        form {
            display: inline-block;
            margin-right: 10px;
        }
        button {
            background: linear-gradient(90deg, #bfa14a 0%, #e7d6b7 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 22px;
            font-size: 1em;
            font-family: 'Segoe UI', 'Arial', sans-serif;
            font-weight: 600;
            cursor: pointer;
            margin-top: 12px;
            box-shadow: 0 2px 8px #f8e1e7;
            transition: background 0.2s, transform 0.2s;
        }
        button:hover {
            background: linear-gradient(90deg, #a88c3d 0%, #bfa14a 100%);
            transform: translateY(-2px) scale(1.03);
        }
        .status-pending {
            color: #bfa14a;
            font-weight: bold;
        }
        .status-approved {
            color: #4e9a51;
            font-weight: bold;
        }
        .status-cancelled {
            color: #c0392b;
            font-weight: bold;
        }
        .status-completed {
            color: #2980b9;
            font-weight: bold;
        }
        @media (max-width: 800px) {
            .order-container {
                padding: 18px 6vw 18px 6vw;
            }
            table, th, td {
                font-size: 0.98em;
            }
        }
    </style>

    <div class="order-container">
    <h2>Order Details - #<?= $order['orderid'] ?></h2>

    <h3>Client: <?= $order['firstname'] . ' ' . $order['lastname'] ?></h3>
    <p><strong>Order Date:</strong> <?= $order['ordereddate'] ?></p>
    <p><strong>Delivery Address:</strong> <?= $order['deliveryaddress'] ?></p>
    <p><strong>Contact Number:</strong> <?= $order['contactnumber'] ?></p>
    <p>
        <strong>Status:</strong>
        <?php
            $status = strtolower($order['status']);
            $status_class = "status-$status";
        ?>
        <span class="<?= $status_class ?>"><?= $order['status'] ?></span>
    </p>

    <h3>Items:</h3>
    <table>
        <thead>
            <tr>
                <th>Item Name</th>
                <th>Price (₱)</th>
                <th>Quantity</th>
                <th>Subtotal (₱)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            while ($item = mysqli_fetch_array($items_result)) {
                $subtotal = $item['price'] * $item['quantity'];
                ?>
                <tr>
                    <td><?= $item['itemname'] ?></td>
                    <td><?= number_format($item['price'], 2) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($subtotal, 2) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <h4 style="margin-top:20px;">Summary</h4>
    <p><strong>Subtotal:</strong> ₱<?= number_format($order['subtotal'], 2) ?></p>
    <p><strong>Shipping Fee:</strong> ₱<?= number_format($order['shippingfee'], 2) ?></p>
    <p><strong>Total Amount:</strong> ₱<?= number_format($order['totalamount'], 2) ?></p>

    <?php if ($order['status'] == 'Pending') { ?>
        <form action="admin_dashboard.php?pg=admin_orders&view=<?= $orderid ?>" method="post">
            <input type="hidden" name="approve_orderid" value="<?= $orderid ?>">
            <button type="submit" name="approve" onclick="return confirm('Approve this order?');">
                Approve Transaction
            </button>
        </form>
    <?php } ?>

    <?php if ($order['status'] == 'Pending' || $order['status'] == 'Approved') { ?>
        <form action="admin_orders.php?view=<?= $orderid ?>" method="post">
            <input type="hidden" name="cancel_orderid" value="<?= $orderid ?>">
            <button type="submit" name="cancel" onclick="return confirm('Cancel this order?');">
                Cancel Transaction
            </button>
        </form>
    <?php } ?>

    <?php if ($order['status'] == 'Approved') { ?>
        <form action="admin_orders.php?view=<?= $orderid ?>" method="post">
            <input type="hidden" name="complete_orderid" value="<?= $orderid ?>">
            <button type="submit" name="complete" onclick="return confirm('Mark as completed?');">
                Complete Transaction
            </button>
        </form>
    <?php } ?>
    <form action="admin_dashboard.php" method="get" style="margin-top:20px;">
        <input type="hidden" name="pg" value="admin_orders">
        <button type="submit">Back to Orders</button>
    </form>
    </div>
<?php
} else {
    echo "<p>No order selected.</p>";
}
?>
