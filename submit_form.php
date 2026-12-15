<?php
session_start();
require_once 'db_config.php';
require_once 'mailer.php';
$app_config = get_app_config();

// อีเมลตามที่ผู้ใช้กำหนดจาก config.local.php
$admin_email = $app_config['notify']['admin_email'] ?? '';
$director_email = $app_config['notify']['director_email'] ?? '';
$login_url = rtrim($app_config['app_url'] ?? '', '/') . '/login.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // ตั้งค่าโฟลเดอร์สำหรับเก็บไฟล์
    $upload_dir = "uploads/"; 
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $allowed_types = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
    $file_fields = ['doctor_photo', 'doc_license', 'doc_citizen', 'doc_house_reg'];
    $uploaded_paths = [];

    // อัปโหลดไฟล์ไว้ใน Server แม้ว่าในตาราง internal จะไม่มีคอลัมน์เก็บ path ก็ตาม (เผื่อไว้ดูในโฟลเดอร์)
    foreach ($file_fields as $field) {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] == 0) {
            $file_type = $_FILES[$field]['type'];
            if (in_array($file_type, $allowed_types)) {
                $ext_map = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/jpg' => 'jpg', 'image/png' => 'png'];
                $ext = $ext_map[$file_type] ?? 'bin';
                $new_file_name = "internal_" . $field . "_" . time() . "_" . rand(1000, 9999) . "." . $ext;
                $destination = $upload_dir . $new_file_name;
                if (move_uploaded_file($_FILES[$field]['tmp_name'], $destination)) {
                    $uploaded_paths[$field] = $destination;
                }
            }
        }
    }

    // 1. รับค่าจากฟอร์ม
    $doc_username   = $_SESSION['username'] ?? 'unknown';
    $title          = $_POST['title'] ?? '';
    $doc_fullname   = trim($title . $_POST['doctor_name'] . ' ' . $_POST['doctor_surname']);
    
    // จัดการ specialty
    $specialty = isset($_POST['apply_pos']) ? $_POST['apply_pos'] : '';
    if ($specialty === 'อื่นๆ' && !empty($_POST['apply_pos_other'])) {
        $specialty = $_POST['apply_pos_other'];
    }

    // จัดการ dept_info (รวมข้อมูลตึก ชั้น เบอร์)
    $dept = $_POST['department'] ?? '';
    $building = $_POST['building'] ?? '';
    $floor = $_POST['floor'] ?? '';
    $internal_phone = $_POST['internal_phone'] ?? '';
    $dept_info = "ภาควิชา/หน่วยงาน: $dept, ตึก: $building, ชั้น: $floor, โทร: $internal_phone";

    $wish_schedule = $_POST['work_time'] ?? '';
    $status = 'pending'; // เริ่มต้นที่ส่งให้ Admin
    
    // เอาที่อยู่ไฟล์แนบมารวมกับข้อมูลฟอร์ม
    $_POST = array_merge($_POST, $uploaded_paths);

    // บันทึกข้อมูลฟอร์มทั้งหมดเป็น JSON
    $form_data = json_encode($_POST, JSON_UNESCAPED_UNICODE);

    // 2. บันทึกลงตาราง extratime_app_internal
    $sql = "INSERT INTO extratime_app_internal 
            (doc_username, doc_fullname, specialty, dept_info, wish_schedule, status, created_at, form_data) 
            VALUES (?, ?, ?, ?, ?, ?, GETDATE(), ?)";
            
    $params = array($doc_username, $doc_fullname, $specialty, $dept_info, $wish_schedule, $status, $form_data);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // 3. ส่งอีเมลแจ้งเตือนไปยัง Admin
    $subject  = "[แจ้งเตือน] ใบสมัครใหม่จากแพทย์ภายในโรงพยาบาล";
    $content = "
        <table style='width: 100%; border-collapse: collapse; margin-bottom: 20px;'>
            <tr><td style='padding: 10px 0; width: 35%; color: #666; font-weight: bold;'>ชื่อ-นามสกุล:</td><td style='padding: 10px 0; color: #333;'>{$doc_fullname}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>ตำแหน่ง/สาขา:</td><td style='padding: 10px 0; color: #333;'>{$specialty}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>สังกัด:</td><td style='padding: 10px 0; color: #333;'>{$dept_info}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>เวลาที่ประสงค์ปฏิบัติงาน:</td><td style='padding: 10px 0; color: #333;'>{$wish_schedule}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>สถานะ:</td><td style='padding: 10px 0; color: #333;'>รอเจ้าหน้าที่ผู้รับเอกสาร (pending_admin)</td></tr>
        </table>
        <div style='background-color: #f9f9f9; border-radius: 6px; padding: 15px; font-size: 13px; color: #666; margin-top: 20px;'>
            Username ผู้แจ้ง: {$doc_username}
        </div>
        <div style='text-align: center; margin-top: 30px;'>
            <a href='{$login_url}' style='display: inline-block; background-color: #008c52; color: #ffffff !important; text-decoration: none; padding: 12px 25px; border-radius: 6px; font-weight: bold; font-size: 16px;'>ตรวจสอบใบสมัคร</a>
        </div>
    ";
    
    $message = get_email_template("รายละเอียดใบสมัครใหม่ (ภายใน)", $content);

    // ส่งอีเมลโดยใช้ PHPMailer
    send_email($admin_email, $subject, $message);

    // 4. แสดงผลลัพธ์
    echo "<div style='text-align:center; margin-top:50px; font-family:Sarabun, sans-serif;'>";
    echo "<h2>🎉 ส่งใบสมัครสำเร็จเรียบร้อยแล้ว!</h2>";
    echo "<p>ระบบได้ส่งอีเมลแจ้งเตือนไปยังเจ้าหน้าที่ ($admin_email) เพื่อตรวจสอบเรียบร้อยแล้ว</p>";
    echo "<br><a href='dashboard_internal.php' style='color:#008c52; font-weight:bold;'>กลับสู่หน้า Dashboard</a>";
    echo "</div>";
}
?>