<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/PHPMailer/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';
require_once __DIR__ . '/config.php';
/**
 * ส่งอีเมลแจ้งเตือนรูปแบบ HTML ผ่าน SMTP ด้วย PHPMailer
 *
 * @param string|array $to      อีเมลผู้รับ (ส่งเป็น string เดี่ยว หรือ array ของหลายอีเมล)
 * @param string       $subject หัวข้ออีเมล
 * @param string       $body    เนื้อหาอีเมล (HTML)
 * @return bool คืนค่า true หากส่งสำเร็จ, false หากเกิดข้อผิดพลาด
 */
function send_email($to, $subject, $body) {
    // return true; // DISABLED FOR TESTING
    $config = get_app_config();
    $mailCfg = $config['mail'] ?? [];
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        
        // ตั้งค่าการเชื่อมต่อ SMTP จาก config.local.php
        $mail->Host       = $mailCfg['host'] ?? '';
        $mail->Username   = $mailCfg['username'] ?? '';
        $mail->Password   = $mailCfg['password'] ?? '';
        
        $mail->SMTPAuth   = true;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        $mail->Port       = (int)($mailCfg['port'] ?? 587);
        $mail->CharSet    = 'UTF-8';
        
        $mail->setFrom($mailCfg['from_email'] ?? '', $mailCfg['from_name'] ?? 'ระบบบริการแพทย์นอกเวลา');
        if (!empty($mailCfg['reply_to_email'])) {
            $mail->addReplyTo($mailCfg['reply_to_email'], $mailCfg['reply_to_name'] ?? 'No Reply');
        }
        if (is_array($to)) {
            foreach ($to as $email) { $mail->addAddress(trim($email)); }
        } else {
            $mail->addAddress(trim($to));
        }
        
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body);
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Cannot send email. Error: {$mail->ErrorInfo}");
        return false;
    }
}

/**
 * สร้างเทมเพลตอีเมล HTML มาตรฐานของโรงพยาบาลมหาวิทยาลัยนเรศวร (ธีมสีเขียว พร้อม Header/Footer)
 *
 * @param string $title        หัวข้อหลักที่จะแสดงในเนื้อหาอีเมล
 * @param string $content_html เนื้อหา HTML ที่ต้องการแทรกภายในตัวอีเมล
 * @return string โค้ด HTML ฉบับสมบูรณ์สำหรับส่งอีเมล
 */
function get_email_template($title, $content_html) {
    // ใช้รูปโลโก้ที่มีอยู่แล้วในโฟลเดอร์ images (ถ้าส่งเมลควรเป็นลิงก์จริง เพื่อให้ระบบเมลแสดงรูปได้)
    $config = get_app_config();
    $app_url = rtrim($config['app_url'] ?? '', '/');
    $logo_url = $app_url . '/images/nuhlogo.png';
    
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='utf-8'>
    </head>
    <body style='font-family: \"Sarabun\", \"Segoe UI\", sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333;'>
        <div style='max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);'>
            <div style='text-align: center; padding: 30px 20px 20px; border-bottom: 4px solid #008c52;'>
                <img src='{$logo_url}' alt='Logo' style='max-width: 80px; margin-bottom: 15px;'>
                <h1 style='margin: 0; font-size: 22px; color: #005a34; font-weight: bold;'>โรงพยาบาลมหาวิทยาลัยนเรศวร</h1>
            </div>
            <div style='padding: 30px 40px;'>
                <div style='display: flex; align-items: center; margin-bottom: 25px;'>
                    <h2 style='margin: 0; font-size: 18px; color: #008c52; border-left: 4px solid #008c52; padding-left: 10px;'>{$title}</h2>
                </div>
                {$content_html}
            </div>
            <div style='background-color: #9cbca4; padding: 30px 20px; text-align: center; color: #1a422b; font-size: 13px;'>
                <h3 style='margin: 0 0 10px 0; font-size: 16px; color: #000;'>โรงพยาบาลมหาวิทยาลัยนเรศวร</h3>
                <p style='margin: 5px 0;'>99 หมู่ 9 ต.ท่าโพธิ์ อ.เมือง จ.พิษณุโลก 65000</p>
                <p style='margin: 5px 0;'>📞 โทรศัพท์: 0 5596 5666 | 🌐 <a href='https://www.med.nu.ac.th' style='color: #005a34; text-decoration: none; font-weight: bold;'>www.med.nu.ac.th</a></p>
                <hr style='border: none; border-top: 1px solid rgba(0,0,0,0.1); margin: 15px 0;'>
                <p style='font-size: 11px; opacity: 0.8; margin: 5px 0;'>อีเมลฉบับนี้ส่งโดยระบบอัตโนมัติ กรุณาอย่าตอบกลับ</p>
            </div>
        </div>
    </body>
    </html>
    ";
}
?>
