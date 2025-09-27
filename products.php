<?php
include 'db_connect.php';
include 'translate.php';


$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$subcategory = isset($_GET['subcategory']) ? trim($_GET['subcategory']) : '';
$rating = isset($_GET['rating']) && is_numeric($_GET['rating']) ? (int)$_GET['rating'] : null;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$params = [];
$types = "";

$query = "SELECT p.id, p.name, p.image_url, p.weight, p.net_weight, p.rating, 
                 c.category_name, s.subcategory_name 
          FROM products p 
          JOIN categories c ON p.category_id = c.id 
          LEFT JOIN subcategories s ON p.subcategory_id = s.id 
          WHERE 1=1";

// Category filter
if ($category !== 'all') {
    $query .= " AND c.category_name = ?";
    $params[] = $category;
    $types .= "s";
}

//Subcategory filter
if (!empty($subcategory)) {
    $query .= " AND s.subcategory_name = ?";
    $params[] = $subcategory;
    $types .= "s";
}


// Rating filter
if (!is_null($rating)) {
    $query .= " AND p.rating = ?";
    $params[] = $rating;
    $types .= "i";
}

// Search filter
if (!empty($search)) {
    $query .= " AND p.name LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("SQL error: " . $conn->error);
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
         $translatedName = translateToMarathi($row["name"]);
        echo '<div class="relative text-center bg-white p-4 rounded-lg shadow-lg border border-transparent hover:border-[#a00000] hover:shadow-xl transition duration-300">';
        echo '<div class="absolute top-2 right-2 bg-white/60 text-[#a00000] text-xs font-bold px-2 py-1 rounded shadow">मयुर ज्वेलर्स</div>';
        echo '<a href="product_details.php?id=' . $row["id"] . '">';
        echo '<img src="' . htmlspecialchars($row["image_url"]) . '" alt="' . htmlspecialchars($row["name"]) . '" class="w-full h-48 object-cover rounded-md cursor-pointer">';
        echo '</a>';
        echo '<h2 class="text-lg font-bold mt-2">' . htmlspecialchars($translatedName) . '</h2>';
        echo '<p>Weight: ' . htmlspecialchars($row["weight"]) . ' gm</p>';
        echo '<p>Net Weight: ' . htmlspecialchars($row["net_weight"]) . ' gm</p>';
        if (!empty($row["subcategory_name"])) {
            echo '<p>Subcategory: ' . htmlspecialchars($row["subcategory_name"]) . '</p>';
        }
        echo '<div class="text-yellow-500">';
        for ($i = 0; $i < $row["rating"]; $i++) {
            echo '<i class="fas fa-star"></i>';
        }
        echo '</div>';
        echo '</div>';
    }
} else {
    echo "<p>No products match your search or filters.</p>";
}

$stmt->close();
$conn->close();
?>
