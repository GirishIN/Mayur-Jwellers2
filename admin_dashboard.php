<?php
session_start();
include 'db_connect.php';
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}


// Prevent back navigation after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");


$query = "SELECT p.id, p.name, p.weight, p.net_weight, p.rating, p.image_url, c.category_name 
          FROM products p 
          JOIN categories c ON p.category_id = c.id";
$result = mysqli_query($conn, $query);


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['upload_popup']) && isset($_FILES["popup_image"])) {
    $target_dir = "popup_images/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $file_name = "popup_image.jpg"; // overwrite existing
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["popup_image"]["tmp_name"], $target_file)) {
        // Save the file name to popup_config.txt
        file_put_contents('popup_config.txt', $file_name);

        echo "<script>alert('Popup image updated successfully.');</script>";
    } else {
        echo "<script>alert('Failed to upload popup image.');</script>";
    }
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css"> 
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            text-align: center;
        }
        .container {
            max-width: 1000px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        .btn {
            padding: 10px 20px;
            margin: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-create { background: #28a745; color: white; }
        .btn-update { background: #ffc107; color: white; }
        .btn-delete { background: #dc3545; color: white; }
        .btn-view { background: #007bff; color: white; }
        .btn:hover { opacity: 0.8; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
    <script>


            window.history.pushState(null, null, window.location.href);
    window.onpopstate = function () {
        // Triggered when the user hits the back button
        const leave = confirm("You must logout before going back to the homepage. Do you want to logout now?");
        if (leave) {
             window.location.href = "logout.php?redirect=jwellery.html";

        } else {
            window.history.pushState(null, null, window.location.href);
        }
    };
        
    </script>
</head>
<body>
    <div class="container">
        <h1>Welcome, Admin</h1>
        <p>Manage your website data using the options below:</p>
        <button class="btn btn-create" onclick="location.href='create.php'">Create</button>
        <button class="btn btn-update" onclick="location.href='update.php'">Update</button>
        <button class="btn btn-delete" onclick="location.href='delete.php'">Delete</button>
        <button class="btn btn-view" onclick="location.href='view.php'">View</button>

        <h3>Change Popup Image</h3>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="popup_image" required>
    <button type="submit" name="upload_popup" class="btn btn-view">Upload</button>
</form>

        <br><br>

        <!-- <h3>Set Homepage Popup Image</h3>
<form action="upload_popup_image.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="images" accept="image/*" required>
    <button type="submit">Upload Image</button>
</form> -->

       <!-- <a href="logout.php">Logout</a> -->
        <a href="logout.php">🏠 Home</a>


        <h2>Product List</h2>
        <table>
            <tr>
                <th>Product Name</th>
                <th>Category</th>
                <th>Weight</th>
                <th>Net Weight</th>
                <th>Rating</th>
                <th>Image</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['name']; ?></td>
                    <td><?= $row['category_name']; ?></td>
                    <td><?= $row['weight']; ?> g</td>
                    <td><?= $row['net_weight']; ?> g</td>
                    <td><?= $row['rating']; ?> ★</td>
                    <td>
    <img src="<?= htmlspecialchars($row['image_url']); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;" onerror="this.onerror=null; this.src='fallback.jpg';">
   
</td>

                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
