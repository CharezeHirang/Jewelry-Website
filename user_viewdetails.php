<?php

$con = mysqli_connect("localhost", "root", "", "dbelarewebsite");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['userid'])) {
    echo "<script>alert('Please log in first.'); window.location='login.php';</script>";
    exit;
}

$userid = $_SESSION['userid'];

if (!isset($_GET["item_id"])) {
    echo "Item ID not specified.";
    exit;
}

$itemid = (int)$_GET["item_id"];  
$result = mysqli_query($con, "SELECT item.*, category.categoryname 
    FROM item 
    JOIN category ON item.categoryid = category.categoryid 
    WHERE item.itemid = $itemid");

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Item not found.";
    exit;
}

$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Item Details | E-Lare</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts for a modern look -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'Playfair Display', 'Montserrat', serif;
            background: #fff;
            min-height: 100vh;
            color: #193a6a;
            overflow: unset;
        }
        .card {
            border-radius: 1.5rem;
            overflow: hidden;
            border: 1.5px solid #d4af37;
            box-shadow: 0 8px 32px 0 rgba(25, 58, 106, 0.08);
            background: #fff;
        }
        .card-header {
            background: #193a6a;
            border-bottom: none;
            border-radius: 1.5rem 1.5rem 0 0;
            box-shadow: 0 4px 12px rgba(212,175,55,0.08);
            color: #d4af37 !important;
        }
        .card-footer {
            background: transparent;
            border-top: none;
        }
        .btn-primary {
            background: #d4af37;
            border: none;
            font-weight: 600;
            letter-spacing: 1px;
            transition: background 0.3s;
            color: #193a6a;
        }
        .btn-primary:hover {
            background: #bfa13a;
            color: #fff;
        }
        .badge.bg-success {
            font-size: 1.1em;
            padding: 0.5em 1em;
            border-radius: 1em;
            background: #193a6a !important;
            color: #d4af37 !important;
        }
        .img-fluid {
            box-shadow: 0 6px 24px rgba(25,58,106,0.10);
            border-radius: 1rem;
            background: #faf9f6;
            border: 1.5px solid #d4af37;
        }
        .input-group-text {
            background: #f8f6f0;
            font-weight: 600;
            color: #193a6a;
            border: 1.5px solid #d4af37;
        }
        h1, .h4, strong {
            font-family: 'Playfair Display', serif;
            color: #d4af37;
        }
        p strong {
            color: #193a6a;
        }
        .form-control {
            border: 1.5px solid #d4af37;
            color: #193a6a;
            background: #fff;
        }
        .form-control:focus {
            border-color: #d4af37;
            box-shadow: 0 0 0 0.2rem rgba(212,175,55,0.15);
        }
        @media (max-width: 767px) {
            .col-md-5, .col-md-7 {
                text-align: center;
            }
            .container {
                padding: 0 8px;
            }
        }
    </style>
    <!-- Playfair Display for luxury/jewelry feel -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow">
                    <div class="card-header text-white">
                        <h1 class="h4 mb-0">Item Details</h1>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-5 text-center">
                                <img src="<?php echo $user["image"]; ?>" class="img-fluid rounded border" width="400" alt="Item Image"><br><br>
                            </div>
                            <div class="col-md-7">
                                <p><strong>Item Name:</strong> <?php echo $user["itemname"]; ?></p>
                                <p><strong>Category:</strong> <?php echo $user["categoryname"]; ?></p>
                                <p><strong>Price:</strong> <span class="badge bg-success">Php <?php echo number_format($user["price"], 2); ?></span></p>
                                <p><strong>Quantity Available:</strong> <?php echo (int)$user["quantity"]; ?></p>
                                <p><strong>Description:</strong> <?php echo $user["description"]; ?></p>
                                <form method="POST" class="mt-4">
                                    <input type="hidden" name="item_id" value="<?php echo $user["itemid"]; ?>">
                                    <div class="input-group mb-3" style="max-width: 200px;">
                                        <span class="input-group-text">Qty</span>
                                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo (int)$user["quantity"]; ?>">
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-primary w-100">Add to Cart</button>
                                </form>
                                <?php
                                if (isset($_POST['add_to_cart'])) {
                                    $item_id = (int)$_POST['item_id'];
                                    $quantity = (int)$_POST['quantity'];

                                    $item_res = mysqli_query($con, "SELECT price, quantity FROM item WHERE itemid = $item_id");
                                    if ($item_res && mysqli_num_rows($item_res) > 0) {
                                        $item_data = mysqli_fetch_array($item_res);

                                        if ($quantity > $item_data['quantity']) {
                                            echo "<div class='alert alert-danger mt-3'>Requested quantity exceeds available stock.</div>";
                                        } else {
                                            $price = $item_data['price'];
                                            $new_subtotal = $price * $quantity;

                                            $existing = mysqli_query($con, "SELECT * FROM transaction WHERE itemid = $item_id AND userid = $userid");

                                            if (mysqli_num_rows($existing) > 0) {
                                                $existing_row = mysqli_fetch_array($existing);
                                                $updated_quantity = $existing_row['quantity'] + $quantity;

                                                if ($updated_quantity > $item_data['quantity']) {
                                                    echo "<div class='alert alert-danger mt-3'>Total quantity in cart exceeds available stock.</div>";
                                                } else {
                                                    $updated_subtotal = $updated_quantity * $price;

                                                    $update = mysqli_query($con, "UPDATE transaction 
                                                        SET quantity = '$updated_quantity', subtotal = '$updated_subtotal' 
                                                        WHERE itemid = '$item_id' AND userid = '$userid'");

                                                    if ($update) {
                                                        echo "<script>alert('Cart updated successfully!'); window.location = 'user_dashboard.php';</script>";
                                                        exit;
                                                    } else {
                                                        echo "<div class='alert alert-danger mt-3'>Failed to update cart.</div>";
                                                    }
                                                }
                                            } else {
                                                $insert = mysqli_query($con, "INSERT INTO transaction (userid, itemid, quantity, price, subtotal) 
                                                    VALUES ('$userid', '$item_id', '$quantity', '$price', '$new_subtotal')");

                                                if ($insert) {
                                                    echo "<script>alert('Item added to Cart!'); window.location = 'user_dashboard.php';</script>";
                                                    exit;
                                                } else {
                                                    echo "<div class='alert alert-danger mt-3'>Failed to add item to cart.</div>";
                                                }
                                            }
                                        }
                                    } else {
                                        echo "<div class='alert alert-danger mt-3'>Item not found.</div>";
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <a href="user_dashboard.php">Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
