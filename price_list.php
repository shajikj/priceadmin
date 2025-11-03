<?php
include "includes/config.php";
include "includes/security.php";

if (isset($_POST['submit'])) {
    $product_id = $_POST['product_id'];
    $location_id = $_POST['location_id'];
    $check_price_data = mysqli_query($conn, "SELECT * FROM price_list WHERE product_id = '$product_id' AND location_id = '$location_id'");

    header("Location: update_price_list.php?product_id=$product_id&location_id=$location_id");
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_price_data = mysqli_query($conn, "DELETE FROM price_list WHERE id='$delete_id'");
    if ($delete_price_data) {
        header("Location: price_list.php");
        exit();
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Admin - Price </title>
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

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #fff;
            font-size: 15px;
            color: #333;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-group select:focus {
            border-color: #007bff;
            box-shadow: 0 0 4px rgba(0, 123, 255, 0.4);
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
            <h2>Price Master</h2>
            <form action="logout.php" method="post">
                <button type="submit" name="logout">Log out</button>
            </form>
        </div>

        <div class="form-card">
            <form method="post">
                <div class="form-group">
                    <label>Product</label>
                    <select name="product_id" required>
                        <option value="">--- Select---</option>
                        <?php
                        $sel_product_data = mysqli_query($conn, "SELECT * FROM product_master");
                        while ($fetch_pro_data = mysqli_fetch_assoc($sel_product_data)) {
                            echo "<option value='" . $fetch_pro_data['id'] . "'>" . $fetch_pro_data['product_name'] . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Location</label>
                    <select name="location_id" required>
                        <option value="">--- Select---</option>
                        <?php
                        $sel_loc_data = mysqli_query($conn, "SELECT * FROM location_master");
                        while ($fetch_loc_data = mysqli_fetch_assoc($sel_loc_data)) {
                            echo "<option value='" . $fetch_loc_data['id'] . "'>" . $fetch_loc_data['location_name'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" name="submit" class="save-btn">Next</button>
            </form>
        </div>

        <div class="col-12">
            <table border="1">
                <tr>
                    <th>Id</th>
                    <th>Product</th>
                    <th>Location</th>
                    <th>MRP Price(₹)</th>
                    <th>Distributor Price(₹)</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>

                <?php
                $select_price_data = mysqli_query($conn, " SELECT price_list.id AS price_id, price_list.product_id, price_list.location_id, product_master.product_name, location_master.location_name, price_list.mrp, price_list.distributor_price, price_list.description FROM price_list INNER JOIN product_master ON price_list.product_id = product_master.id INNER JOIN location_master ON price_list.location_id = location_master.id");

                while ($fetch_price_data = mysqli_fetch_assoc($select_price_data)) { ?>
                    <tr>
                        <td><?php echo $fetch_price_data['price_id']; ?></td>
                        <td><?php echo $fetch_price_data['product_name']; ?></td>
                        <td><?php echo $fetch_price_data['location_name']; ?></td>
                        <td><?php echo $fetch_price_data['mrp']; ?></td>
                        <td><?php echo $fetch_price_data['distributor_price']; ?></td>
                        <td><?php echo $fetch_price_data['description']; ?></td>
                        <td>
                            <a href="edit_price.php?product_id=<?php echo $fetch_price_data['product_id']; ?>&location_id=<?php echo $fetch_price_data['location_id']; ?>"
                                class="btn update-btn">Edit</a>

                            <a href="price_list.php?delete_id=<?php echo $fetch_price_data['price_id']; ?>"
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