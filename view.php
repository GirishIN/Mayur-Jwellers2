<?php
include 'db_connect.php'; // database connection
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);



$query = "SELECT p.id, p.name, p.weight, p.net_weight, p.rating, p.image_url, c.category_name 
          FROM products p 
          JOIN categories c ON p.category_id = c.id";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product View</title>
    <style>
          body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f8e9;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            color: #a00000;
            margin-top: 20px;
        }

        table {
            border-collapse: collapse;
            width: 95%;
            margin: 20px auto;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #a00000;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #fdfdf6;
        }

        tr:hover {
            background-color: #f4eaea;
        }

        img {
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Product List</h2>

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
                <img src="<?= htmlspecialchars($row['image_url']); ?>" width="100" height="100" style="object-fit: cover; border-radius: 5px;" onerror="this.onerror=null; this.src='fallback.jpg';">
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
