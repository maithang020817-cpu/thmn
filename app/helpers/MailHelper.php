<?php
/**
 * MailHelper - Gửi email (dùng PHP mail() hoặc có thể thay bằng PHPMailer/SMTP)
 * 
 * Để dùng SMTP thật, cài PHPMailer qua Composer và cấu hình lại hàm send()
 * Hiện tại dùng mail() nội bộ - chạy được trên server có cài sendmail/postfix
 */
class MailHelper {

    private static $fromEmail = 'no-reply@webbanhang.com';
    private static $fromName  = 'Web Bán Hàng';

    /**
     * Gửi email xác thực tài khoản
     */
    public static function sendVerifyEmail($toEmail, $toName, $token) {
        $subject = '[Web Bán Hàng] Xác thực tài khoản của bạn';
        $link    = "http://{$_SERVER['HTTP_HOST']}/account/verifyEmail?token={$token}";

        $body = "
        <h2>Xin chào {$toName}!</h2>
        <p>Cảm ơn bạn đã đăng ký tài khoản tại <strong>Web Bán Hàng</strong>.</p>
        <p>Vui lòng nhấp vào liên kết bên dưới để xác thực địa chỉ email của bạn:</p>
        <p><a href='{$link}' style='background:#28a745;color:#fff;padding:10px 20px;text-decoration:none;border-radius:5px;'>
            ✅ Xác thực Email
        </a></p>
        <p>Hoặc copy liên kết: <code>{$link}</code></p>
        <p><small>Liên kết có hiệu lực trong 24 giờ. Nếu bạn không đăng ký, hãy bỏ qua email này.</small></p>
        ";
        return self::send($toEmail, $toName, $subject, $body);
    }

    /**
     * Gửi email đặt lại mật khẩu
     */
    public static function sendResetPasswordEmail($toEmail, $toName, $token) {
        $subject = '[Web Bán Hàng] Đặt lại mật khẩu';
        $link    = "http://{$_SERVER['HTTP_HOST']}/account/resetPassword?token={$token}";

        $body = "
        <h2>Xin chào {$toName}!</h2>
        <p>Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn.</p>
        <p>Nhấp vào liên kết bên dưới để đặt lại mật khẩu:</p>
        <p><a href='{$link}' style='background:#007bff;color:#fff;padding:10px 20px;text-decoration:none;border-radius:5px;'>
            🔑 Đặt lại mật khẩu
        </a></p>
        <p>Hoặc copy liên kết: <code>{$link}</code></p>
        <p><small>Liên kết có hiệu lực trong <strong>1 giờ</strong>. Nếu bạn không yêu cầu, hãy bỏ qua email này.</small></p>
        ";
        return self::send($toEmail, $toName, $subject, $body);
    }

    /**
     * Hàm gửi email cơ bản
     */
    private static function send($toEmail, $toName, $subject, $htmlBody) {
        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: " . self::$fromName . " <" . self::$fromEmail . ">\r\n";
        $headers .= "Reply-To: " . self::$fromEmail . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        $to = "{$toName} <{$toEmail}>";

        // Trong môi trường dev, ghi log ra file thay vì gửi thật
        if (getenv('APP_ENV') === 'development' || !function_exists('mail')) {
            $logPath = __DIR__ . '/../../logs/mail.log';
            if (!is_dir(dirname($logPath))) mkdir(dirname($logPath), 0755, true);
            $log = "[" . date('Y-m-d H:i:s') . "] TO: {$toEmail} | SUBJECT: {$subject}\nBODY: {$htmlBody}\n\n";
            file_put_contents($logPath, $log, FILE_APPEND);
            return true; // giả lập gửi thành công trong dev
        }

        return mail($to, $subject, $htmlBody, $headers);
    }
}
?>
