<?php 

$con = mysqli_connect("localhost", "root", "", "dbelarewebsite"); 

$id = $_GET["id"]; 

$q = mysqli_query($con, "SELECT * FROM item WHERE itemid = $id"); 

$user = mysqli_fetch_array($q); 

?> 

 

<h1>Update Category</h1> 



 

<form method="POST" enctype="multipart/form-data"> 

 

    <table border="1" cellspacing="0"> 

        <tr> 

            <td>Item Name</td> 

            <td><input type="text" name="name" value="<?php echo $user["itemname"]; ?>" required></td> 

        </tr> 

        <tr> 

            <td>Price</td> 

            <td><input type="number" name="price" value="<?php echo $user["price"]; ?>" required></td> 

        </tr> 

        <tr> 

            <td>Quantity</td> 

            <td><input type="number" name="quantity" value="<?php echo $user["quantity"]; ?>" required></td> 

        </tr> 

        <tr> 

            <td>Category</td> 

            <td> 

                <select name="category" required> 

                    <option value="">-- Select Category --</option> 

                    <?php 

                    $query = mysqli_query($con, "SELECT * FROM category"); 

                    while ($category = mysqli_fetch_assoc($query)) { 

                        $selected = ($category["categoryid"] == $user["categoryid"]) ? "selected" : ""; 

                        echo "<option value='{$category["categoryid"]}' $selected>{$category["categoryname"]}</option>"; 

                    } 

                    ?> 

                </select> 

            </td> 

        </tr> 

        <tr> 

            <td>Description</td> 
<td><textarea type="text" name="description" rows="5" required><?php echo $user["description"]; ?></textarea></td>


        </tr> 


            <td>Image</td> 

            <td> 

                <img src="<?php echo $user['image']; ?>" width="100" alt="Current Image"> 

                <br><br> 

                <input type="file" name="image"> 

            </td> 

        </tr> 

        </td> 

        </tr> 

 

    </table> 

    <input type="submit" name="btnUpdateItem" value="Update Item"> 

</form> 

 

<?php 

if (isset($_POST["btnUpdateItem"])) {
    $itemname = $_POST["name"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];
    $categoryname = $_POST["category"];
    $description = $_POST["description"];
    
    // Handle image
    if (!empty($_FILES["image"]["name"])) {
        $image = $_FILES["image"]["name"];
        $imageTmp = $_FILES["image"]["tmp_name"];
        $targetPath = "image/" . basename($image);
        move_uploaded_file($imageTmp, $targetPath);
    } else {
        // Keep the current image if none is uploaded
        $image = $user["image"];
        $targetPath = $image;
    }

    mysqli_query($con, "UPDATE item SET 
        itemname='$itemname',
        price='$price',
        quantity='$quantity',
        categoryid='$categoryname',
        description='$description',
        image='$targetPath' 
        WHERE itemid=$id");

    echo "<script>alert('Item updated successfully!'); window.location = 'admin_dashboard.php?pg=admin_item';</script>";
}


?> 

<a href="admin_dashboard.php?pg=admin_item">Back to Items</a> 