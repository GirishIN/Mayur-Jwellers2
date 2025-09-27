<?php
session_start();
include 'db_connect.php';
require 'vendor/autoload.php';

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

Configuration::instance([
    'cloud' => [
        'cloud_name' => 'dttclk12y',
        'api_key'    => '354195976911536',
        'api_secret' => 'vHz-iX1yWrhOGq73rQxQSfd-ia0'
    ],
    'url' => ['secure' => true]
]);

// Fetch categories
$query = "SELECT * FROM categories";
$result = mysqli_query($conn, $query);

// Fetch subcategories
$subcat_query = "SELECT * FROM subcategories";
$subcat_result = mysqli_query($conn, $subcat_query);

$subcategories = [];
while ($row = mysqli_fetch_assoc($subcat_result)) {
    $subcategories[$row['category_id']][] = $row;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = filter_var($_POST['category_id'], FILTER_SANITIZE_NUMBER_INT);
    $subcategory_id = isset($_POST['subcategory_id']) ? filter_var($_POST['subcategory_id'], FILTER_SANITIZE_NUMBER_INT) : null;
    $product_name = htmlspecialchars(trim($_POST['product_name']));
    $weight = filter_var($_POST['weight'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $net_weight = filter_var($_POST['net_weight'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $rating = filter_var($_POST['rating'], FILTER_SANITIZE_NUMBER_INT);

    if (empty($category) || empty($product_name) || empty($weight) || empty($net_weight) || empty($rating)) {
        die("All required fields must be filled.");
    }

    // Only require subcategory if category has subcategories
    if (isset($subcategories[$category]) && empty($subcategory_id)) {
        die("Subcategory is required for this category.");
    }

    if (!is_numeric($weight) || !is_numeric($net_weight) || $weight <= 0 || $net_weight <= 0) {
        die("Weight values must be valid positive numbers.");
    }
    if ($rating < 1 || $rating > 5) {
        die("Rating must be between 1 and 5.");
    }

    // Upload image
    $image_url = "";
    if (isset($_FILES["product_image"]) && $_FILES["product_image"]["error"] === UPLOAD_ERR_OK) {
        $image_tmp_name = $_FILES["product_image"]["tmp_name"];
        try {
            $cloudinary_upload = (new UploadApi())->upload($image_tmp_name);
            $image_url = $cloudinary_upload['secure_url'];
        } catch (Exception $e) {
            die("Image upload failed: " . $e->getMessage());
        }
    } else {
        die("Image is required.");
    }

    // Insert product
    $query = "INSERT INTO products (category_id, subcategory_id, name, weight, net_weight, rating, image_url)
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Query preparation failed: " . $conn->error);
    }

    $stmt->bind_param("iisdids", $category, $subcategory_id, $product_name, $weight, $net_weight, $rating, $image_url);

    if ($stmt->execute()) {
        echo "<script>alert('Product added successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error adding product: " . $stmt->error . "');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            text-align: center;
            margin: 0;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        label {
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            font-size: 30px;
        }
        .star-rating input {
            display: none;
        }
        .star-rating label {
            color: lightgray;
            cursor: pointer;
        }
        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: gold;
        }
        .btn {
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
        }
        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New Product</h2>
    <form action="create.php" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label for="category_id">Select Category:</label>
            <select name="category_id" id="category-select" onchange="loadSubcategories()" required>
                <option value="">-- Select Category --</option>
                <?php mysqli_data_seek($result, 0); while ($row = mysqli_fetch_assoc($result)) { ?>
                    <option value="<?= $row['id'] ?>"><?= $row['category_name'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label for="subcategory_id">Select Subcategory:</label>
            <select name="subcategory_id" id="subcategory-select" disabled>
                <option value="">-- Select Subcategory --</option>
            </select>
        </div>

        <div class="form-group">
            <label for="product_name">Product Name:</label>
            <input type="text" name="product_name" required>
        </div>

        <div class="form-group">
            <label for="weight">Weight (g):</label>
            <input type="number" step="0.01" name="weight" required>
        </div>

        <div class="form-group">
            <label for="net_weight">Net Weight (g):</label>
            <input type="number" step="0.01" name="net_weight" required>
        </div>

        <div class="form-group">
            <label for="rating">Rating:</label>
            <div class="star-rating">
                <input type="radio" name="rating" value="5" id="5-stars"><label for="5-stars">★</label>
                <input type="radio" name="rating" value="4" id="4-stars"><label for="4-stars">★</label>
                <input type="radio" name="rating" value="3" id="3-stars"><label for="3-stars">★</label>
                <input type="radio" name="rating" value="2" id="2-stars"><label for="2-stars">★</label>
                <input type="radio" name="rating" value="1" id="1-star"><label for="1-star">★</label>
            </div>
        </div>

        <div class="form-group">
            <label for="product_image">Upload Image:</label>
            <input type="file" name="product_image" accept="image/*" required>
        </div>

        <button type="submit" class="btn">Add Product</button>
    </form>
</div>

<script>
    const subcategories = <?= json_encode($subcategories, JSON_UNESCAPED_UNICODE) ?>;

    function loadSubcategories() {
        const categoryId = document.getElementById("category-select").value;
        const subcatSelect = document.getElementById("subcategory-select");

        subcatSelect.innerHTML = '<option value="">-- Select Subcategory --</option>';

        if (subcategories[categoryId]) {
            subcatSelect.required = true;
            subcatSelect.disabled = false;
            subcategories[categoryId].forEach(subcat => {
                const option = document.createElement("option");
                option.value = subcat.id;
                option.textContent = subcat.subcategory_name;
                subcatSelect.appendChild(option);
            });
        } else {
            subcatSelect.required = false;
            subcatSelect.disabled = true;
        }
    }
</script>

</body>
</html>
