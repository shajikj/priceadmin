<?php
include "includes/config.php";
include "includes/security.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $product_data = mysqli_query($conn, "SELECT * FROM product_master WHERE id='$id'");
    $fetch_product_data = mysqli_fetch_assoc($product_data);
    //print_r($fetch_product_data);
}

if(isset($_POST['submit'])){
    $id = $_GET['id'];
    $productname = $_POST['product_name'];
    $destination_path = "uploads/";

    // Keep old images if not replaced
    $file_name1 = !empty($_FILES['userfile1']['name']) ? $_FILES['userfile1']['name'] : $fetch_product_data['file_upload1'];
    $file_name2 = !empty($_FILES['userfile2']['name']) ? $_FILES['userfile2']['name'] : $fetch_product_data['file_upload2'];
    $file_name3 = !empty($_FILES['userfile3']['name']) ? $_FILES['userfile3']['name'] : $fetch_product_data['file_upload3'];

    // Upload new ones if provided
    if (!empty($_FILES['userfile1']['name'])) move_uploaded_file($_FILES['userfile1']['tmp_name'], $destination_path . $file_name1);
    if (!empty($_FILES['userfile2']['name'])) move_uploaded_file($_FILES['userfile2']['tmp_name'], $destination_path . $file_name2);
    if (!empty($_FILES['userfile3']['name'])) move_uploaded_file($_FILES['userfile3']['tmp_name'], $destination_path . $file_name3);
    
    $update_product_data = mysqli_query($conn, "UPDATE product_master SET product_name='$productname',  file_upload1='$file_name1', file_upload2='$file_name2', file_upload3='$file_name3' WHERE id='$id'");
    header("Location: product_master.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <style>
        /* Reset & Base */
        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        /* Layout */
        .sidebar {
            width: 220px;
            background: #2c3e50;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #ecf0f1;
            padding: 12px 20px;
            text-decoration: none;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover {
            background: #34495e;
            border-left: 4px solid #3498db;
        }

        .main-content {
            margin-left: 220px;
            padding: 30px;
        }

        .header {
            background: #fff;
            padding: 15px 25px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px;
        }

        .header h1 {
            font-size: 20px;
            color: #2c3e50;
        }

        .logout-btn {
            background: #e74c3c;
            color: #fff;
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        /* Card Form */
        .form-card {
            background: #fff;
            border-radius: 10px;
            padding: 30px 40px;
            margin-top: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 600px;
        }

        .form-card h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        input[type="text"]:focus,
        input[type="file"]:focus {
            border-color: #3498db;
        }

        .save-btn {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;
        }

        .save-btn:hover {
            background: #2980b9;
        }

        .back-btn {
            display: inline-block;
            margin-top: 15px;
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
        }

        .back-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="product_master.php">Product Master</a>
        <a href="location_master.php">Location Master</a>
        <a href="price_list.php">Price List</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Edit Product</h1>
            <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
        </div>

        <div class="form-card">
            <h2>Edit Product Details</h2>

            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="productname">Product Name</label>
                    <input type="text" id="productname" name="product_name"
                        value="<?php echo $fetch_product_data['product_name']; ?>" placeholder="Enter product name"
                        required>
                </div>

                <div class="form-group">
                    <label>Upload Product Image 1</label>
                    <input id="userfile1" name="userfile1" type="file" accept=".jpg,.jpeg,.png,.gif">
                </div>

                <div class="form-group">
                    <label>Upload Product Image 2</label>
                    <input id="userfile2" name="userfile2" type="file" accept=".jpg,.jpeg,.png,.gif">
                </div>

                <div class="form-group">
                    <label>Upload Product Image 3</label>
                    <input id="userfile3" name="userfile3" type="file" accept=".jpg,.jpeg,.png,.gif">
                </div>

                <button type="submit" name="submit" class="save-btn">Save Changes</button>
                <a href="product_master.php" class="back-btn">← Back to Product List</a>
            </form>
        </div>
    </div>

</body>

</html>
