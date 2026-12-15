<?php
session_start();
require_once 'db_config.php';
require_once 'mailer.php';
$app_config = get_app_config();
$login_url = rtrim($app_config['app_url'] ?? '', '/') . '/login.php';

$app_id = $_GET['id'] ?? '';
$app_type = $_GET['type'] ?? 'internal'; // 'internal', 'external', 'resign'

// [Self-Healing] อัปเดตชื่อจริงจาก DB หาก Session ยังค้างเป็น Username
if (!empty($_SESSION['username']) && !empty($_SESSION['fullname']) && $_SESSION['fullname'] === $_SESSION['username']) {
    $stmt_heal = sqlsrv_query($conn, "SELECT full_name FROM extratime_app_users WHERE username = ?", array($_SESSION['username']));
    if ($stmt_heal && $row_heal = sqlsrv_fetch_array($stmt_heal, SQLSRV_FETCH_ASSOC)) {
        if (!empty($row_heal['full_name']) && $row_heal['full_name'] !== $_SESSION['username']) {
            $_SESSION['fullname'] = $row_heal['full_name'];
        }
    }
}

$user_role = $_SESSION['role'] ?? ''; 

$back_url = 'dashboard_internal.php';
if ($user_role === 'admin' || $user_role === 'director' || $user_role === 'dept_head') {
    $back_url = 'dashboard_admin.php';
} elseif ($app_type === 'external') {
    $back_url = 'dashboard_external.php';
}

// การกำหนดตารางฐานข้อมูลและหัวข้ออีเมลตามประเภทใบสมัคร
$table_name = 'extratime_app_internal';
$subject_prefix = 'ใบสมัครปฏิบัติงาน (ภายใน)';
if ($app_type === 'external') {
    $table_name = 'extratime_app_external';
    $subject_prefix = 'ใบสมัครปฏิบัติงาน (ภายนอก)';
} elseif ($app_type === 'resign') {
    $table_name = 'extratime_app_resignations';
    $subject_prefix = 'ใบขอยุติการปฏิบัติงาน';
}

// อีเมลผู้มีอำนาจอนุมัติ (Director) จาก config.local.php
$director_email = $app_config['notify']['director_email'] ?? '';

// ดึงข้อมูลใบสมัครขึ้นมาเพื่อใช้ข้อมูลต่างๆ (เช่น อีเมล)
$app_data = null;
if (!empty($app_id)) {
    $sql_select = "SELECT * FROM $table_name WHERE id = ?";
    $stmt_select = sqlsrv_query($conn, $sql_select, array($app_id));
    if ($stmt_select) {
        $app_data = sqlsrv_fetch_array($stmt_select, SQLSRV_FETCH_ASSOC);
    }
}

