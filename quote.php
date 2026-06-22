<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

// Accept JSON input
$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    // Extract data
    $product = htmlspecialchars($data['productName'] ?? '');
    $price = htmlspecialchars($data['productPrice'] ?? '');
    $image = htmlspecialchars($data['productImage'] ?? '');
    $name = htmlspecialchars($data['name'] ?? '');
    $email = htmlspecialchars($data['email'] ?? '');
    $phone = htmlspecialchars($data['phone'] ?? '');
    $city = htmlspecialchars($data['city'] ?? '');
    $message = nl2br(htmlspecialchars($data['message'] ?? ''));

    // Email content
    $body = "
        <h2>New Quote Request</h2>
        <p><strong>Product:</strong> $product</p>
        <p><strong>Price:</strong> $price</p>
        <p><strong>City:</strong> $city</p>
        <p><strong>Image:</strong><br><img src='$image' alt='Product Image' style='max-width:300px;'></p>
        <hr>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Message:</strong><br>$message</p>
    ";

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'absoftwaresolution@gmail.com';  // Your Gmail
        $mail->Password = 'xohv pldp xfkw hgqf';            // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // From
        $mail->setFrom('absoftwaresolution@gmail.com', 'Website Quote');

        // ✅ Send to owner
        $mail->addAddress('flexdealfitness@gmail.com');

        // ✅ Send a copy to the user who filled the form
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Quote Request: $product";
        $mail->Body    = $body;

        $mail->send();
        echo "Quote request sent successfully.";
    } catch (Exception $e) {
        http_response_code(500);
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    http_response_code(400);
    echo "Invalid request. No data received.";
}
