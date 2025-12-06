       <?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

        $con = mysqli_connect("localhost", "root", "", "dbelarewebsite");

    $userid = $_SESSION['userid'];
        $email = $_SESSION['email']; 
        $q = mysqli_query($con, "SELECT * FROM user WHERE email = '".mysqli_real_escape_string($con, $email)."'");
        $r = mysqli_fetch_array($q);
        ?> 

        <!DOCTYPE html>
        <html lang="en">
        <head>
        <meta charset="UTF-8">
        <title>Manage Your Account</title>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;600&display=swap');

            body {
                background: linear-gradient(135deg, #f8f6f0 0%, #e8e0d6 100%);
                font-family: 'Montserrat', Arial, sans-serif;
                color: #3a2c1a;
                margin: 0;
                padding: 0;
            }

            .account-card {
                display: flex;
                max-width: 900px;
                margin: 50px auto 30px auto;
                background: rgba(255,255,255,0.98);
                border-radius: 24px;
                box-shadow: 0 8px 32px 0 rgba(60, 40, 20, 0.18);
                overflow: hidden;
                animation: fadeInCard 1.2s cubic-bezier(.77,0,.18,1) both;
            }

            @keyframes fadeInCard {
                0% { opacity: 0; transform: translateY(40px) scale(0.98);}
                100% { opacity: 1; transform: translateY(0) scale(1);}
            }

            .left-side {
                background: linear-gradient(135deg, #e7cba9 0%, #bfa77a 100%);
                color: #fff;
                flex: 0 0 280px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 40px 20px;
                border-right: 1px solid #e6d7c3;
                position: relative;
            }

            .left-side img {
                width: 90px;
                height: 90px;
                border-radius: 50%;
                border: 4px solid #fffbe6;
                margin-bottom: 18px;
                box-shadow: 0 4px 16px 0 rgba(191,167,122,0.18);
                background: #fffbe6;
                animation: logoPop 1.2s cubic-bezier(.77,0,.18,1);
            }

            @keyframes logoPop {
                0% { transform: scale(0.7) rotate(-10deg);}
                80% { transform: scale(1.1) rotate(2deg);}
                100% { transform: scale(1) rotate(0);}
            }

            .left-side h3 {
                font-family: 'Playfair Display', serif;
                font-size: 1.6em;
                margin: 0 0 10px 0;
                letter-spacing: 1px;
                text-shadow: 0 2px 8px rgba(191,167,122,0.10);
            }

            .left-side p {
                font-size: 1em;
                margin: 0;
                opacity: 0.92;
            }

            .right-side {
                flex: 1;
                padding: 40px 36px 36px 36px;
                background: transparent;
            }

            .card-title {
                font-family: 'Playfair Display', serif;
                font-size: 1.3em;
                color: #bfa77a;
                margin-bottom: 18px;
                letter-spacing: 1px;
                border-bottom: 2px solid #e7cba9;
                padding-bottom: 8px;
                display: inline-block;
                animation: underlineGrow 1.1s cubic-bezier(.77,0,.18,1);
            }

            @keyframes underlineGrow {
                0% { border-bottom-width: 0; }
                100% { border-bottom-width: 2px; }
            }

            form table {
                width: 100%;
                margin-bottom: 18px;
            }

            .form-label {
                font-weight: 600;
                color: #bfa77a;
                font-size: 1em;
                font-family: 'Montserrat', Arial, sans-serif;
                letter-spacing: 0.5px;
            }

            .form-control {
                width: 98%;
                padding: 10px 12px;
                border: 1px solid #e7cba9;
                border-radius: 8px;
                font-size: 1em;
                background: #f8f6f0;
                color: #3a2c1a;
                margin-bottom: 6px;
                transition: border-color 0.3s, box-shadow 0.3s;
                font-family: 'Montserrat', Arial, sans-serif;
            }

            .form-control:focus {
                border-color: #bfa77a;
                box-shadow: 0 0 0 2px #e7cba9;
                outline: none;
                background: #fffbe6;
            }

            .d-grid {
                display: flex;
                justify-content: flex-end;
                margin-top: 18px;
            }

            .btn-primary {
                background: linear-gradient(90deg, #bfa77a 0%, #e7cba9 100%);
                color: #fff;
                border: none;
                border-radius: 8px;
                padding: 12px 32px;
                font-size: 1.1em;
                font-family: 'Montserrat', Arial, sans-serif;
                font-weight: 600;
                letter-spacing: 1px;
                cursor: pointer;
                box-shadow: 0 2px 8px 0 rgba(191,167,122,0.10);
                transition: background 0.3s, transform 0.2s;
                position: relative;
                overflow: hidden;
            }

            .btn-primary:hover, .btn-primary:focus {
                background: linear-gradient(90deg, #e7cba9 0%, #bfa77a 100%);
                color: #fffbe6;
                transform: translateY(-2px) scale(1.03);
                box-shadow: 0 6px 18px 0 rgba(191,167,122,0.18);
            }

            h3 {
                font-family: 'Playfair Display', serif;
                color: #bfa77a;
                margin-top: 32px;
                margin-bottom: 12px;
                letter-spacing: 1px;
            }

            table[border="1"] {
                margin-top: 18px;
                background: #fffbe6;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 2px 12px 0 rgba(191,167,122,0.10);
                font-size: 0.98em;
                animation: fadeInTable 1.2s cubic-bezier(.77,0,.18,1) both;
            }

            @keyframes fadeInTable {
                0% { opacity: 0; transform: translateY(30px);}
                100% { opacity: 1; transform: translateY(0);}
            }

            table[border="1"] th, table[border="1"] td {
                padding: 12px 10px;
                text-align: left;
            }

            table[border="1"] th {
                background: linear-gradient(90deg, #e7cba9 0%, #bfa77a 100%);
                color: #fff;
                font-family: 'Montserrat', Arial, sans-serif;
                font-weight: 600;
                letter-spacing: 0.5px;
                border-bottom: 2px solid #e7cba9;
            }

            table[border="1"] tr:nth-child(even) {
                background: #f8f6f0;
            }

            table[border="1"] tr:hover {
                background: #f3e7d2;
                transition: background 0.3s;
            }

            table[border="1"] a {
                color: #bfa77a;
                text-decoration: none;
                font-weight: 600;
                transition: color 0.2s;
                border-bottom: 1px dotted #bfa77a;
            }

            table[border="1"] a:hover {
                color: #8c6c3f;
                border-bottom: 1px solid #8c6c3f;
            }

            @media (max-width: 900px) {
                .account-card {
                    flex-direction: column;
                    max-width: 98vw;
                }
                .left-side, .right-side {
                    border-right: none;
                    border-bottom: 1px solid #e6d7c3;
                    padding: 32px 16px;
                }
                .right-side {
                    padding-top: 24px;
                }
            }

            @media (max-width: 600px) {
                .account-card {
                    margin: 10px 2vw;
                }
                .left-side, .right-side {
                    padding: 18px 6vw;
                }
                .card-title {
                    font-size: 1.1em;
                }
                table[border="1"] th, table[border="1"] td {
                    padding: 8px 4px;
                }
            }
        </style>
        </head>
        <body>

        <div class="account-card">
        <div class="left-side">
            <img src="image/img_logopng.png" alt="Admin Icon">
            <h3>Manage Your Account</h3>
            <p>Update your password securely.</p>
        </div>
        <div class="right-side">
            <div class="card-title">Account Settings</div>
            <form method="POST">
            <table style="width:100%;">
                <tr>
                    <td><label for="fullname" class="form-label">Fullname:</label></td>
                    <td><input type="text" id="fullname" name="fullname" class="form-control" value="<?php echo $r["firstname"]." ".$r["lastname"]; ?>" readonly /></td>
                </tr>
                <tr>
                    <td><label for="address" class="form-label">Address:</label></td>
                    <td><input type="text" id="address" name="address" class="form-control" value="<?php echo $r["address"]; ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="email" class="form-label">Email:</label></td>
                    <td><input type="email" id="email" name="email" class="form-control" value="<?php echo $r["email"]; ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="phone" class="form-label">Mobile Number:</label></td>
                    <td><input type="number" id="phone" name="phone" class="form-control" value="<?php echo $r["contactnumber"]; ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="current_password" class="form-label">Current Password:</label></td>
                    <td><input type="password" id="current_password" name="current_password" class="form-control" required placeholder="Enter current password" /></td>
                </tr>
                <tr>
                    <td><label for="new_password" class="form-label">New Password:</label></td>
                    <td><input type="password" id="new_password" name="new_password" class="form-control"  placeholder="Enter new password" /></td>
                </tr>
                <tr>
                    <td><label for="confirm_password" class="form-label">Confirm New Password:</label></td>
                    <td><input type="password" id="confirm_password" name="confirm_password" class="form-control"  placeholder="Confirm new password" /></td>
                </tr>
            </table>
            <div class="d-grid">
                <button type="submit" name="btnSubmit" class="btn-primary">Update Profile</button>
            </div>
            </form>
            <h3>Transaction List</h3>
        
        </div>
        </div>

        <?php 
        if (isset($_POST["btnSubmit"])) {
            $address = mysqli_real_escape_string($con, $_POST["address"]);
            $mobile_number = mysqli_real_escape_string($con, $_POST["phone"]);
            $email_input = mysqli_real_escape_string($con, $_POST["email"]);
            $current_password = $_POST["current_password"];
            $new_password = $_POST["new_password"];
            $confirm_password = $_POST["confirm_password"];

            $get_user = mysqli_query($con, "SELECT * FROM user WHERE email = '".mysqli_real_escape_string($con, $email)."'");
            $user = mysqli_fetch_assoc($get_user);

            if ($user && password_verify($current_password, $user["password"])) {
                if ($new_password === $confirm_password) {
                    $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);

                    mysqli_query($con, "UPDATE user SET address='$address', contactnumber='$mobile_number', email='$email_input', password='$hashed_new_password' WHERE email='$email'");

                    // Update session email if changed
                    $_SESSION['email'] = $email_input;

                    echo "<script>alert('Profile updated successfully!'); window.location = 'user_dashboard.php?pg=user_account';</script>";
                } else {
                    echo "<script>alert('New passwords do not match.'); window.location = 'user_dashboard.php?pg=user_account';</script>";
                }
            } else {
                echo "<script>alert('Invalid current password.'); window.location = 'user_dashboard.php?pg=user_account';</script>";
            }
        }
        ?> 

        <h3>Transaction List</h3>

    <?php

    $transactions_q = mysqli_query($con, "
        SELECT t.orderid, u.firstname, u.lastname, t.totalamount, t.deliveryaddress, t.contactnumber, t.ordereddate, t.status
        FROM orderitem t
        JOIN user u ON t.userid = u.userid
        WHERE t.userid = '$userid'
        ORDER BY t.ordereddate DESC
    ");

    if (!$transactions_q) {
        echo "Error fetching transactions: " . mysqli_error($con);
    } else if (mysqli_num_rows($transactions_q) == 0) {
        echo "<p>No transactions found.</p>";
    } else {
        echo '<table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f0f0f0;">
            <th>Action</th>
                <th>Transaction ID</th>
                <th>Client Name</th>
                <th>Total Amount</th>
                <th>Delivery Address</th>
                <th>Contact Number</th>
                <th>Order Date</th>
                <th>Status</th>
            
            </tr>
        </thead>
        <tbody>';

        while ($row = mysqli_fetch_assoc($transactions_q)) {
            $fullName = htmlspecialchars($row['firstname'] . ' ' . $row['lastname']);
            $orderDate = date("F j, Y, g:i a", strtotime($row['ordereddate']));
            $status = htmlspecialchars($row['status']);
            $totalAmount = number_format($row['totalamount'], 2);

            echo "<tr>
                <td>
                    <a href='user_viewtransaction.php?orderid={$row['orderid']}'>View</a>";

            echo "</td>
                <td>{$row['orderid']}</td>
                <td>$fullName</td>
                <td>₱$totalAmount</td>
                <td>" . htmlspecialchars($row['deliveryaddress']) . "</td>
                <td>" . htmlspecialchars($row['contactnumber']) . "</td>
                <td>$orderDate</td>
                <td>$status</td>
            </tr>";
        }

        echo '</tbody></table>';
    }
    ?>


        </body>
        </html>
