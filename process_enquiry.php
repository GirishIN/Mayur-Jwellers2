<?php
// Include PHPMailer autoload file (automatically included by Composer)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';  // Make sure this is correct based on where the vendor folder is located

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Prepare the email content to send to the admin
    $email_content = "Product ID: " . $product_id . "<br>" .
                     "Name: " . $name . "<br>" .
                     "Email: " . $email . "<br>" .
                     "Message: " . $message;

    // Set up PHPMailer to send the email
    $mail = new PHPMailer(true);  // Passing `true` enables exceptions

    try {
        //Server settings
        $mail->isSMTP();                                            // Set mailer to use SMTP
        $mail->Host       = 'smtp.gmail.com';                        // Set the SMTP server to send through (Gmail in this case)
        $mail->SMTPAuth   = true;                                    // Enable SMTP authentication
        $mail->Username   = 'vinamdar70@gmail.com';                  // Replace with your email address (Gmail)
        $mail->Password   = 'zjrh urak lxbx vzqe';                     // Replace with your app-specific password (not Gmail password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;          // Enable TLS encryption
        $mail->Port       = 587;                                     // TCP port to connect to (587 for TLS)

        //Recipients
        $mail->setFrom('vinamdar70@gmail.com', 'MayurJewellerEmail');         // Replace with your email and name
        $mail->addAddress('vaishnavinamdar70@gmail.com', 'Admin');       // Replace with the admin's email address

        // Content
        $mail->isHTML(true);                                         // Set email format to HTML
        $mail->Subject = 'Product Enquiry';
        $mail->Body    = $email_content;
        $mail->AltBody = strip_tags($email_content);  // Plain text version of the email (for non-HTML email clients)

        // Send the email
        if($mail->send()) {
            echo 'Message has been sent to admin successfully.';
        } else {
            echo 'Failed to send the email to admin.';
            var_dump($mail);
        }
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}


?>
