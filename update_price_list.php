<?php
include "includes/config.php";
include "includes/security.php";

if (isset($_POST['submit'])) {
    $product_id = $_POST['product_id'];
    $location_id = $_POST['location_id'];
    $mrp = $_POST['mrp'];
    $distributor_price = $_POST['distributor_price'];
    $description = $_POST['description'];
    $check_price = mysqli_query($conn, "SELECT * FROM price_list WHERE product_id='$product_id' AND location_id='$location_id'");   
    if (mysqli_num_rows($check_price) > 0) {
        $update_price = mysqli_query($conn, "UPDATE price_list SET mrp='$mrp', distributor_price='$distributor_price', description = '$description' WHERE product_id='$product_id' AND location_id='$location_id'");

        if ($update_price) {
            echo "<script>alert('Price Updated Successfully');window.location='price_list.php';</script>";
        } else {
            echo "<script>alert('Error While Updating Price');</script>";
        }

    } else {
        $insert_price = mysqli_query($conn, "INSERT INTO price_list(product_id, location_id, mrp, distributor_price, description) VALUES('$product_id', '$location_id', '$mrp', '$distributor_price', '$description')");

        if ($insert_price) {
            echo "<script>alert('Price Added Successfully');window.location='price_list.php';</script>";
        } else {
            echo "<script>alert('Error While Adding Price');</script>";
        }
    }
}
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Admin - Update Price List</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6fa;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            background: #2c3e50;
            color: #ecf0f1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            padding: 20px;
            font-size: 18px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex: 1;
        }

        .menu li a {
            display: block;
            padding: 12px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: background 0.2s;
        }

        .menu li a:hover,
        .menu li a.active {
            background: #34495e;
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
            border-radius: 4px 4px 0 0;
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

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: #007bff;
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
                transition: left 0.3s;
            }

            .sidebar.show {
                left: 0;
            }

            .toggle-btn {
                display: block;
                cursor: pointer;
                background: #2c3e50;
                color: #fff;
                padding: 10px 15px;
            }
        }

        .toggle-btn {
            display: none;
        }
    </style>
</head>

<body>

    <?php include "includes/menu.php"; ?>

    <div class="content">
        <div class="header">
            <h2>Update Price List</h2>
            <form action="logout.php" method="post">
                <button type="submit" name="logout">Log out</button>
            </form>
        </div>

        <div class="form-card">
            <?php
            $product_id = $_POST['product_id'] ?? $_GET['product_id'] ?? null;
            $location_id = $_POST['location_id'] ?? $_GET['location_id'] ?? null;

            // initialize default empty values
            $existing_mrp = "";
            $existing_dist = "";

            // check if record exists in price_list
            if ($product_id && $location_id) {
                $get_price = mysqli_query($conn, "SELECT * FROM price_list WHERE product_id='$product_id' AND location_id='$location_id'");
                if (mysqli_num_rows($get_price) > 0) {
                    $fetch_price = mysqli_fetch_assoc($get_price);
                    $existing_mrp = $fetch_price['mrp'];
                    $existing_dist = $fetch_price['distributor_price'];
                    $existing_description = $fetch_price['description']; 
                }
            }
            ?>

            <form method="post">

                <div class="form-group">
                    <label>Product Name</label>
                    <?php
                    $product_id = $_POST['product_id'] ?? $_GET['product_id'] ?? null;
                    if ($product_id) {
                        $sel_product_data = mysqli_query($conn, "SELECT * FROM product_master WHERE id='$product_id'");
                        $fetch_pro_data = mysqli_fetch_assoc($sel_product_data);
                        echo "<input type='hidden' name='product_id' value='" . $fetch_pro_data['id'] . "'>";
                        echo "<input type='text' value='" . $fetch_pro_data['product_name'] . "' readonly>";
                    }
                    ?>
                </div>

                <div class="form-group">
                    <label>Location Name</label>
                    <?php
                    $location_id = $_POST['location_id'] ?? $_GET['location_id'] ?? null;
                    if ($location_id) {
                        $sel_loc_data = mysqli_query($conn, "SELECT * FROM location_master WHERE id='$location_id'");
                        $fetch_loc_data = mysqli_fetch_assoc($sel_loc_data);
                        echo "<input type='hidden' name='location_id' value='" . $fetch_loc_data['id'] . "'>";
                        echo "<input type='text' value='" . $fetch_loc_data['location_name'] . "' readonly>";
                    }
                    ?>
                </div>

                <div class="form-group">
                    <label for="mrp">MRP (₹)</label>
                    <input type="text" name="mrp" value="<?php echo $existing_mrp; ?>" placeholder="Enter MRP Price" />
                </div>

                <div class="form-group">
                    <label for="distributor">Distributor Price (₹)</label>
                    <input type="text" name="distributor_price" value="<?php echo $existing_dist; ?>"
                        placeholder="Enter Distributor Price" />
                </div>

                <textarea class="ckeditor" name="description"></textarea>


                <button type="submit" name="submit" class="save-btn">Save</button>
            </form>
        </div>
    </div>

</body>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="//cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

</html>