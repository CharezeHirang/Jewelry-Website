
<?php 
$con = mysqli_connect("sql101.infinityfree.com", "if0_39065753", "YhJVK8trfPKK", "if0_39065753_dbelarewebsite"); 
                   if (isset($_GET['delete'])) { 
                            $id = $_GET['delete']; 
                            mysqli_query($con, "DELETE FROM category WHERE categoryid = $id"); 
                            echo "<script>alert('Category deleted successfully!'); window.location='admin_dashboard.php?pg=admin_category';</script>"; 
                        } 
                        
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0" /> 
    <title>Manage Categories</title> 
    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:700,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a1a4b;
            --accent: #d4af37;
            --header-text: #fff;
            --body-text: #22243a;
            --body-bg: #f8f8fa;
        }
        body {
            margin: 0;
            background: var(--body-bg);
            font-family: 'Open Sans', Arial, sans-serif;
            color: var(--body-text);
        }
        /* Sticky Header */
        header {
            position: sticky;
            top: 0;
            background: var(--primary);
            color: var(--header-text);
            z-index: 100;
            padding: 0 0;
            box-shadow: 0 2px 8px rgba(26,26,75,0.08);
        }
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1100px;
            margin: 0 auto;
            padding: 1.2rem 2rem;
        }
        .header-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            letter-spacing: 2px;
            color: var(--header-text);
        }
        /* Main Content */
        .container {
            max-width: 1150px;
            margin: 2.5rem auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(26,26,75,0.07);
            padding: 2.5rem 2rem;
            margin-top: 60px; /* To avoid overlap with sticky header */
        }
        h1, h3 {
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            margin-top: 0;
        }
        h1 {
            font-size: 2.1rem;
            margin-bottom: 1.2rem;
        }
        h3 {
            font-size: 1.2rem;
            color: var(--accent);
            margin-bottom: 2rem;
        }
        /* Form Styles */
        form {
            margin-bottom: 2.5rem;
        }
        label {
            font-weight: 600;
            font-size: 1rem;
            color: var(--primary);
        }
        input[type="text"] {
            padding: 0.6rem 1rem;
            border: 1px solid #d4d7e1;
            border-radius: 8px;
            font-size: 1rem;
            font-family: 'Open Sans', Arial, sans-serif;
            margin-top: 0.2rem;
            background: #f6f7fb;
            color: var(--body-text);
            transition: border 0.2s;
        }
        input[type="text"]:focus {
            border: 1.5px solid var(--accent);
            outline: none;
        }
        button[type="submit"], .btn {
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 24px;
            padding: 0.7rem 2.2rem;
            font-size: 1rem;
            font-family: 'Open Sans', Arial, sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            margin-top: 1rem;
            box-shadow: 0 2px 8px rgba(212,175,55,0.07);
        }
        button[type="submit"]:hover, .btn:hover {
            background: var(--primary);
            color: #fff;
        }
        /* Table Styles */
        table {     
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }
        th, td {
            padding: 1rem 1.2rem;
            text-align: left;
        }
        th {
            background: var(--primary);
            color: #fff;
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            letter-spacing: 1px;
        }
        tr:nth-child(even) {
            background: #f6f7fb;
        }
        tr:hover {
            background: #e9eaf6;
        }
        td a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        td a:hover {
            color: var(--primary);
            text-decoration: underline;
        }
        /* Hero Section */
        .hero {
            position: relative;
            background: url('https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
            height: 260px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2.5rem;
        }
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(26,26,75,0.7);
        }
        .hero-content {
            position: relative;
            z-index: 1;
            color: #fff;
            text-align: center;
        }
        .hero-content h1 {
            color: #fff;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .hero-content p {
            font-size: 1.1rem;
            color: #f6f7fb;
        }
        @media (max-width: 700px) {
            .container {
                padding: 1.2rem 0.5rem;
            }
            .header-content {
                flex-direction: column;
                padding: 1rem 0.5rem;
            }
            .hero {
                height: 140px;
            }
            th, td {
                padding: 0.7rem 0.5rem;
            }
        }
    </style>
</head> 
<body> 
   
   
    <div class="container">
        <form method="POST"> 
            <h3>Manage Your Categories</h3> 
            <h1>Add Category</h1> 
            <table style="background:transparent; box-shadow:none;">
                <tr> 
                    <td><label for="categoryname">Category:</label></td> 
                    <td><input type="text" id="categoryname" name="categoryname" required placeholder="Enter Category" /> 
                    </td> 
                </tr> 
            </table> 
            <button type="submit" name="btnAddCategory">Add Category</button> 
            <?php 
            if (isset($_POST["btnAddCategory"])) { 
                $categories = $_POST["categoryname"]; 
                mysqli_query($con, "INSERT INTO category(categoryname) VALUES('$categories')"); 
            } 
            ?> 
        </form> 
        <h1>Category List</h1> 
        <table border="1" cellspacing="0"> 
            <tr> 
            <th>Category</th> 
            <th>Action</th> 
            </tr> 
            <?php 
            $q = mysqli_query($con, "SELECT * FROM category ORDER BY categoryname ASC"); 
            while ($r = mysqli_fetch_array($q)) { 
            ?> 
            <tr> 
                <td><?php echo $r["categoryname"]; ?></td> 
                <td><a href="admin_dashboard.php?pg=admin_editcategory&id=<?php echo $r["categoryid"]; ?>">Edit</a> 
                | <a href="admin_dashboard.php?pg=admin_category&delete=<?php echo $r['categoryid']; ?>" 
                    onclick="return confirm('Are you sure you want to delete this category?');">Delete</a> 
                
                </td> 
            </tr> 
            <?php } ?> 
        </table> 
    </div>
</body> 
</html> 