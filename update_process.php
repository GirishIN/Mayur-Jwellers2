<?php
//include 'db_connect.php';

// $id = $_POST['id'];
// $name = $_POST['name'];
// $weight = $_POST['weight'];
// $net_weight = $_POST['net_weight'];
// $rating = $_POST['rating'];

// $image_url = '';
// if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
//     $image_path = 'uploads/' . basename($_FILES['image']['name']);
//     move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
//     $image_url = $image_path;
// }

// if ($image_url) {
//     $query = "UPDATE products SET name='$name', weight='$weight', net_weight='$net_weight', rating='$rating', image_url='$image_url' WHERE id=$id";
// } else {
//     $query = "UPDATE products SET name='$name', weight='$weight', net_weight='$net_weight', rating='$rating' WHERE id=$id";
// }

// mysqli_query($conn, $query);
// header("Location: update.php");
// exit();


include 'db_connect.php';
require 'vendor/autoload.php';

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

// Configure Cloudinary
Configuration::instance([
    'cloud' => [
        'cloud_name' => 'dttclk12y',
        'api_key'    => '354195976911536',
        'api_secret' => 'vHz-iX1yWrhOGq73rQxQSfd-ia0'
    ],
    'url' => ['secure' => true]
]);

// Get POST data and sanitize
$id = (int)$_POST['id'];
$name = htmlspecialchars(trim($_POST['name']));
$weight = floatval($_POST['weight']);
$net_weight = floatval($_POST['net_weight']);
$rating = intval($_POST['rating']);
$category_id = intval($_POST['category_id']);
$subcategory_id = intval($_POST['subcategory_id']);

// Validate
if (empty($name) || $weight <= 0 || $net_weight <= 0 || $rating < 1 || $rating > 5) {
    die("Invalid input data.");
}

// Handle image upload via Cloudinary
$image_url = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    try {
        $upload_result = (new UploadApi())->upload($_FILES['image']['tmp_name']);
        $image_url = $upload_result['secure_url'];
    } catch (Exception $e) {
        die("Image upload failed: " . $e->getMessage());
    }
}

// Build SQL query
if ($image_url) {
    $query = "UPDATE products SET name=?, weight=?, net_weight=?, rating=?, image_url=?, category_id=?, subcategory_id=? WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sdddsiii", $name, $weight, $net_weight, $rating, $image_url, $category_id, $subcategory_id, $id);
} else {
    $query = "UPDATE products SET name=?, weight=?, net_weight=?, rating=?, category_id=?, subcategory_id=? WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sddiiii", $name, $weight, $net_weight, $rating, $category_id, $subcategory_id, $id);
}

// Execute and check result
if ($stmt->execute()) {
    header("Location: update.php");
    exit();
} else {
    echo "Error updating product: " . $stmt->error;
}
?>

