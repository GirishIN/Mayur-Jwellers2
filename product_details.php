<?php
include 'db_connect.php';
include 'translate.php';

if (!isset($_GET['id'])) {
    die("Invalid product.");
}

$product_id = $_GET['id'];
$query = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
     $translatedName = translateToMarathi($row["name"]);
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($translatedName); ?> - मयुर ज्वेलर्स</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        body {
            background-image:url('images/Background1.avif');
        }      
        </style>
</head>
<body class="bg-[#f8f8e9] text-gray-800 font-sans">

    <div class="max-w-6xl mx-auto px-4 py-10">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden md:flex">
            <!-- Product Image -->
            <div class="relative md:w-1/2 w-full p-6">
                <div class="absolute top-3 right-3 bg-white/70 text-[#a00000] text-xs font-semibold px-3 py-1 rounded shadow">
                    मयुर ज्वेलर्स
                </div>
                <img src="<?php echo htmlspecialchars($row["image_url"]); ?>"
                     alt="<?php echo htmlspecialchars($translatedName); ?>"
                     class="w-full rounded-lg shadow-md object-cover">
            </div>

            <!-- Product Info -->
            <div class="md:w-1/2 w-full p-6 flex flex-col justify-center">
                <h1 class="text-3xl font-bold text-[#a00000] mb-2"><?php echo htmlspecialchars($translatedName); ?></h1>
                <div class="flex items-center text-yellow-500 mb-4">
                    <?php
                    for ($i = 0; $i < $row["rating"]; $i++) {
                        echo '<i class="fas fa-star mr-1"></i>';
                    }
                    ?>
                </div>
                <p class="mb-2 text-lg"><span class="font-semibold">एकूण वजन:</span> <?php echo htmlspecialchars($row["weight"]); ?> ग्रॅम</p>
                <p class="mb-4 text-lg"><span class="font-semibold">निव्वळ वजन:</span> <?php echo htmlspecialchars($row["net_weight"]); ?> ग्रॅम</p>

                <p class="text-md text-gray-600 mb-4">
                    हा दागिना मयुर ज्वेलर्स कडून खास पारंपरिक शैलीत बनवण्यात आलेला आहे. लग्न, सण, आणि खास प्रसंगी परिधान करण्यासाठी सर्वोत्तम पर्याय!
                </p>

                <!-- WhatsApp Enquiry Button -->
               <?php
$productName = $translatedName;
$weight = $row["weight"] . " ग्रॅम";
$netWeight = $row["net_weight"] . " ग्रॅम";
$imageURL = $row["image_url"];

// 👇 Write message in plain text (use \n for line breaks)
$message = "🌟 नमस्कार मयुर ज्वेलर्स,\n\n"
         . "💍 मला हा दागिना खूप आवडला आहे.\n\n"
         . "🔸 नाव: $translatedName\n"
         . "⚖️ एकूण वजन: $weight\n"
         . "⚖️ निव्वळ वजन: $netWeight\n"
         . "🖼️ फोटो: $imageURL\n\n"
         . "कृपया अधिक माहिती पाठवा.";

$whatsappUrl = "https://wa.me/919822615451?text=" . urlencode($message);
?>

<a href="<?php echo $whatsappUrl; ?>" target="_blank"
   class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded inline-flex items-center w-max mt-4">
  <i class="fab fa-whatsapp mr-2"></i> WhatsApp चौकशी
</a>

            </div>
        </div>
    </div>
</body>
</html>
<?php
} else {
    echo "<p>Product not found.</p>";
}
$stmt->close();
$conn->close();
?>
