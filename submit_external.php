<?php
session_start();
require_once 'db_config.php';
require_once 'mailer.php';
$app_config = get_app_config();

// อีเมลตามที่ผู้ใช้กำหนดจาก config.local.php
$admin_email = $app_config['notify']['admin_email'] ?? '';
$login_url = rtrim($app_config['app_url'] ?? '', '/') . '/login.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // ตั้งค่าโฟลเดอร์สำหรับเก็บไฟล์
    $upload_dir = "uploads/"; 
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $allowed_types = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
    // ฟิลด์ไฟล์ที่ส่งมาจากฟอร์มภายนอก
    $file_fields = [
        'upload_doc_v' => 'file_license', 
        'upload_doc_cert' => 'file_cert', 
        'upload_doc_idcard' => 'file_idcard', 
        'upload_doc_bank' => 'file_bank'
    ];
    $uploaded_paths = [
        'file_license' => '',
        'file_cert' => '',
        'file_idcard' => '',
        'file_bank' => ''
    ];

    // อัปโหลดไฟล์
    foreach ($file_fields as $post_field => $db_field) {
        if (isset($_FILES[$post_field]) && $_FILES[$post_field]['error'] == 0) {
            $file_type = $_FILES[$post_field]['type'];
            if (in_array($file_type, $allowed_types)) {
                $ext_map = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/jpg' => 'jpg', 'image/png' => 'png'];
                $ext = $ext_map[$file_type] ?? 'bin';
                $new_file_name = "external_" . $db_field . "_" . time() . "_" . rand(1000, 9999) . "." . $ext;
                $destination = $upload_dir . $new_file_name;
                if (move_uploaded_file($_FILES[$post_field]['tmp_name'], $destination)) {
                    $uploaded_paths[$db_field] = $destination;
                }
            }
        }
    }

    // 1. รับค่าจากฟอร์ม
    $app_number     = "EXT-" . date('ym') . "-" . rand(1000, 9999);
    $doc_fullname   = trim($_POST['doctor_name'] ?? '');
    
    // ข้อมูลที่ไม่มีในฟอร์ม แต่ป้องกันตารางไม่ให้เป็น NULL
    $citizen_id     = '-';
    $license_no     = '-';
    $current_hospital = '-';

    $contact_phone  = $_POST['contact_phone'] ?? '';
    $contact_email  = $_POST['contact_email'] ?? '';
    $contact_info   = "โทร: $contact_phone, อีเมล: $contact_email";

    $job_group      = $_POST['doctor_specialty'] ?? '';
    
    $wish_days      = $_POST['wish_days'] ?? '';
    $wish_times     = $_POST['wish_times'] ?? '';
    $wish_schedule  = "วัน $wish_days เวลา $wish_times น.";

    $status = 'pending'; // รอผู้ตรวจสอบเอกสารตรวจสอบเอกสาร
    
    // เอาที่อยู่ไฟล์แนบมารวมกับข้อมูลฟอร์ม
    $_POST = array_merge($_POST, $uploaded_paths);

    // บันทึกข้อมูลฟอร์มทั้งหมดเป็น JSON
    $form_data = json_encode($_POST, JSON_UNESCAPED_UNICODE);

    // 2. บันทึกลงตาราง extratime_app_external
    $sql = "INSERT INTO extratime_app_external 
            (app_number, doc_fullname, citizen_id, license_no, current_hospital, contact_info, job_group, wish_schedule, file_license, file_cert, file_idcard, file_bank, status, created_at, form_data) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, GETDATE(), ?)";
            
    $params = array(
        $app_number, $doc_fullname, $citizen_id, $license_no, $current_hospital, 
        $contact_info, $job_group, $wish_schedule, 
        $uploaded_paths['file_license'], $uploaded_paths['file_cert'], 
        $uploaded_paths['file_idcard'], $uploaded_paths['file_bank'], 
        $status, $form_data
    );
    
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // 3. ส่งอีเมลแจ้งเตือน Admin
    $subject  = "[แจ้งเตือน] ใบสมัครใหม่จากแพทย์ภายนอกโรงพยาบาล ($app_number)";
    $content = "
        <table style='width: 100%; border-collapse: collapse; margin-bottom: 20px;'>
            <tr><td style='padding: 10px 0; width: 35%; color: #666; font-weight: bold;'>เลขที่ใบสมัคร:</td><td style='padding: 10px 0; color: #333;'>{$app_number}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>ชื่อ-นามสกุล:</td><td style='padding: 10px 0; color: #333;'>{$doc_fullname}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>สาขา/ความเชี่ยวชาญ:</td><td style='padding: 10px 0; color: #333;'>{$job_group}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>เวลาที่ประสงค์ปฏิบัติงาน:</td><td style='padding: 10px 0; color: #333;'>{$wish_schedule}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>ข้อมูลติดต่อ:</td><td style='padding: 10px 0; color: #333;'>{$contact_info}</td></tr>
            <tr><td style='padding: 10px 0; color: #666; font-weight: bold;'>สถานะ:</td><td style='padding: 10px 0; color: #333;'>รอเจ้าหน้าที่ผู้รับเอกสาร (pending_admin)</td></tr>
        </table>
        <div style='background-color: #f9f9f9; border-radius: 6px; padding: 15px; font-size: 13px; color: #666; margin-top: 20px;'>
            กรุณาตรวจสอบเอกสารแนบ (ใบประกอบโรคศิลปะ, วุฒิบัตร, บัตรประชาชน, สมุดบัญชีธนาคาร)
        </div>
        <div style='text-align: center; margin-top: 30px;'>
            <a href='{$login_url}' style='display: inline-block; background-color: #008c52; color: #ffffff !important; text-decoration: none; padding: 12px 25px; border-radius: 6px; font-weight: bold; font-size: 16px;'>ตรวจสอบใบสมัคร</a>
        </div>
    ";
    
    $message = get_email_template("รายละเอียดใบสมัครใหม่ (ภายนอก)", $content);

    // ส่งอีเมลโดยใช้ PHPMailer
    send_email($admin_email, $subject, $message);

    // 4. แสดงผลลัพธ์
    echo "<div style='text-align:center; margin-top:50px; font-family:Sarabun, sans-serif;'>";
    echo "<h2>🎉 ส่งใบสมัครสำเร็จเรียบร้อยแล้ว!</h2>";
    echo "<p>รหัสอ้างอิงใบสมัครของท่านคือ: <b>$app_number</b></p>";
    echo "<p>ระบบได้ส่งอีเมลแจ้งเตือนไปยังเจ้าหน้าที่เพื่อตรวจสอบเอกสารของท่านเรียบร้อยแล้ว หากผลการตรวจสอบเสร็จสิ้น ระบบจะแจ้งให้ท่านทราบทางอีเมล ($contact_email)</p>";
    echo "<br><a href='index_external.php' style='color:#008c52; font-weight:bold;'>กลับสู่หน้าหลัก</a>";
    echo "</div>";
}
?>
