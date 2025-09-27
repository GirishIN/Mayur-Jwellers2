<?php
if (!isset($_GET['product_id'])) {
    die("Invalid product selection.");
}

$product_id = $_GET['product_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiry Form</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f8f8e9; }
        .form-container { max-width: 500px; margin: auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0,0,0,0.1); }
        .form-title { font-size: 24px; font-weight: bold; color: #a00000; text-align: center; }
        .form-group { margin-bottom: 15px; }
        .form-group label { font-weight: bold; display: block; margin-bottom: 5px; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .submit-button { background: #a00000; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%; text-align: center; }
        .submit-button:hover { background: #800000; }
        .success-message { display: none; background: #28a745; color: white; padding: 15px; margin-top: 20px; border-radius: 5px; text-align: center; font-size: 18px; }
    </style>
    <script>
        function showSuccessMessage() {
            document.getElementById("enquiry-form").style.display = "none";
            document.getElementById("success-message").style.display = "block";
        }
    </script>
</head>
<body>
    <div class="form-container">
        <h2 class="form-title">Send Inquiry</h2>
        <form id="enquiry-form" action="process_enquiry.php" method="POST" onsubmit="submitEnquiry(event);">

            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Message:</label>
                <textarea name="message" required></textarea>
            </div>
            <button type="submit" class="submit-button">Submit</button>
        </form>
        <div id="success-message" class="success-message">Thank you for your inquiry! We will get back to you shortly. 😊</div>
    </div>


    <script>
function submitEnquiry(event) {
    event.preventDefault();

    const form = document.getElementById("enquiry-form");
    const formData = new FormData(form);

    fetch("process_enquiry.php", {
        method: "POST",
        body: formData
    })
    .then(response => {
        if (response.ok) {
            showSuccessMessage();
        } else {
            alert("Failed to send enquiry. Please try again.");
        }
    })
    .catch(() => alert("Something went wrong. Please try again."));
}
</script>

</body>
</html>
