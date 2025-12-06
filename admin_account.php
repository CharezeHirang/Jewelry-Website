<?php    

$con = mysqli_connect("localhost", "root", "", "dbelarewebsite");  

?>   

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Your Account</title>
  <style>
    body {
      background-color:rgb(255, 255, 255);
      font-family: 'Segoe UI', sans-serif;
      color: #ffffff;
    }

    .account-card {
      background-color: #2a275f;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
      overflow: hidden;
      display: flex;
      max-width: 900px;
      max-height: 1500px;
      margin: 80px auto;
    }

    .account-card .left-side {
      background-color: #1b194d;
      padding: 40px 20px;
      text-align: center;
      color: white;
      width: 45%;
    }

    .account-card .left-side img {
      max-width: 100%;
      max-height: 200px;
      margin-bottom: 20px;
    }

    .account-card .left-side h3 {
      font-weight: bold;
      font-size: 20px;
    }

    .account-card .right-side {
      padding: 40px 30px;
      width: 55%;
      background-color: #2a275f;
    }

    .card-title {
      font-size: 22px;
      font-weight: 600;
      color: #ffffff;
      margin-bottom: 25px;
      text-align: center;
    }

    .form-label {
      color: #ccccff;
      font-weight: 500;
      font-size: 14px;
    }

    .form-control {
      background-color: #1e1b4d;
      color: #ffffff;
      border: 1px solid #4b66e9;
      border-radius: 8px;
      font-size: 14px;
      padding: 10px 15px;
    }

    .form-control:focus {
      border-color: #4b66e9;
      box-shadow: 0 0 0 0.15rem rgba(75, 102, 233, 0.3);
      background-color: #1e1b4d;
      color: #ffffff;
    }

    .btn-primary {
      background-color: #4b66e9;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 15px;
      padding: 10px;
    }

    .btn-primary:hover {
      background-color: #3f56c5;
    }

    .d-grid {
      margin-top: 20px;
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
      <?php 
      $q = mysqli_query($con, "SELECT * FROM admin"); 
      while($r = mysqli_fetch_array($q)){  
      ?>
      <table style="width:100%;">
        <tr>
          <td><label for="username" class="form-label">Username:</label></td>
          <td><input type="text" id="username" name="username" class="form-control" value="<?php echo $r["username"]; ?>" readonly /></td>
        </tr>
        <tr>
          <td><label for="current_password" class="form-label">Current Password:</label></td>
          <td><input type="password" id="current_password" name="current_password" class="form-control" required placeholder="Enter current password" /></td>
        </tr>
        <tr>
          <td><label for="new_password" class="form-label">New Password:</label></td>
          <td><input type="password" id="new_password" name="new_password" class="form-control" required placeholder="Enter new password" /></td>
        </tr>
        <tr>
          <td><label for="confirm_password" class="form-label">Confirm New Password:</label></td>
          <td><input type="password" id="confirm_password" name="confirm_password" class="form-control" required placeholder="Confirm new password" /></td>
        </tr>
      </table>
      <?php  
      }  
      ?>
      <div class="d-grid">
        <button type="submit" name="btnSubmit" class="btn-primary">Update Password</button>
      </div>
    </form>
  </div>
</div>

<?php             
if (isset($_POST["btnSubmit"])) {  
    $current_password = $_POST["current_password"]; 
    $new_password = $_POST["new_password"]; 
    $confirm_password = $_POST["confirm_password"]; 

    $check = mysqli_query($con, "SELECT * FROM admin WHERE password='$current_password'"); 

    if (mysqli_num_rows($check) > 0) { 
        if ($new_password === $confirm_password) { 
            mysqli_query($con, "UPDATE admin SET password='$new_password'"); 
            echo "<script>alert('Password updated successfully!'); window.location = 'admin_dashboard.php?pg=admin_account';</script>"; 
        } else { 
            echo "<script>alert('New passwords do not match.'); window.location = 'admin_dashboard.php?pg=admin_account';</script>"; 
        } 
    } else { 
        echo "<script>alert('Invalid current password.'); window.location = 'admin_dashboard.php?pg=admin_account';</script>"; 
    } 
} 
?> 

</body>
</html>