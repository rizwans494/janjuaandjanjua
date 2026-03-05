<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html', true, 302);
    exit;
}

/**
 * -------------------------
 * CONFIG (EDIT THESE)
 * -------------------------
 */
$adminEmail = "info@janjuaandjanju.com";
$adminName  = "Janjua & Janju";

// Best: use your domain mailbox SMTP (Hostinger / cPanel email)
$smtpHost   = "smtp.hostinger.com";          // e.g. smtp.hostinger.com or mail.yourdomain.com
$smtpUser   = "info@janjuaandjanju.com";
$smtpPass   = "YOUR_EMAIL_PASSWORD_HERE";
$smtpPort   = 465;                          // 465 (ssl) or 587 (tls)
$smtpSecure = "ssl";                        // "ssl" for 465, "tls" for 587

$redirectSuccess = "thank-you.html";         // create this page (or change)
$redirectFail    = "contact.html";           // change if your contact page is different

/**
 * -------------------------
 * HELPERS
 * -------------------------
 */
function alert_and_redirect(string $msg, string $url): void {
    echo "<script>alert(" . json_encode($msg) . "); window.location.href=" . json_encode($url) . ";</script>";
    exit;
}

function clean_single_line(string $str, int $max = 200): string {
    $str = trim($str);
    // prevent header injection
    $str = str_replace(["\r", "\n"], " ", $str);
    $str = htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    if (mb_strlen($str) > $max) $str = mb_substr($str, 0, $max);
    return $str;
}

function clean_message(string $str, int $max = 5000): string {
    $str = trim($str);
    if (mb_strlen($str) > $max) $str = mb_substr($str, 0, $max);
    return $str;
}

/**
 * -------------------------
 * GET FORM FIELDS
 * -------------------------
 */
$message = isset($_POST['message']) ? clean_message((string)$_POST['message']) : '';
$name    = isset($_POST['name']) ? clean_single_line((string)$_POST['name'], 80) : '';
$email   = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
$subject = isset($_POST['subject']) ? clean_single_line((string)$_POST['subject'], 120) : '';

/**
 * -------------------------
 * VALIDATION
 * -------------------------
 */
if ($message === '' || $name === '' || $email === '' || $subject === '') {
    alert_and_redirect("Please fill all fields.", $redirectFail);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    alert_and_redirect("Invalid Email Address.", $redirectFail);
}

// Optional: basic anti-spam time check or honeypot can be added here

/**
 * -------------------------
 * PHPMailer (SMTP)
 * -------------------------
 * Folder must exist:
 * /PHPMailer/src/PHPMailer.php
 * /PHPMailer/src/SMTP.php
 * /PHPMailer/src/Exception.php
 */
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // SMTP setup
    $mail->isSMTP();
    $mail->Host       = $smtpHost;
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUser;
    $mail->Password   = $smtpPass;
    $mail->Port       = $smtpPort;
    $mail->SMTPSecure = $smtpSecure;

    $mail->CharSet = 'UTF-8';

    // IMPORTANT: From must be your domain mailbox for best deliverability
    $mail->setFrom($smtpUser, $adminName);

    // To
    $mail->addAddress($adminEmail, $adminName);

    // Reply-to: user
    $mail->addReplyTo($email, $name);

    // Subject
    $finalSubject = "Contact Form: " . $subject;
    $mail->Subject = $finalSubject;

    // Email body
    $safeMessageHtml = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

    $bodyHtml = "
        <h2>New Contact Form Submission</h2>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Subject:</strong> {$subject}</p>
        <p><strong>Message:</strong><br>{$safeMessageHtml}</p>
        <hr>
        <p style='font-size:12px;color:#666;'>Sent from website contact form.</p>
    ";

    $bodyText =
        "New Contact Form Submission\n\n" .
        "Name: {$name}\n" .
        "Email: {$email}\n" .
        "Subject: {$subject}\n\n" .
        "Message:\n{$message}\n";

    $mail->isHTML(true);
    $mail->Body    = $bodyHtml;
    $mail->AltBody = $bodyText;

    $mail->send();

    alert_and_redirect("Message Sent Successfully!", $redirectSuccess);

} catch (Exception $e) {
    // log server-side for debugging
    error_log("Mailer Error: " . $mail->ErrorInfo);
    alert_and_redirect("Message Sending Failed! Please try again later.", $redirectFail);
}
