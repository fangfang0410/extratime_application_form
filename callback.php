<?php
// 1. ตั้งค่า Session ให้รองรับการข้าม Protocol และระบุ Path ให้ชัดเจน
ini_set('session.cookie_path', '/research_mednu/'); 
ini_set('session.cookie_samesite', 'Lax'); 
session_start();

require_once 'db_config.php';
$app_config = get_app_config();

// 1. รับค่า (ใช้ $_POST ตามผล Debug ที่เราเช็คกัน)
$username = $_POST['username'] ?? null;
$token = $_POST['token'] ?? null;
$client_id = $app_config['sso']['client_id'] ?? '';

if (!$username || !$token) {
    header("Location: login.php?error=no_data");
    exit();
}

// 2. ตรวจสอบ Token กับ API
$api_base_url = $app_config['sso']['api_base_url'] ?? '';
$api_url = $api_base_url . "?username=" . urlencode($username) . "&client_id=" . urlencode($client_id);

$curl_options = array(
    CURLOPT_URL => $api_url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => array(
        "Authorization: Bearer $token"
    ),
);

$ca_bundle = __DIR__ . '/certs/cacert.pem';
if (is_file($ca_bundle)) {
    $curl_options[CURLOPT_CAINFO] = $ca_bundle;
    $curl_options[CURLOPT_SSL_VERIFYPEER] = true;
    $curl_options[CURLOPT_SSL_VERIFYHOST] = 2;
}

$curl = curl_init();
curl_setopt_array($curl, $curl_options);

$response = curl_exec($curl);
$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$curl_error = curl_error($curl);
curl_close($curl);

// 3. ตรวจสอบผลลัพธ์
if ($http_code === 200) {
    $result = json_decode($response, true);
    
    // ดึงชื่อ-นามสกุล (รองรับทั้ง firstName/lastName และ thaifname/thailname)
    $firstName = $result[0]['firstName'] ?? $result[0]['thaifname'] ?? '';
    $lastName  = $result[0]['lastName']  ?? $result[0]['thailname']  ?? '';
    $fullname  = trim($firstName . " " . $lastName);
    
    if (empty($fullname)) { $fullname = $username; }

    // --- ตรวจสอบสิทธิ์จาก Database ---
    $role = 'doctor'; 
    $sql = "SELECT role, full_name FROM extratime_app_users WHERE username = ?";
    $params = array($username);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt && $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $role = $row['role'];
        if (!empty($row['full_name']) && $row['full_name'] !== $username) {
            $fullname = $row['full_name'];
        }
        @file_put_contents('callback_debug.txt', "Found user in DB: role=$role, fullname_db=" . $row['full_name'] . ", final_fullname=$fullname\n", FILE_APPEND);
    } else {
        // หากไม่มีในระบบ ให้ Insert เป็น doctor พื้นฐาน
        $insert_sql = "INSERT INTO extratime_app_users (username, full_name, role) VALUES (?, ?, ?)";
        $insert_params = array($username, $fullname, 'doctor');
        sqlsrv_query($conn, $insert_sql, $insert_params);
        @file_put_contents('callback_debug.txt', "Did not find user, inserted: $username, $fullname\n", FILE_APPEND);
    }

    // --- บันทึกข้อมูลลง Session ---
    $_SESSION['username'] = $username;
    $_SESSION['fullname'] = $fullname;
    $_SESSION['role'] = $role;

    if ($role === 'admin' || $role === 'director' || $role === 'dept_head') {
        $redirect_to = "dashboard_admin.php";
    } else {
        $redirect_to = "dashboard_internal.php";
    }

    // บังคับให้เขียน Session ลงไฟล์ทันทีก่อนหน้าจอจะเปลี่ยน
    session_write_close(); 

} else {
    // ถ้า Verify ไม่ผ่าน ให้หยุดดูสาเหตุ (Debug)
    header('Content-Type: text/html; charset=UTF-8');
    echo "<h3>Verify Failed!</h3>";
    echo "HTTP Code: " . htmlspecialchars((string)$http_code) . "<br>";
    if (!empty($curl_error)) {
        echo "cURL Error: " . htmlspecialchars($curl_error) . "<br>";
    }
    echo "API Response: " . htmlspecialchars((string)$response);
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบสำเร็จ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="card p-5 text-center" style="max-width: 400px;">
        <div class="mb-4">
            <div class="spinner-border text-success" style="width: 3rem; height: 3rem;" role="status"></div>
        </div>
        <h3 class="text-success mb-3">เข้าสู่ระบบสำเร็จ</h3>
        <p class="text-muted">ยินดีต้อนรับคุณ<br><strong class="text-dark"><?php echo htmlspecialchars($fullname); ?></strong></p>
        <p class="small text-secondary mt-2">กำลังพาคุณไปยังหน้าหลัก...</p>
    </div>
    <script>
        // หน่วงเวลา 2 วินาทีหลังแสดงผลเข้าสู่ระบบสำเร็จ แล้วนำทางไปยังหน้าหลักตามสิทธิ์ของผู้ใช้
        setTimeout(function() {
            window.location.href = "<?php echo $redirect_to; ?>";
        }, 2000);
    </script>
</body>
</html>
