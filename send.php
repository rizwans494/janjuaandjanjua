<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// PHPMailer files
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect POST data safely
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $mail = new PHPMailer(true);

    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->SMTPDebug = 0; // 0 = off, 2 = debug info
        $mail->SMTPAuth   = true;

        // cPanel SMTP Settings
        $mail->Host       = 'mail.janjuaandjanjua.com';  // Get exact host from cPanel
        $mail->Username   = 'info@janjuaandjanjua.com'; // full email
        $mail->Password   = 'to])}zKb[O3vP;N{';       // email password
        $mail->SMTPSecure = 'ssl';                       // 'ssl' for 465, 'tls' for 587
        $mail->Port       = 465;                         // SSL = 465, TLS = 587

        // Email sender/recipient
        $mail->setFrom('info@janjuaandjanjua.com', 'Website Contact');
        $mail->addAddress('info@janjuaandjanjua.com'); // your inbox

        // Reply to user email
        if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($email, $name ?: 'Website Visitor');
        }

        // Email subject & body
        $mail->Subject = "New Contact Form Message";

        $body  = "You have received a new message from your website contact form:\n\n";
        $body .= "Name: $name\n";
        $body .= "Phone: $phone\n";
        $body .= "Email: $email\n\n";
        $body .= "Message:\n$message\n";

        $mail->Body = $body;

        // Send email
        $mail->send();

        // Redirect to thankyou page
        header("Location: thankyou.html");
        exit;

    } catch (Exception $e) {
        // Display error (for debugging only)
        echo "Mailer Error: " . $mail->ErrorInfo;
    }

} else {
    echo "Invalid Request!";
}
?>
