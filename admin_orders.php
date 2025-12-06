<?php

$con = mysqli_connect("localhost", "root", "", "dbelarewebsite");
if (isset($_GET['view'])) {
    include("admin_orderdetails.php");
    return;
}

// LIST OF TRANSACTIONS
$query = "SELECT o.*, u.firstname, u.lastname 
          FROM orderitem o 
          JOIN user u ON o.userid = u.userid 
          ORDER BY o.ordereddate DESC";
$result = mysqli_query($con, $query);
?>

<!-- Add styles for centering and design -->
<style>
    body {
        background: #f4f6f8;
        font-family: 'Segoe UI', Arial, sans-serif;
    }
    .center-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 90vh;
    }
    .styled-table {
        border-collapse: collapse;
        margin: 0 auto;
        font-size: 1rem;
        min-width: 900px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
    }
    .styled-table thead tr {
        background-color: #7c5e2c;
        color: #fff;
        text-align: center;
        font-weight: bold;
    }
    .styled-table th, .styled-table td {
        padding: 14px 18px;
        text-align: center;
    }
    .styled-table tbody tr {
        border-bottom: 1px solid #e3e3e3;
        transition: background 0.2s;
    }
    .styled-table tbody tr:hover {
        background-color: #f1f7ff;
    }
    .styled-table a {
        color: #007bff;
        text-decoration: none;
        font-weight: 500;
        border: 1px solid #007bff;
        padding: 6px 12px;
        border-radius: 5px;
        transition: background 0.2s, color 0.2s;
    }
    .styled-table a:hover {
        background: #007bff;
        color: #fff;
    }
    h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #333;
        letter-spacing: 1px;
    }
</style>

<div class="center-container">
    <div>
        <h2>All Transactions</h2>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Client Name</th>
                    <th>Total Amount</th>
                    <th>Delivery Address</th>
                    <th>Contact Number</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_array($result)) { ?>
                    <tr>
                        <td><?= $row['orderid'] ?></td>
                        <td><?= $row['firstname'] . ' ' . $row['lastname'] ?></td>
                        <td>₱<?= number_format($row['totalamount'], 2) ?></td>
                        <td><?= $row['deliveryaddress'] ?></td>
                        <td><?= $row['contactnumber'] ?></td>
                        <td><?= $row['ordereddate'] ?></td>
                        <td><?= $row['status'] ?></td>
                        <td><a href="?pg=admin_orders&view=<?= $row['orderid'] ?>">View Details</a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
