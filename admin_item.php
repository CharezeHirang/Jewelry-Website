
<?php 
$con = mysqli_connect("localhost", "root", "", "dbelarewebsite"); 
?>
<!DOCTYPE html> 


<html lang="en"> 

<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Elare Items</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 
    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:700,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600&display=swap" rel="stylesheet">
    <style>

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
        
        :root {
            --primary: #1a1a4b;
            --accent: #d4af37;
            --header-text: #fff;
            --body-text: #22243a;
            --body-bg: #f8f9fa;
        }
        body {
            background: var(--body-bg);
            font-family: 'Open Sans', Arial, sans-serif;
            color: var(--body-text);
            margin: 0;
            padding: 0;
        }
        .sticky-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 100;
            background: var(--primary);
            color: var(--header-text);
            padding: 1rem 0;
            box-shadow: 0 2px 8px rgba(26,26,75,0.08);
        }
        .sticky-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--header-text);
            letter-spacing: 2px;
            margin: 0;
        }
        .sticky-header span {
            color: var(--accent);
        }
        .hero-section {
            background: linear-gradient(rgba(26,26,75,0.7), rgba(26,26,75,0.7)), url('https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
            min-height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin-top: 80px;
        }
        .hero-section h2 {
            font-family: 'Playfair Display', serif;
            color: #fff;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .hero-section p {
            color: #fff;
            font-size: 1.2rem;
            font-family: 'Open Sans', Arial, sans-serif;
        }
        .main-content {
            max-width: 100%;
            margin: 2rem auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(26,26,75,0.08);
            padding: 2rem 2.5rem;
        }
        h3 {
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        label {
            font-weight: 600;
            color: var(--primary);
            font-family: 'Open Sans', Arial, sans-serif;
        }
        table {
            width: 100%;
            margin-bottom: 2rem;
        }
        th, td {
            padding: 0.75rem;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background: var(--primary);
            color: #fff;
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
        }
        tr:nth-child(even) td {
            background: #f4f6fa;
        }
        .btn-success, .btn-gold {
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 24px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: background 0.2s, color 0.2s;
            font-family: 'Open Sans', Arial, sans-serif;
        }
        .btn-success:hover, .btn-gold:hover {
            background: var(--primary);
            color: var(--accent);
        }
        .form-control {
            border-radius: 12px;
            border: 1px solid #d4d7e1;
            font-size: 1rem;
        }
        textarea.form-control {
            resize: vertical;
        }
        a {
            color: var(--primary);
            text-decoration: underline;
            font-weight: 600;
        }
        a:hover {
            color: var(--accent);
        }
        @media (max-width: 700px) {
            .main-content {
                padding: 1rem;
            }
            table, th, td {
                font-size: 0.95rem;
            }
            .hero-section {
                margin-top: 70px;
            }
        }
    </style>
</head> 

<body> 
  

    <div class="main-content"> 
        <h3 class="mb-3">Manage Your Items</h3> 
        <form method="POST" enctype="multipart/form-data"> 
            <table> 
                <tr> 
                    <td><label for="item_name">Item Name:</label></td> 
                    <td><input type="text" id="item_name" class="form-control" name="item_name" required /></td> 
                </tr> 
                <tr> 
                    <td><label for="item_price">Item Price:</label></td> 
                    <td><input type="number" id="item_price" class="form-control" name="item_price" required /></td> 
                </tr> 
                <tr> 
                    <td><label for="item_quantity">Item Quantity:</label></td> 
                    <td><input type="number" id="item_quantity" class="form-control" name="item_quantity" required /> 
                    </td> 
                </tr> 
                <tr> 
                    <td><label for="item_category">Category:</label></td> 
                    <td> 
                        <select id="item_category" name="item_category" class="form-control" required> 
                            <option value="">-- Select Category --</option> 
                            <?php 
                            $query = mysqli_query($con, "SELECT * FROM category"); 
                            while ($row = mysqli_fetch_array($query)) { 
                                echo "<option value='{$row['categoryid']}'>{$row['categoryname']}</option>"; 
                            } 
                            ?> 
                        </select> 
                    </td> 
                </tr> 
                <tr> 
                <td><label for="item_description">Description:</label></td> 
                <td><textarea type="text" id="item_description" class="form-control" rows="5"name="item_description" required ></textarea> 
                </td> 
                </tr> 
                <tr> 
                    <td><label for="item_image">Image:</label></td> 
                    <td> 
                        <input type="file" id="item_image" class="form-control" name="item_image" required /> 
                </tr> 
            </table> 
            <button type="submit" name="btnAddItem" class="btn btn-gold w-100">Add Item</button> 
        </form> 

        <?php 
        if (isset($_POST["btnAddItem"])) { 
            $item_name = $_POST["item_name"]; 
            $item_price = $_POST["item_price"]; 
            $item_quantity = $_POST["item_quantity"]; 
            $item_category = $_POST["item_category"]; 
            $item_description = $_POST["item_description"]; 
            $image_name = basename($_FILES["item_image"]["name"]); 
            $image_path = "image/" . $image_name; 
            if (move_uploaded_file($_FILES["item_image"]["tmp_name"], $image_path)) { 
                $insert = mysqli_query($con, "INSERT INTO item (itemname, price, quantity, categoryid, description, image) VALUES ('$item_name', '$item_price', '$item_quantity', '$item_category', '$item_description', '$image_path')"); 
                if ($insert) { 
                    echo "<script>alert('Item added successfully!'); window.location='admin_dashboard.php?pg=admin_item';</script>"; 
                } else { 
                    echo "<div class='alert alert-danger'>Error inserting item: " . mysqli_error($con) . "</div>"; 
                } 
            } else { 
                echo "<div class='alert alert-warning'>Failed to upload image.</div>"; 
            } 
        } 
        ?> 
        <br/>

<h3>Item List</h3>
        <table border="1" cellspacing="0"> 
            <tr> 
                <th>Image</th> 
                <th>Item Name</th> 
                <th>Price</th> 
                <th>Quantity</th> 
                <th>Category</th> 
                <th>Description</th> 
                <th>Action</th> 
            </tr> 
            <?php 
            $q = mysqli_query($con, "SELECT item.*, category.categoryname FROM item  
   LEFT JOIN category ON item.categoryid = category.categoryid ORDER BY category.categoryname ASC");

            while ($r = mysqli_fetch_array($q)) { 
                ?> 
                <tr> 
                    <td><img src="<?php echo $r["image"]; ?>" width="50" style="border-radius:8px;box-shadow:0 2px 8px rgba(26,26,75,0.12);" /></td> 
                    <td><?php echo $r["itemname"]; ?></td> 
                    <td>₱<?php echo number_format($r["price"], 2); ?></td> 
                    <td><?php echo number_format($r["quantity"], 0); ?></td> 
                    <td><?php echo $r["categoryname"]; ?></td> 
                    <td><?php echo $r["description"]; ?></td> 
                    <td> 
                        <a href="admin_dashboard.php?pg=admin_edititem&id=<?php echo $r["itemid"]; ?>">Edit</a> | 
                        <a href="admin_dashboard.php?pg=admin_item&delete=<?php echo $r['itemid']; ?>" 
                        onclick="return confirm('Are you sure you want to delete this item?');">Delete</a> 
                        <?php 
                        if (isset($_GET['delete'])) { 
                            $id = $_GET['delete']; 
                            mysqli_query($con, "DELETE FROM item WHERE itemid = $id"); 
                            echo "<script>alert('Item deleted successfully!'); window.location='admin_dashboard.php?pg=admin_item';</script>"; 
                        } 
                        ?> 
                    </td> 
                </tr> 
            <?php } ?> 

            </table>
    </div> 
</body> 
</html> 