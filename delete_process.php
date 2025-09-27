<?php
include 'db_connect.php';
require 'vendor/autoload.php';

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Api\Admin\AdminApi;

Configuration::instance([
    'cloud' => [
        'cloud_name' => 'dttclk12y',
        'api_key'    => '354195976911536',
        'api_secret' => 'vHz-iX1yWrhOGq73rQxQSfd-ia0'
    ],
    'url' => ['secure' => true]
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Get image_url
    $getQuery = "SELECT image_url FROM products WHERE id = ?";
    $stmt = $conn->prepare($getQuery);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $image_url = $res->fetch_assoc()['image_url'];
        $public_id = pathinfo(parse_url($image_url, PHP_URL_PATH), PATHINFO_FILENAME);

        // Delete from Cloudinary
        try {
            (new UploadApi())->destroy($public_id);
        } catch (Exception $e) {
            // Optional: log error
        }

        // Delete from DB
        $delQuery = "DELETE FROM products WHERE id = ?";
        $stmt = $conn->prepare($delQuery);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "db_error";
        }
    } else {
        echo "not_found";
    }
}
?>
