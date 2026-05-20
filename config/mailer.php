<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

/**
 * Send an HTML email.
 *
 * SMTP configuration is read from environment variables to avoid hardcoding secrets.
 * Required env vars:
 * - PTA_MAIL_USERNAME
 * - PTA_MAIL_PASSWORD
 * - PTA_MAIL_FROM (optional; defaults to PTA_MAIL_USERNAME)
 * - PTA_MAIL_FROM_NAME (optional; defaults to "PTA System")
 */
function send_email($to, $subject, $message)
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $username = getenv('PTA_MAIL_USERNAME') ?: '';
    $password = getenv('PTA_MAIL_PASSWORD') ?: '';
    $fromEmail = getenv('PTA_MAIL_FROM') ?: $username;
    $fromName = getenv('PTA_MAIL_FROM_NAME') ?: 'PTA System';

    if ($username === '' || $password === '' || $fromEmail === '') {
        return false;
    }

    // PHPMailer(true) tells PHPMailer to throw exceptions on errors.
    // If your installed PHPMailer version doesn't support the constructor signature,
    // fall back to a no-arg constructor.
    if (class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
        $mail = new PHPMailer(true);
    } else {
        $mail = new PHPMailer();
    }


    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = $username;
        $mail->Password = $password;

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom($fromEmail, $fromName);
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = (string) $subject;
        $mail->Body = (string) $message;

        // Optional: avoid flaky SMTP behavior
        $mail->Timeout = 15;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Keep the function signature stable (boolean), but don't swallow the error completely.
        // If you have a logger, you can wire it here.
        error_log('Mail error: ' . $e->getMessage());
        return false;
    }
}
