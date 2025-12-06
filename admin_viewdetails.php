<?php 
$con = mysqli_connect("localhost", "root", "", "dbelarewebsite"); 

session_start();

$user_id = 1; 

$item_id = isset($_GET['item_id']) ? $_GET['item_id'] : 0;

$item_details = null;
if ($item_id > 0) {
    $item_sql = "SELECT * FROM item WHERE itemid = '$item_id'";
    $item_result = mysqli_query($con, $item_sql);
    $item_details = mysqli_fetch_assoc($item_result);
}

if (isset($_POST['add_to_cart'])) {
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'];
    $check_cart_sql = "SELECT * FROM cart WHERE userid = $user_id AND itemid = $item_id";
    $check_cart_result = mysqli_query($con, $check_cart_sql);

    if (mysqli_num_rows($check_cart_result) > 0) {
        $row = mysqli_fetch_assoc($check_cart_result);
        $new_quantity = $row['quantity'] + $quantity;
        $update_cart_sql = "UPDATE cart SET quantity = '$new_quantity' WHERE cartid = '$row[cartid]'";
        mysqli_query($con, $update_cart_sql);
    } else {
        $insert_cart_sql = "INSERT INTO cart (userid, itemid, quantity) VALUES ('$user_id', '$item_id', '$quantity')";
        mysqli_query($con, $insert_cart_sql);
    }echo "<script>alert('Item added to cart!'); window.location = 'user_dashboard.php';</script>";


    exit();
}

?>

<html>
<head>
    <title><?php echo $item_details ? $item_details['itemname'] : 'Item Not Found'; ?></title>
    <style>
        .container {
            display: flex;
            margin-top: 20px;
        }
        .item-image {
            flex: 1;
            margin-right: 20px;
        }
        .item-details {
            flex: 2;
        }
        .item-details h2 {
            margin-top: 0;
        }
        .item-details p strong {
            display: inline-block;
            width: 100px;
        }
    </style>
</head>
<body>

    <?php if ($item_details): ?>
        <h1><?php echo $item_details['itemname']; ?></h1>
        <div class="container">
            <div class="item-image">
                <img src="<?php echo $item_details['image']; ?>" alt="<?php echo $item_details['itemname']; ?>" width="300">
            </div>
            <div class="item-details">
                <p><strong>Category:</strong> <?php // You would fetch category name here if you have a category table ?></p>
                <p><strong>Price:</strong> Php <?php echo number_format($item_details['price'], 2); ?></p>
                <p><strong>Quantity:</strong> <?php echo $item_details['quantity']; ?></p>
                <p><strong>Description:</strong> <?php echo $item_details['description']; ?></p>

                <form method="post" action="user_viewdetails.php?item_id=<?php echo $item_id; ?>">
                    <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
                    <input type="number" name="quantity" value="1" min="1">
                    <button type="submit" name="add_to_cart">Add to Cart</button>

                </form>

                <button onclick="window.location.href='user_dashboard.php'">Back to Shop</button>
            </div>
        </div>
    <?php else: ?>
        <h1>Item Not Found</h1>
        <p>The requested item could not be found.</p>
        <button onclick="window.location.href='user_dashboard.php'">Back to Shop</button>
    <?php endif; ?>

</body>
</html> 