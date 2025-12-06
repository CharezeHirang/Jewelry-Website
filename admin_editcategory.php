<?php  

$con = mysqli_connect("localhost", "root", "", "dbelarewebsite"); 

$id = $_GET["id"]; 

$q = mysqli_query($con, "SELECT * FROM category WHERE categoryid = $id"); 

$user = mysqli_fetch_array($q); 

?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Category - Gadget Pro</title>
    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a1a4b;
            --accent: #d4af37;
            --header-text: #fff;
            --body-text: #22243a;
            --body-bg: #f7f7fa;
        }
        body {
            margin: 0;
            background: var(--body-bg);
            font-family: 'Open Sans', Arial, sans-serif;
            color: var(--body-text);
        }
        .header {
            position: sticky;
            top: 0;
            background: var(--primary);
            color: var(--header-text);
            padding: 24px 0 16px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 10;
        }
        .header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin: 0;
            letter-spacing: 2px;
            color: var(--header-text);
        }
        .header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            margin: 8px 0 0 0;
            color: var(--accent);
            font-weight: 700;
        }
        .hero {
            background: linear-gradient(rgba(26,26,75,0.7), rgba(26,26,75,0.7)), url('https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .hero-text {
            color: #fff;
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            letter-spacing: 1px;
            font-weight: 700;
        }
        .container {
            max-width: 1350px;
            margin: 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(26,26,75,0.08);
            padding: 32px 32px 24px 32px;
            margin-top: 60px; /* To avoid overlap with sticky header */
        }
        form {
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
            background: none;
            border: none;
        }
        td {
            font-size: 1rem;
            padding: 8px 0;
            border: none;
            color: var(--body-text);
        }
        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d4d7e1;
            border-radius: 8px;
            font-size: 1rem;
            font-family: 'Open Sans', Arial, sans-serif;
            background: #f9f9fc;
            color: var(--body-text);
            transition: border 0.2s;
        }
        input[type="text"]:focus {
            border-color: var(--accent);
            outline: none;
        }
        .btn {
            display: inline-block;
            margin-top: 18px;
            padding: 12px 32px;
            border: none;
            border-radius: 24px;
            background: var(--accent);
            color: #fff;
            font-family: 'Open Sans', Arial, sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            box-shadow: 0 2px 8px rgba(212,175,55,0.08);
        }
        .btn:hover, .btn:focus {
            background: #fff;
            color: var(--accent);
            border: 1.5px solid var(--accent);
        }
        .back-link {
            display: inline-block;
            margin: 32px auto 0 auto;
            text-align: center;
            font-family: 'Open Sans', Arial, sans-serif;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            border-bottom: 1px solid var(--accent);
            transition: color 0.2s, border 0.2s;
        }
        .back-link:hover {
            color: var(--accent);
            border-bottom: 1px solid var(--primary);
        }
        @media (max-width: 600px) {
            .container {
                padding: 18px 8px 16px 8px;
            }
            .header h1 {
                font-size: 1.5rem;
            }
            .hero-text {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Update Category</h1>
    </div>
    <div class="hero">
        <div class="hero-text">Curate Your Collection with Elegance</div>
    </div>
    <div class="container">
        <form method="POST"> 
            <table>
                <tr> 
                    <td>Category Name</td> 
                    <td>
                        <input type="text" name="categoryname" value="<?php echo htmlspecialchars($user["categoryname"]); ?>" required>
                    </td> 
                </tr> 
            </table> 
            <input type="submit" name="btnUpdateCategory" value="Update Category" class="btn"> 
        </form> 
        <a href="admin_dashboard.php?pg=admin_category" class="back-link">Back to Categories</a>
    </div>
<?php 

if (isset($_POST["btnUpdateCategory"])) { 

    $categoryname = $_POST["categoryname"]; 

    mysqli_query($con, "UPDATE category SET categoryname='$categoryname' WHERE categoryid=$id"); 

    echo "<script>alert('Category updated successfully!'); window.location = 'admin_dashboard.php?pg=admin_category';</script>"; 

} 

?> 
</body>
</html>