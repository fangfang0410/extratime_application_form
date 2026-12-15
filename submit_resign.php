<?php
session_start();
require_once 'db_config.php';
require_once 'mailer.php';
$app_config = get_app_config();

// อีเมลตามที่ผู้ใช้กำหนดจาก config.local.php
$admin_email = $app_config['notify']['admin_email'] ?? '';
$login_url = rtrim($app_config['app_url'] ?? '', '/') . '/login.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. รับค่าจากฟอร์ม
    $doctor_type    = 'internal'; // สมมติว่าเป็นแพทย์ภายใน
    $ref_user_id    = $_SESSION['username'] ?? 'unknown';
    $doc_fullname   = trim($_POST['doctor_name'] ?? '');
    $position       = trim($_POST['position'] ?? '');
    $reason         = trim($_POST['reason'] ?? '');
    
    // แปลงวันที่ให้อยู่ในรูปแบบที่ SQL Server สามารถบันทึกได้ (YYYY-MM-DD)
    $effective_day   = $_POST['effective_day'] ?? '01';
    $effective_month = $_POST['effective_month'] ?? '01';
    $effective_year  = $_POST['effective_year'] ?? date('Y');
    
    // ถ้ากรอกปี พ.ศ. มาให้แปลงเป็น ค.ศ.
    if ($effective_year > 2500) {
        $effective_year -= 543;
    }
    
    // แปลงชื่อเดือนภาษาไทยเป็นตัวเลข
    $thai_months = [
        "มกราคม" => 1, "กุมภาพันธ์" => 2, "มีนาคม" => 3,
        "เมษายน" => 4, "พฤษภาคม" => 5, "มิถุนายน" => 6,
        "กรกฎาคม" => 7, "สิงหาคม" => 8, "กันยายน" => 9,
        "ตุลาคม" => 10, "พฤศจิกายน" => 11, "ธันวาคม" => 12,
        "ม.ค." => 1, "ก.พ." => 2, "มี.ค." => 3,
        "เม.ย." => 4, "พ.ค." => 5, "มิ.ย." => 6,
        "ก.ค." => 7, "ส.ค." => 8, "ก.ย." => 9,
        "ต.ค." => 10, "พ.ย." => 11, "ธ.ค." => 12
    ];
    $month_num = intval($effective_month);
    if ($month_num === 0 && isset($thai_months[trim($effective_month)])) {
        $month_num = $thai_months[trim($effective_month)];
    }
    if ($month_num === 0) { $month_num = 1; }
    
    $day_num = intval($effective_day);
    if ($day_num === 0) { $day_num = 1; }

    $effective_date = sprintf("%04d-%02d-%02d", $effective_year, $month_num, $day_num);
    // ถ้ารูปแบบไม่ถูกต้อง ให้ใช้วันที่ปัจจุบันแทน
    if (!checkdate($month_num, $day_num, intval($effective_year))) {
        $effective_date = date('Y-m-d');
    }

    $status = 'pending';

    // บันทึกข้อมูลฟอร์มทั้งหมดเป็น JSON
    $form_data = json_encode($_POST, JSON_UNESCAPED_UNICODE);

    // 2. เชื่อมต่อ Database และบันทึกข้อมูล
    $sql = "INSERT INTO extratime_app_resignations 
            (doctor_type, ref_user_id, doc_fullname, position, reason, effective_date, status, created_at, form_data) 
            VALUES (?, ?, ?, ?, ?, ?, ?, GETDATE(), ?)";
            
    $params = array($doctor_type, $ref_user_id, $doc_fullname, $position, $reason, $effective_date, $status, $form_data);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // 3. ส่งอีเมลแจ้งเตือน Admin
    $subject  = "[แจ้งเตือน] ขอยุติการปฏิบัติงานคลินิกพิเศษนอกเวลา";
    
    $content = "
        <table style='width: 100%; border-collapse: collapse; margin-bottom: 20px;'>
            <tr><td style='padding: 10px 0; width: 35%; color: #666; font-weight: bold;'>ชื่อ-นามสกุล:</td><td style='padding: 10px 0; color: #333;'>{$doc_fullname}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>ตำแหน่ง:</td><td style='padding: 10px 0; color: #333;'>{$position}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>เหตุผล:</td><td style='padding: 10px 0; color: #333;'>{$reason}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>ขอให้มีผลตั้งแต่วันที่:</td><td style='padding: 10px 0; color: #333;'>{$effective_day}/{$effective_month}/{$effective_year}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>สถานะ:</td><td style='padding: 10px 0; color: #333;'>รอเจ้าหน้าที่ผู้รับเอกสาร (pending)</td></tr>
        </table>
        <div style='text-align: center; margin-top: 30px;'>
            <a href='{$login_url}' style='display: inline-block; background-color: #dc3545; color: #ffffff !important; text-decoration: none; padding: 12px 25px; border-radius: 6px; font-weight: bold; font-size: 16px;'>ตรวจสอบใบสมัคร</a>
        </div>
    ";
    
    $message = get_email_template("แจ้งขอยุติการปฏิบัติงาน", $content);

    // ส่งอีเมลโดยใช้ PHPMailer
    send_email($admin_email, $subject, $message);

    // 4. แสดงผลลัพธ์
    echo "<div style='text-align:center; margin-top:50px; font-family:Sarabun, sans-serif;'>";
    echo "<h2>🎉 ส่งแบบฟอร์มขอยุติปฏิบัติงานสำเร็จเรียบร้อยแล้ว!</h2>";
    echo "<p>ระบบได้ส่งอีเมลแจ้งเตือนไปยังเจ้าหน้าที่ตรวจสอบเรียบร้อยแล้ว</p>";
    echo "<br><a href='index.php' style='color:#008c52; font-weight:bold;'>กลับสู่หน้าหลัก</a>";
    echo "</div>";
}
?>
