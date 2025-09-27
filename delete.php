<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$query = "SELECT p.id, p.name, p.weight, p.net_weight, p.rating, p.image_url, c.category_name 
          FROM products p 
          JOIN categories c ON p.category_id = c.id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff6f6;
            text-align: center;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #a00000;
            color: white;
        }
        img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 5px;
        }
        .delete-icon {
            display: inline-block;
            margin-top: 5px;
            color: #dc3545;
            cursor: pointer;
            text-decoration: none;
        }
        .delete-icon:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h2>All Products - Delete</h2>
    <table>
        <tr>
            <th>Product Name</th>
            <th>Category</th>
            <th>Weight</th>
            <th>Net Weight</th>
            <th>Rating</th>
            <th>Image</th>
            <th>Delete</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['category_name'] ?></td>
            <td><?= $row['weight'] ?> g</td>
            <td><?= $row['net_weight'] ?> g</td>
            <td><?= $row['rating'] ?> ★</td>
            <td>
                <img src="<?= htmlspecialchars($row['image_url']); ?>" onerror="this.src='fallback.jpg';">
            </td>
            <td>
                <a href="delete_form.php?id=<?= $row['id'] ?>" class="delete-icon">🗑️</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