// หาอีเมลหมอจาก form_data
$doctor_email = "doctor_applicant@nu.ac.th"; // Default fallback
if ($app_data && !empty($app_data['form_data'])) {
    $form_json = json_decode($app_data['form_data'], true);
    if (!empty($form_json['email_address'])) {
        $doctor_email = $form_json['email_address'];
    } elseif (!empty($form_json['contact_email'])) {
        $doctor_email = $form_json['contact_email'];
    }
}
// ถ้าไม่มีอีเมลในฟอร์ม แต่เป็นแพทย์ภายในที่มี username ให้ใช้อีเมลมหาวิทยาลัย
if ($doctor_email === "doctor_applicant@nu.ac.th" && !empty($app_data['doc_username'])) {
    $doctor_email = $app_data['doc_username'] . "@nu.ac.th";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['decision'])) {
    $decision = $_POST['decision'];
    $reject_reason = $_POST['reject_reason'] ?? 'ไม่ระบุเหตุผล';
    $sign_name = !empty($_POST['sign_name']) ? $_POST['sign_name'] : ($_SESSION['fullname'] ?? 'System');

    if ($decision === 'approve') {
        if ($user_role === 'admin') {
            $sql_update = "UPDATE $table_name SET status = 'admin_pass', admin_comment = '-', admin_sign = ? WHERE id = ?";
            sqlsrv_query($conn, $sql_update, array($sign_name, $app_id));

            // ไม่ต้องส่งอีเมลหา Director ในขั้นตอนนี้ (ส่งตอนหัวหน้าภาคอนุมัติแล้วเท่านั้น)
            
            echo "<script>alert('บันทึกผลตรวจสอบเรียบร้อยแล้ว (รอหัวหน้าภาคพิจารณา)'); window.location.href='dashboard_admin.php';</script>";
            exit;

        } elseif ($user_role === 'dept_head' || ($user_role === 'director' && $app_data['status'] === 'admin_pass')) {
            $sql_update = "UPDATE $table_name SET status = 'dept_head_pass', dept_head_comment = '-', dept_head_sign = ? WHERE id = ?";
            $stmt = sqlsrv_query($conn, $sql_update, array($sign_name, $app_id));
            if ($stmt === false) {
                die("SQL Error (approve): " . print_r(sqlsrv_errors(), true));
            }

            $subject = "[แจ้งเตือน] {$subject_prefix} รอผู้อำนวยการอนุมัติ";
            $content = "<p>เรียน ผู้อำนวยการ/ผู้มีอำนาจอนุมัติ,</p><p>มี {$subject_prefix} หมายเลขคำขอ: <b>{$app_id}</b> ได้ผ่านการพิจารณาจากหัวหน้าภาควิชาแล้ว</p><p>กรุณาเข้าสู่ระบบเพื่อพิจารณาอนุมัติขั้นสุดท้าย</p><br><a href='{$login_url}' style='display: inline-block; background-color: #008c52; color: #ffffff !important; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: bold;'>เข้าสู่ระบบเพื่อตรวจสอบ</a>";
            $message = get_email_template("รอผู้อำนวยการอนุมัติ", $content);
            send_email($director_email, $subject, $message);

            echo "<script>alert('บันทึกผลพิจารณาเรียบร้อยแล้ว (รอผู้มีอำนาจอนุมัติ)'); window.location.href='dashboard_admin.php';</script>";
            exit;

        } elseif ($user_role === 'director') {
            $sql_update = "UPDATE $table_name SET status = 'approved', approver_comment = '-', approver_sign = ? WHERE id = ?";
            sqlsrv_query($conn, $sql_update, array($sign_name, $app_id));

            $subject = "[แจ้งผลการพิจารณา] {$subject_prefix} ได้รับการอนุมัติแล้ว";
            $content = "<p>เรียน แพทย์ผู้ยื่นคำขอ,</p><p>{$subject_prefix} หมายเลขคำขอ: <b>{$app_id}</b> ของท่าน <b>ได้รับการอนุมัติแล้ว</b></p><br><a href='{$login_url}' style='display: inline-block; background-color: #008c52; color: #ffffff !important; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: bold;'>เข้าสู่ระบบเพื่อตรวจสอบ</a>";
            $message = get_email_template("แจ้งผลการอนุมัติ", $content);
            send_email($doctor_email, $subject, $message);

            echo "<script>alert('ผู้มีอำนาจอนุมัติเรียบร้อย!'); window.location.href='dashboard_admin.php';</script>";
            exit;
        }

    } elseif ($decision === 'reject') {
        $is_dept_step = ($user_role === 'dept_head' || ($user_role === 'director' && $app_data['status'] === 'admin_pass'));
        $comment_field = ($user_role === 'admin') ? 'admin_comment' : ($is_dept_step ? 'dept_head_comment' : 'approver_comment');
        $sign_field = ($user_role === 'admin') ? 'admin_sign' : ($is_dept_step ? 'dept_head_sign' : 'approver_sign');

        $sql_update = "UPDATE $table_name SET status = 'rejected', $comment_field = ?, $sign_field = ? WHERE id = ?";
        $stmt = sqlsrv_query($conn, $sql_update, array("ไม่อนุมัติ เนื่องจาก: $reject_reason", $sign_name, $app_id));
        if ($stmt === false) {
            die("SQL Error (reject): " . print_r(sqlsrv_errors(), true));
        }

        $subject = "[แจ้งผลการพิจารณา] {$subject_prefix} ถูกปฏิเสธ/ไม่อนุมัติ";
        $content = "<p>เรียน แพทย์ผู้ยื่นคำขอ,</p><p>{$subject_prefix} หมายเลขคำขอ: <b>{$app_id}</b> ของท่าน <b>ไม่ได้รับการอนุมัติ</b></p><p><b>เหตุผล:</b> {$reject_reason}</p><br><a href='{$login_url}' style='display: inline-block; background-color: #d9534f; color: #ffffff !important; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: bold;'>เข้าสู่ระบบเพื่อตรวจสอบ</a>";
        $message = get_email_template("ไม่อนุมัติ", $content);
        send_email($doctor_email, $subject, $message);

        echo "<script>alert('บันทึกการไม่อนุมัติเรียบร้อยแล้ว!'); window.location.href='dashboard_admin.php';</script>";
        exit;
    }
}

?>
<?php
// โหลด View ตามประเภท
if ($app_data) {
    if ($app_type === 'internal') {
        include 'admin_view_internal.php';
    } elseif ($app_type === 'external') {
        include 'admin_view_external.php';
    } elseif ($app_type === 'resign') {
        include 'admin_view_resign.php';
    } else {
        echo "<h3 style='text-align:center; margin-top: 50px;'>ไม่พบรูปแบบใบสมัครนี้</h3>";
    }
} else {
    echo "<h3 style='text-align:center; margin-top: 50px; color: red;'>ไม่พบข้อมูลใบสมัครในระบบ</h3>";
}
?>