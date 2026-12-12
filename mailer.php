<?php
declare(strict_types=1);

// This optional legacy integration stays outside the guest document root.
function smtp_mailer(string $to, string $subject, string $message): string {
    $user = getenv('SMTP_USER');
    $password = getenv('SMTP_PASSWORD');
    $host = getenv('SMTP_HOST');
    if (!$user || !$password || !$host || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return 'Email unavailable';
    }
    require_once __DIR__ . '/smtp/PHPMailerAutoload.php';
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = 'tls';
    $mail->Host = $host;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';
    $mail->Username = $user;
    $mail->Password = $password;
    $mail->setFrom($user, 'eMATADAN');
    $mail->addAddress($to);
    $mail->Subject = $subject;
    $mail->Body = $message;
    return $mail->send() ? 'Sent' : 'Email unavailable';
}
