<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require_once __DIR__ . '/../vendor/autoload.php';

/**
 * Send an email using SMTP configuration.
 *
 * @param string $to Recipient email address
 * @param string $subject Email subject
 * @param string $body HTML email body
 * @return bool True if sent successfully, false otherwise
 */
function sendEmailNotification($to, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        // --- SMTP CONFIGURATION ---
        // ໝາຍເຫດ: ກະລຸນາປ່ຽນຂໍ້ມູນເຫຼົ່ານີ້ຕາມການໃຊ້ງານຕົວຈິງຂອງທ່ານ
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';                     // SMTP server (ເຊັ່ນ: smtp.gmail.com)
        $mail->SMTPAuth   = true;                                 // Enable SMTP authentication
        $mail->Username   = 'lakhamtha@gmail.com';                // SMTP username (ອີເມວຜູ້ສົ່ງ)
        $mail->Password   = 'your-gmail-app-password';            // SMTP password ຫຼື App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;       // Enable TLS encryption
        $mail->Port       = 587;                                  // TCP port (587 ສໍາລັບ TLS, 465 ສໍາລັບ SSL)
        $mail->CharSet    = 'UTF-8';

        // Recipients
        $mail->setFrom('website@laodev.la', 'WLaoDev Website');
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // ບັນທຶກຂໍ້ຜິດພາດໄວ້ໃນ Log (ຖ້າມີ)
        error_log("WLaoDev Mail Error: " . $mail->ErrorInfo);
        return false;
    }
}
