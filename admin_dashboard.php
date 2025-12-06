<!DOCTYPE html>
<?php
    $pg = isset($_GET["pg"]) ? $_GET["pg"]: "main";
    
$con = mysqli_connect("localhost", "root", "", "dbelarewebsite");
    $ordersQuery = mysqli_query($con, "SELECT COUNT(*) AS total FROM orderitem WHERE status = 'Pending' OR status = 'Approved'");
$ordersCount = mysqli_fetch_array($ordersQuery)['total'];

// Count categories
$categoryQuery = mysqli_query($con, "SELECT COUNT(*) AS total FROM category");
$categoryCount = mysqli_fetch_array($categoryQuery)['total'];

// Count items
$itemQuery = mysqli_query($con, "SELECT COUNT(*) AS total FROM item");
$itemCount = mysqli_fetch_array($itemQuery)['total'];
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Account</title>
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
            box-shadow: 0 4px 16px 0 rgba(212,175,55,0.08);
        }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #d4af37 !important;
            letter-spacing: 2px;
        }
        .sidebar {
            background: #002657;
            min-height: 100vh;
            padding-top: 40px;
            border-right: 2px solid #d4af37;
            /* Remove position-fixed to make sidebar static */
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
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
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
            background: rgba(0,38,87,0.03);
            border-radius: 16px;
            margin: 40px 0 0 0;
            padding: 40px 40px 40px 40px;
            min-height: 80vh;
            box-shadow: 0 8px 32px 0 rgba(38,36,109,0.08);
        }
        .card-container {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 30px;
        }
        .luxury-card {
            background: #fff;
            border: 1px solid #d4af37;
            border-radius: 18px;
            padding: 30px 20px;
            width: 220px;
            text-align: center;
            cursor: pointer;
            color: #002657;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 16px 0 rgba(212,175,55,0.08);
            position: relative;
            overflow: hidden;
        }
        .luxury-card:hover {
            background: #f5f7fa;
            color: #d4af37;
            transform: translateY(-6px) scale(1.04);
            box-shadow: 0 8px 32px 0 rgba(212,175,55,0.15);
        }
        .luxury-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: #d4af37;
        }
        .luxury-card p {
            font-size: 1rem;
            color: #002657;
        }
        .luxury-card .bi {
            font-size: 2.5rem;
            color: #d4af37;
            margin-bottom: 10px;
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
                margin: 20px 0 0 0;
                padding: 20px;
            }
            .card-container {
                flex-direction: column;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Luxury Navbar -->
    <nav class="navbar navbar-expand-lg navbar-luxury">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="admin_dashboard.php">
                <img src="image/img_emblem.png" alt="Elare Logo" style="height:40px; margin-right:12px;">
                <i class=></i>Elare Admin
            </a>
        </div>
    </nav>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar position-fixed">
                <div>
                    <div class="nav-heading">CORE</div>
                    <a href="admin_dashboard.php?pg=admin_dashboard" class="nav-link <?= ($pg == 'admin_dashboard' || $pg == 'main') ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <div class="nav-heading">TRANSACTIONS</div>
                    <a href="admin_dashboard.php?pg=admin_orders" class="nav-link <?= $pg == 'admin_orders' ? 'active' : '' ?>">
                        <i class="bi bi-bag-check"></i> Orders
                    </a>
                    <div class="nav-heading">MANAGEMENT</div>
                    <a href="admin_dashboard.php?pg=admin_category" class="nav-link <?= $pg == 'admin_category' ? 'active' : '' ?>">
                        <i class="bi bi-tags"></i> Categories
                    </a>
                    <a href="admin_dashboard.php?pg=admin_item" class="nav-link <?= $pg == 'admin_item' ? 'active' : '' ?>">
                        <i class="bi bi-box-seam"></i> Items
                    </a>
                    <a href="admin_dashboard.php?pg=admin_account" class="nav-link <?= $pg == 'admin_account' ? 'active' : '' ?>">
                        <i class="bi bi-person-circle"></i> Account
                    </a>
                    <div class="nav-heading">SESSION</div>
                    <a href="index.php" class="nav-link">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </nav>
            <main class="col-md-9 ms-sm-auto col-lg-10 offset-md-2 content">
                <style>
                    .card-container {
                        display: flex;
                        flex-wrap: wrap;
                        justify-content: center;
                        gap: 60px 80px;
                        margin-top: 60px;
                    }
                    .luxury-card {
                        width: 420px;
                        min-height: 320px;
                        padding: 64px 36px;
                        font-size: 1.35rem;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                    }
                    .luxury-card .bi {
                        font-size: 5rem;
                        margin-bottom: 28px;
                    }
                    @media (max-width: 991px) {
                        .card-container {
                            flex-direction: column;
                            gap: 30px;
                            align-items: center;
                        }
                        .luxury-card {
                            width: 100%;
                            min-height: 180px;
                            padding: 32px 16px;
                        }
                    }
                </style>
                    <?php if ($pg == "main" || $pg == "admin_dashboard"): ?>
                        <div style="display:flex; flex-direction:column; align-items:center;">
                            <h2 style="font-family:'Playfair Display',serif; color:#d4af37; text-align:center; font-size:53px;">
                                <i class="bi bi-gem"></i> Welcome to the Admin Dashboard
                            </h2>
                            <p style="font-size:1.1rem; text-align:center;">Select an option from the sidebar to manage your luxury jewelry business.</p>
                            <div class="card-container">
                                <div style="display:flex; flex-direction:column; gap:60px;">
                                    <div style="display:flex; gap:80px; justify-content:center;">
                                        <div class="luxury-card" onclick="window.location.href='admin_dashboard.php?pg=admin_orders'">
                                            <i class="bi bi-bag-check"></i>
                                            <h3>Orders</h3>
                                            <p>View and manage orders</p>
                                            <span style="color:#888; font-size:0.9rem;">Total: <?= $ordersCount ?> Pending</span>

                                        </div>
                                        <div class="luxury-card" onclick="window.location.href='admin_dashboard.php?pg=admin_category'">
                                            <i class="bi bi-tags"></i>
                                            <h3>Categories</h3>
                                            <p>View and manage categories</p>
                                            <span style="color:#888; font-size:0.9rem;">Total: <?= $categoryCount ?> Categories</span>

                                        </div>
                                    </div>
                                    <div style="display:flex; gap:80px; justify-content:center;">
                                        <div class="luxury-card" onclick="window.location.href='admin_dashboard.php?pg=admin_item'">
                                            <i class="bi bi-box-seam"></i>
                                            <h3>Items</h3>
                                            <p>View and manage items</p>
                                            <span style="color:#888; font-size:0.9rem;">Total: <?= $itemCount ?> Items</span>

                                        </div>
                                        <div class="luxury-card" onclick="window.location.href='admin_dashboard.php?pg=admin_account'">
                                            <i class="bi bi-person-circle"></i>
                                            <h3>Account</h3>
                                            <p>Manage your account</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php
                            if($pg=="admin_orders"){ include("admin_orders.php"); }
                            if($pg=="admin_category"){ include("admin_category.php"); }
                            if($pg=="admin_item"){ include("admin_item.php"); }
                            if($pg=="admin_account"){ include("admin_account.php"); }
                            if($pg=="admin_editcategory"){ include("admin_editcategory.php"); }
                            if($pg=="admin_edititem"){ include("admin_edititem.php"); }
                            if($pg=="admin_orderdetails"){ include("admin_orderdetails.php"); }

                            if($pg=="admin_logout"){ include("admin_logout.php"); }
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
