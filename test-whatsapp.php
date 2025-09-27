<?php
$productName = "सोनं माळा";
$weight = "20 ग्रॅम";
$netWeight = "18 ग्रॅम";
$imageURL = "http://localhost/jwellery/images/product1.jpg";

$message = "नमस्कार मयुर ज्वेलर्स,\nमला हा दागिना खूप आवडला आहे.\n";
$message .= "🔸 नाव: $productName\n";
$message .= "🔸 एकूण वजन: $weight\n";
$message .= "🔸 निव्वळ वजन: $netWeight\n";
$message .= "🔸 फोटो: $imageURL\n";
$message .= "कृपया अधिक माहिती पाठवा.";

$phone = "919511632239";
$whatsappUrl = "https://api.whatsapp.com/send?phone=$phone&text=" . urlencode($message);
?>

<a href="<?php echo htmlspecialchars($whatsappUrl); ?>" target="_blank" style="font-size: 24px; color: green;">
    Open WhatsApp Chat
</a>

<pre>WhatsApp URL:
<?php echo htmlspecialchars($whatsappUrl); ?>
</pre>
