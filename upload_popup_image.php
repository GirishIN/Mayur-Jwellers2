

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['popup_image'])) {
    $uploadDir = 'popup_images/';
    
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = basename($_FILES['popup_image']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['popup_image']['tmp_name'], $targetFile)) {
        // Save only filename, not full path
        file_put_contents('popup_config.txt', $fileName);
        echo "<script>alert('Popup image uploaded successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Failed to upload image.'); window.location.href='admin_dashboard.php';</script>";
    }
} else {
    echo "<script>alert('No file selected.'); window.location.href='admin_dashboard.php';</script>";
}
?>

