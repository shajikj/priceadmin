<?php
include "includes/config.php";
include "includes/security.php";

if (isset($_POST['submit'])) {
    $productname = $_POST['product_name'];

    $file_name1 = $_FILES['userfile1']['name'];
    $file_name2 = $_FILES['userfile2']['name'];
    $file_name3 = $_FILES['userfile3']['name'];

    $tmp_path1 = $_FILES['userfile1']['tmp_name'];
    $tmp_path2 = $_FILES['userfile2']['tmp_name'];
    $tmp_path3 = $_FILES['userfile3']['tmp_name'];

    $destination_path = "uploads/";
    move_uploaded_file($tmp_path1, $destination_path . $file_name1);
    move_uploaded_file($tmp_path2, $destination_path . $file_name2);
    move_uploaded_file($tmp_path3, $destination_path . $file_name3);

    $insert_data = mysqli_query($conn, "INSERT INTO product_master(product_name, file_upload1, file_upload2, file_upload3) VALUES( '$productname', '$file_name1', '$file_name2', '$file_name3')");
    if ($insert_data) {
        header("Location: product_master.php");
        exit();
    } else {
        echo "Error inserting data: " . mysqli_error($conn);
    }

}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sel_product_data = mysqli_query($conn, "SELECT * FROM product_master WHERE id='$delete_id'");
    $fetch_product_data = mysqli_fetch_assoc($sel_product_data);   
    $destination_path = "uploads/";

    $img1 = $fetch_product_data['file_upload1'];
    $img2 = $fetch_product_data['file_upload2'];     
    $img3 = $fetch_product_data['file_upload3'];
    if(!empty($img1)){
        unlink($destination_path . $img1);
        unlink($destination_path . $img2);
        unlink($destination_path . $img3);
    }
    $delete_product_data = mysqli_query($conn, "DELETE FROM product_master WHERE id='$delete_id'");
    if ($delete_product_data) {
        header("Location: product_master.php");
        exit();
    }
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Admin - Product Master</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6fa;
            color: #333;
            display: flex;
            min-height: 100vh
        }

        .sidebar {
            width: 220px;
            background: #2c3e50;
            color: #ecf0f1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column
        }

        .sidebar h2 {
            padding: 20px;
            font-size: 18px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1)
        }

        .menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex: 1
        }

        .menu li a {
            display: block;
            padding: 12px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: background 0.2s
        }

        .menu li a:hover,
        .menu li a.active {
            background: #34495e
        }

        .content {
            flex: 1;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
            margin: -20px -20px 20px;
            border-radius: 4px 4px 0 0
        }

        .header h2 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }

        .header button {
            background-color: #ff4d4d;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .header button:hover {
            background-color: #e60000;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .form-card {
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #444;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }

        input[type="text"]:focus,
        input[type="file"]:focus {
            border-color: #007bff;
        }

        .image-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        button.save-btn {
            width: 100%;
            background: #2c3e50;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button.save-btn:hover {
            background: #ffffff;
            color: #000000;
            border: solid 1px;
        }

        @media(max-width:768px) {
            .sidebar {
                position: fixed;
                left: -220px;
                top: 0;
                bottom: 0;
                transition: left 0.3s
            }

            .sidebar.show {
                left: 0
            }

            .toggle-btn {
                display: block;
                cursor: pointer;
                background: #2c3e50;
                color: #fff;
                padding: 10px 15px
            }
        }

        .toggle-btn {
            display: none
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 12px 0px;
            text-align: center;
            font-size: 15px;
        }

        table th {
            background-color: #2c3e50;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
            transition: 0.2s ease-in-out;
        }

        .btn {
            display: inline-block;
            /* ✅ keeps buttons side by side */
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            margin-right: 8px;
            /* space between buttons */
            text-align: center;
            text-decoration: none;
            vertical-align: middle;
        }

        .update-btn {
            background-color: #198132;
            text-decoration: none;
        }

        .delete-btn {
            background-color: #e74c3c;
            text-decoration: none;
        }

        .btn:hover {
            opacity: 0.85;
            transform: scale(1.03);
            transition: 0.2s;
        }
    </style>
</head>

<body>

    <?php include "includes/menu.php"; ?>

    <div class="content">
        <div class="header">
            <h2>Product Master</h2>
            <form action="logout.php" method="post">
                <button type="submit" name="logout">Log out</button>
            </form>
        </div>

        <div class="form-card">
            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="productname">Product Name</label>
                    <input type="text" id="productname" name="product_name" placeholder="Enter product name" required />
                </div>

                <div class="form-group">
                    <label>Upload Product Image I</label>
                    <input id="userfile1" name="userfile1" class="form-control" type="file"
                        accept=".jpg,.jpeg,.png,.gif" required>
                </div>

                <div class="form-group">
                    <label>Upload Product Image II</label>
                    <input id="userfile2" name="userfile2" class="form-control" type="file"
                        accept=".jpg,.jpeg,.png,.gif" required>
                </div>

                <div class="form-group">
                    <label>Upload Product Image III</label>
                    <input id="userfile3" name="userfile3" class="form-control" type="file"
                        accept=".jpg,.jpeg,.png,.gif" required>
                </div>

                <button type="submit" name="submit" class="save-btn">Save Product</button>
            </form>
        </div>

        <div class="col-12">
            <table border="1">
                <tr>
                    <th>Id</th>
                    <th>Product Name</th>
                    <th>Product Image I</th>
                    <th>Product Image II</th>
                    <th>Product Image III</th>
                    <th>Action</th>
                </tr>

                <?php
                $select_data = mysqli_query($conn, "SELECT * FROM product_master");
                while ($fetch_data = mysqli_fetch_assoc($select_data)) { ?>
                    <tr>
                        <td><?php echo $fetch_data['id']; ?></td>
                        <td><?php echo $fetch_data['product_name']; ?></td>
                        <td>
                            <img src="uploads/<?php echo $fetch_data['file_upload1']; ?>" alt="Product Image 1" width="60"
                                height="60" style="object-fit: cover; border-radius: 6px;">
                        </td>
                        <td><img src="uploads/<?php echo $fetch_data['file_upload2']; ?>" alt="Product image 2" width="60"
                                height="60" style="object-fit:cover; border-radius: 6px;"></td>

                        <td><img src="uploads/<?php echo $fetch_data['file_upload3']; ?>" alt="Product image 2" width="60"
                                height="60" style="object-fit:cover; border-radius: 6px;"></td>
                        <td>
                            <a href="edit_product.php?id=<?php echo $fetch_data['id']; ?>" class="btn update-btn">Edit</a>
                            <a href="product_master.php?delete_id=<?php echo $fetch_data['id']; ?>"
                                onclick="return confirm('Are you sure you want to delete this data?');"
                                class="btn delete-btn">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

    </div>

</body>

</html>