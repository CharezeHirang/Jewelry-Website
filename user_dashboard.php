<!DOCTYPE html>
<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "dbelarewebsite");
$pg = isset($_GET["pg"]) ? $_GET["pg"] : "main";

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background: #fff;
            min-height: 100vh;
            color: #002657;
            overflow: unset;
        }

        .navbar-luxury {
            background: #002657;
            border-bottom: 3px solid #d4af37;
            box-shadow: 0 4px 16px 0 rgba(212, 175, 55, 0.08);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #d4af37 !important;
            letter-spacing: 2px;
        }

        .category-nav {
            display: flex;
            gap: 18px;
            justify-content: center;
            margin: 32px 0 0 0;
        }
        .category-nav .btn-category {
            background: #fff;
            color: #002657;
            border: 1.5px solid #d4af37;
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 26px;
            font-size: 1.08rem;
            transition: background 0.15s, color 0.15s, border 0.15s;
        }
        .category-nav .btn-category.active,
        .category-nav .btn-category:hover {
            background: #d4af37;
            color: #fff;
            border-color: #bfa13a;
        }

        .sidebar {
            background: #002657;
            min-height: 100vh;
            padding-top: 40px;
            border-right: 2px solid #d4af37;
            position: static !important;
        }

        .sidebar .nav-link {
            color: #fff;
            border-left: 4px solid transparent;
            border-radius: 0 20px 20px 0;
            padding: 12px 20px;
            margin-bottom: 8px;
            font-weight: 500;
            transition: all 0.2s;
            font-size: 1.08rem;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background: #193a6a;
            color: #d4af37;
            border-left: 4px solid #d4af37;
        }

        .sidebar .nav-heading {
            color: #d4af37;
            font-family: 'Playfair Display', serif;
            margin-bottom: 15px;
            margin-top: 30px;
            font-size: 1.1rem;
            letter-spacing: 1px;
        }

        .content {
            background: rgba(0, 38, 87, 0.03);
            border-radius: 16px;
            margin: 40px 0 0 0;
            padding: 40px;
            min-height: 80vh;
            box-shadow: 0 8px 32px 0 rgba(38, 36, 109, 0.08);
        }

        .category-title {
            font-family: 'Playfair Display', serif;
            color: #d4af37;
            font-size: 2rem;
            margin-bottom: 20px;
            text-align: left;
            border-left: 6px solid #d4af37;
            padding-left: 16px;
        }
        .product-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 32px;
            justify-content: flex-start;
            margin-top: 30px;
        }

        .product {
            background: #fff;
            border: 1.5px solid #d4af37;
            border-radius: 18px;
            padding: 24px 18px 18px 18px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(212, 175, 55, 0.10);
            transition: transform 0.18s, box-shadow 0.18s;
            width: 270px;
            min-width: 220px;
            max-width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .product:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 12px 36px rgba(212, 175, 55, 0.18);
            border-color: #bfa13a;
        }

        .product img {
            width: 100%;
            max-width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 14px;
            border: 1px solid #eee;
            background: #faf9f6;
        }

        .product h3 {
            margin-top: 6px;
            margin-bottom: 8px;
            font-family: 'Playfair Display', serif;
            color: #002657;
            font-size: 1.18rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .product .price {
            color: #d4af37;
            font-weight: bold;
            font-size: 1.08rem;
            margin-bottom: 6px;
        }

        .product a {
            color: #002657;
            text-decoration: none;
            font-weight: 600;
            margin-top: 10px;
            border: 1px solid #d4af37;
            border-radius: 8px;
            padding: 6px 18px;
            background: #f8f6f0;
            transition: background 0.15s, color 0.15s;
            display: inline-block;
        }

        .product a:hover {
            background: #d4af37;
            color: #fff;
            text-decoration: none;
        }

        .product span[style*="color: red"] {
            margin-top: 8px;
            display: block;
            font-size: 1.01rem;
        }

        @media (max-width: 991px) {
            .product-grid {
            gap: 18px;
            justify-content: center;
            }
            .product {
            width: 90vw;
            max-width: 340px;
            padding: 18px 8px;
            }
            .product img {
            max-width: 140px;
            height: 140px;
            }
            .category-nav {
                flex-wrap: wrap;
                gap: 10px;
            }
        }

        .footer-luxury {
            background: #002657;
            color: #d4af37;
            text-align: center;
            padding: 18px 0 10px 0;
            font-family: 'Montserrat', Arial, sans-serif;
            border-top: 2px solid #d4af37;
            letter-spacing: 1px;
        }

        @media (max-width: 991px) {
            .sidebar {
                min-height: auto;
                padding-top: 20px;
            }

            .content {
                margin: 20px 0;
                padding: 20px;
            }

            .product img {
                height: 160px;
            }

            .category-title {
                font-size: 1.3rem;
                padding-left: 8px;
            }
        }
    </style>
    <?php
    // Define categories you want to show in the nav
    $categories = [
        'All' => '',
        'Ring' => 'Ring',
        'Necklace' => 'Necklace',
        'Brooch' => 'Brooch',
        'Earrings' => 'Earrings',
        'Bracelet' => 'Bracelet'
    ];
    $selected_category = isset($_GET['category']) ? $_GET['category'] : '';
    ?>
    </head>

    <body>
        <nav class="navbar navbar-expand-lg navbar-luxury">
            <div class="container-fluid">
                <a class="navbar-brand d-flex align-items-center" href="user_dashboard.php">
                    <img src="image/img_emblem.png" alt="Elare Logo" style="height:40px; margin-right:12px;">
                    Elare
                </a>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row">
                <nav class="col-md-2 d-none d-md-block sidebar">
                    <div>
                        <div class="nav-heading">CORE</div>
                        <a href="user_dashboard.php?pg=user_dashboard" class="nav-link <?= ($pg == 'user_dashboard' || $pg == 'main') ? 'active' : '' ?>">
                            <i class="bi bi-speedometer2"></i> Product
                        </a>
                        <div class="nav-heading">TRANSACTIONS</div>
                        <a href="user_dashboard.php?pg=user_about" class="nav-link <?= $pg == 'user_about' ? 'active' : '' ?>">
                            <i class="bi bi-bag-check"></i> About Us
                        </a>
                        <div class="nav-heading">MANAGEMENT</div>
                        <a href="user_dashboard.php?pg=user_account" class="nav-link <?= $pg == 'user_account' ? 'active' : '' ?>">
                            <i class="bi bi-tags"></i> Account
                        </a>
                        <a href="user_dashboard.php?pg=user_cart" class="nav-link <?= $pg == 'user_cart' ? 'active' : '' ?>">
                            <i class="bi bi-box-seam"></i> Cart
                        </a>
                        <div class="nav-heading">SESSION</div>
                        <a href="index.php" class="nav-link">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </div>
                </nav>

                <main class="col-md-9 ms-sm-auto col-lg-10 offset-md-2 content">
                    <?php if ($pg == "main" || $pg == "user_dashboard"): ?>
                        <div style="display:flex; flex-direction:column; align-items:center;">
                            <h2 style="font-family:'Playfair Display',serif; color:#d4af37; text-align:center; font-size:53px;">
                                <i class="bi bi-gem"></i> Welcome to the User Dashboard
                            </h2>
                            <h2>Our Exquisite Collection</h2>
                            <nav class="category-nav">
                                <?php foreach ($categories as $label => $cat): ?>
                                    <a href="user_dashboard.php?pg=user_dashboard<?= $cat ? '&category=' . urlencode($cat) : '' ?>" class="btn btn-category<?= ($selected_category == $cat || ($label == 'All' && $selected_category == '')) ? ' active' : '' ?>">
                                        <?= htmlspecialchars($label) ?>
                                    </a>
                                <?php endforeach; ?>
                            </nav>
                            <div class="product-grid">
                                <?php
                                // Build query based on selected category
                                if ($selected_category && in_array($selected_category, $categories)) {
                                    $stmt = mysqli_prepare($con, "SELECT item.* FROM item INNER JOIN category ON item.categoryid = category.categoryid WHERE category.categoryname = ?");
                                    mysqli_stmt_bind_param($stmt, "s", $selected_category);
                                    mysqli_stmt_execute($stmt);
                                    $items_result = mysqli_stmt_get_result($stmt);
                                } else {
                                    $items_result = mysqli_query($con, "SELECT * FROM item");
                                }

                                if (mysqli_num_rows($items_result) > 0) {
                                    while ($row = mysqli_fetch_assoc($items_result)) {
                                        ?>
                                        <div class="product">
                                            <img src="<?php echo $row['image'] ?: 'images/default.jpg'; ?>" alt="<?php echo $row['itemname'] ?: 'Product Image'; ?>">
                                            <h3><?php echo $row['itemname']; ?></h3>
                                            <p class="price">Php <?php echo $row['price']; ?></p>
                                            <?php if ($row['quantity'] == 0): ?>
                                                <span style="color: red; font-weight: bold;">Sold Out</span>
                                            <?php else: ?>
                                                <p>Quantity: <?php echo $row['quantity']; ?></p>
                                            <?php endif; ?>
                                            <br>
                                            <a href="user_dashboard.php?pg=user_viewdetails&item_id=<?php echo $row['itemid']; ?>">View Details</a>
                                        </div>
                                        <?php
                                    }
                                } else {
                                    echo "<p>No items found.</p>";
                                }
                                ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php
                        if ($pg == "user_about") {
                            include("user_about.php");
                        }
                        if ($pg == "user_account") {
                            include("user_account.php");
                        }
                        if ($pg == "user_cart") {
                            include("user_cart.php");
                        }
                        if ($pg == "user_viewdetails") {
                            include("user_viewdetails.php");
                        }
                        if ($pg == "user_checkout") {
                            include("user_checkout.php");
                        }
                        if ($pg == "user_logout") {
                            include("user_logout.php");
                        }
                        ?>
                    <?php endif; ?>
                </main>
            </div>
        </div>

        <footer class="footer-luxury">
            &copy; <?= date('Y') ?> Elare Luxury Jewelry. All rights reserved.
        </footer>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>

</html>
