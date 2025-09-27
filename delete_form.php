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
            color: #dc3545;
            font-size: 18px;
            cursor: pointer;
        }
        .delete-icon:hover {
            color: #a00000;
        }
    </style>
</head>
<body>

<h2>All Products - Delete</h2>

<table id="productTable">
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
        <tr id="row-<?= $row['id']; ?>">
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['category_name']); ?></td>
            <td><?= $row['weight']; ?> g</td>
            <td><?= $row['net_weight']; ?> g</td>
            <td><?= $row['rating']; ?> ★</td>
            <td><img src="<?= htmlspecialchars($row['image_url']); ?>" onerror="this.src='fallback.jpg';"></td>
            <td>
                <span class="delete-icon" onclick="deleteProduct(<?= $row['id']; ?>)">🗑️</span>
            </td>
        </tr>
    <?php } ?>
</table>

<!-- Ajax Script -->
<script>
function deleteProduct(id) {
    if (confirm("Are you sure you want to delete this product?")) {
        fetch("delete_process.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "id=" + id
        })
        .then(response => response.text())
        .then(result => {
            if (result.trim() === "success") {
                document.getElementById("row-" + id).remove();
                alert("Item deleted successfully!");
            } else {
                alert("Error deleting product: " + result);
            }
        })
        .catch(error => alert("Error: " + error));
    }
}
</script>

</body>
</html>
