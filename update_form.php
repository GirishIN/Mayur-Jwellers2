<!-- <?php
include 'db_connect.php';
$id = $_GET['id'];
$product_query = "SELECT * FROM products WHERE id = $id";
$product_result = mysqli_query($conn, $product_query);
$product = mysqli_fetch_assoc($product_result);

// Fetch categories
$categories_query = "SELECT * FROM categories";
$categories_result = mysqli_query($conn, $categories_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            margin: 0;
            padding: 0;
            text-align: center;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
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
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        select {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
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
            transition: 0.3s;
        }

        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: gold;
        }

        .btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            opacity: 0.8;
        }

        .back-link {
            display: block;
            margin-top: 15px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Product</h2>
    <form action="update_process.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $product['id']; ?>">

        <div class="form-group">
            <label>Select Category:</label>
            <select name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php while ($row = mysqli_fetch_assoc($categories_result)) { ?>
                    <option value="<?= $row['id'] ?>" <?= ($row['id'] == $product['category_id']) ? 'selected' : '' ?>>
                        <?= $row['category_name'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Product Name:</label>
            <input type="text" name="name" value="<?= $product['name']; ?>" required>
        </div>

        <div class="form-group">
            <label>Weight (g):</label>
            <input type="number" name="weight" value="<?= $product['weight']; ?>" required>
        </div>

        <div class="form-group">
            <label>Net Weight (g):</label>
            <input type="number" name="net_weight" value="<?= $product['net_weight']; ?>" required>
        </div>

        <div class="form-group">
            <label>Rating:</label>
            <div class="star-rating">
                <?php
                for ($i = 5; $i >= 1; $i--) {
                    $checked = ($product['rating'] == $i) ? 'checked' : '';
                    echo "<input type='radio' name='rating' value='$i' id='{$i}-stars' $checked><label for='{$i}-stars'>★</label>";
                }
                ?>
            </div>
        </div>

        <div class="form-group">
            <label>Update Image:</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn">Update Product</button>
    </form>

    <a href="update.php" class="back-link">← Back to Product List</a>
</div>

</body>
</html> -->

<?php
include 'db_connect.php';
$id = $_GET['id'];

// Fetch product
$product_query = "SELECT * FROM products WHERE id = $id";
$product_result = mysqli_query($conn, $product_query);
$product = mysqli_fetch_assoc($product_result);

// Fetch categories
$categories_query = "SELECT * FROM categories";
$categories_result = mysqli_query($conn, $categories_query);

// Fetch all subcategories grouped by category_id
$all_subcat_query = "SELECT * FROM subcategories";
$all_subcat_result = mysqli_query($conn, $all_subcat_query);

$subcat_by_cat = [];
while ($row = mysqli_fetch_assoc($all_subcat_result)) {
    $subcat_by_cat[$row['category_id']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            margin: 0;
            padding: 0;
            text-align: center;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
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
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        select {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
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
            transition: 0.3s;
        }

        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: gold;
        }

        .btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            opacity: 0.8;
        }

        .back-link {
            display: block;
            margin-top: 15px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        #subcategory-wrapper {
            display: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Product</h2>
    <form action="update_process.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $product['id']; ?>">

        <!-- Category -->
        <div class="form-group">
            <label>Select Category:</label>
            <select name="category_id" id="category_id" required>
                <option value="">-- Select Category --</option>
                <?php
                mysqli_data_seek($categories_result, 0);
                while ($row = mysqli_fetch_assoc($categories_result)) { ?>
                    <option value="<?= $row['id'] ?>" <?= ($row['id'] == $product['category_id']) ? 'selected' : '' ?>>
                        <?= $row['category_name'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Subcategory -->
        <div class="form-group" id="subcategory-wrapper">
            <label>Select Subcategory:</label>
            <select name="subcategory_id" id="subcategory_id">
                <!-- JS will populate this -->
            </select>
        </div>

        <!-- Product Name -->
        <div class="form-group">
            <label>Product Name:</label>
            <input type="text" name="name" value="<?= $product['name']; ?>" required>
        </div>

        <!-- Weight -->
        <div class="form-group">
            <label>Weight (g):</label>
            <input type="number" step="0.01" name="weight" value="<?= $product['weight']; ?>" required>
        </div>

        <!-- Net Weight -->
        <div class="form-group">
            <label>Net Weight (g):</label>
            <input type="number" step="0.01" name="net_weight" value="<?= $product['net_weight']; ?>" required>
        </div>

        <!-- Rating -->
        <div class="form-group">
            <label>Rating:</label>
            <div class="star-rating">
                <?php
                for ($i = 5; $i >= 1; $i--) {
                    $checked = ($product['rating'] == $i) ? 'checked' : '';
                    echo "<input type='radio' name='rating' value='$i' id='{$i}-stars' $checked><label for='{$i}-stars'>★</label>";
                }
                ?>
            </div>
        </div>

        <!-- Image -->
        <div class="form-group">
            <label>Update Image:</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn">Update Product</button>
    </form>

    <a href="update.php" class="back-link">← Back to Product List</a>
</div>

<!-- JS Section -->
<script>
    const subcategories = <?= json_encode($subcat_by_cat); ?>;
    const selectedCatId = <?= $product['category_id']; ?>;
    const selectedSubcatId = <?= $product['subcategory_id'] ?? 'null'; ?>;

    const catSelect = document.getElementById('category_id');
    const subcatSelect = document.getElementById('subcategory_id');
    const subcatWrapper = document.getElementById('subcategory-wrapper');

    function populateSubcategories(catId, selectedId = null) {
        subcatSelect.innerHTML = "";

        if (subcategories[catId]) {
            subcatWrapper.style.display = "block";
            subcatSelect.required = true;

            const defaultOption = document.createElement("option");
            defaultOption.value = "";
            defaultOption.textContent = "-- Select Subcategory --";
            subcatSelect.appendChild(defaultOption);

            subcategories[catId].forEach(subcat => {
                const option = document.createElement("option");
                option.value = subcat.id;
                option.textContent = subcat.subcategory_name;
                if (selectedId && selectedId == subcat.id) {
                    option.selected = true;
                }
                subcatSelect.appendChild(option);
            });
        } else {
            subcatWrapper.style.display = "none";
            subcatSelect.required = false;
        }
    }

    catSelect.addEventListener('change', () => {
        populateSubcategories(catSelect.value);
    });

    window.addEventListener('DOMContentLoaded', () => {
        populateSubcategories(selectedCatId, selectedSubcatId);
    });
</script>

</body>
</html>
