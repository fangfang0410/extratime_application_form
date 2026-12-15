<?php
ini_set('session.cookie_path', '/research_mednu/'); 
ini_set('session.cookie_samesite', 'Lax'); 
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'db_config.php';

$username = $_SESSION['username'] ?? '';
$history_data = [];

if ($username !== '') {
    // ดึงประวัติใบสมัครภายใน
    $sql_internal = "SELECT id, N'ใบสมัครแพทย์ใน รพ.' as doc_type, created_at, status FROM extratime_app_internal WHERE doc_username = ?";
    $stmt1 = sqlsrv_query($conn, $sql_internal, array($username));
    if ($stmt1) {
        while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
            $row['type_key'] = 'internal';
            $history_data[] = $row;
        }
    }

    // ดึงประวัติใบยุติ
    $sql_resign = "SELECT id, N'ใบยุติการเป็นแพทย์นอกเวลา' as doc_type, created_at, status FROM extratime_app_resignations WHERE doc_username = ?";
    $stmt2 = sqlsrv_query($conn, $sql_resign, array($username));
    if ($stmt2) {
        while ($row = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_ASSOC)) {
            $row['type_key'] = 'resign';
            $history_data[] = $row;
        }
    }

    // เรียงลำดับจากใหม่ไปเก่า
    usort($history_data, function($a, $b) {
        return $b['created_at'] <=> $a['created_at'];
    });
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าแรก - ระบบใบสมัครแพทย์นอกเวลา</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding-top: 90px; /* ดันเนื้อหาลงมาเพราะเมนูติด Fixed-top */
        }
        
        .menu-card {
            transition: all 0.2s ease-in-out;
            border: none;
            border-radius: 12px;
        }
        
        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1) !important;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: bold;
        }
        
        /* สไตล์ตารางประวัติ */
        .history-table th {
            background-color: #f8f9fa;
            color: #495057;
            font-weight: 600;
        }
        
        .history-table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3 fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <img src="logo_mednu.png" alt="Logo" height="50" class="me-3" onerror="this.src='images/nuhlogo.png'">
                <div class="d-flex flex-column justify-content-center">
                    <span class="fw-bold text-dark" style="font-size: 1.2rem; line-height: 1.2;">ระบบบริการแพทย์นอกเวลา</span> 
                    <small class="text-muted" style="font-size: 0.75rem;">โรงพยาบาลมหาวิทยาลัยนเรศวร</small>
                </div>
            </a>
            
            <div class="d-flex align-items-center">
                <div class="me-3 text-end d-none d-md-block">
                    <small class="text-muted d-block">ยินดีต้อนรับ</small>
                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username'] ?? 'ไม่ระบุชื่อ'); ?></span>
                </div>
                <div class="vr me-3 d-none d-md-block" style="height: 30px;"></div>
                <div>
                    <a href="logout.php" class="btn btn-outline-danger fw-bold py-2 px-3 btn-sm">ออกจากระบบ</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        
        <div class="row mb-4">
            <div class="col-100">
                <p class="text-muted">กรุณาเลือกบริการที่ต้องการ หรือติดตามสถานะคำขอใบสมัครของท่านด้านล่าง</p>
            </div>
        </div>

        <div class="row g-3 mb-5">
            
            <div class="col-md-4">
                <div class="card menu-card shadow-sm h-100 bg-white">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <div>
              
                            <h5 class="card-title fw-bold text-dark mb-2">ใบสมัครแพทย์ในโรงพยาบาล</h5>
                            <p class="card-text text-muted small">สำหรับแพทย์ภายในโรงพยาบาลมหาวิทยาลัยนเรศวร ยื่นขอลงเวรปฏิบัติงานคลินิกพิเศษนอกเวลา</p>
                        </div>
                        <a href="index.php" class="btn btn-success fw-bold w-100 mt-3 py-2">เริ่มกรอกใบสมัคร</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card menu-card shadow-sm h-100 bg-white">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <div>
                     
                            <h5 class="card-title fw-bold text-dark mb-2">ใบยุติการเป็นแพทย์นอกเวลา</h5>
                            <p class="card-text text-muted small">สำหรับแพทย์ที่ประสงค์จะขอยกเลิก งดปฏิบัติหน้าที่ หรือแจ้งลาออกจากการปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ</p>
                        </div>
                        <a href="resign.php" class="btn btn-danger fw-bold w-100 mt-3 py-2">ยื่นขอยุติหน้าที่</a>
                    </div>
                </div>
            </div>

        </div>

        <div class="card shadow-sm border-0 bg-white">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark"> ประวัติการยื่นคำขอและสถานะการอนุมัติ</h5>
                <span class="badge bg-light text-dark border fw-normal">ข้อมูลล่าสุด</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover history-table mb-0">
                        <thead>
                            <tr class="text-nowrap">
                                <th class="ps-4" style="width: 10%;">เลขที่คำขอ</th>
                                <th style="width: 25%;">ประเภทเอกสาร</th>
                                <th style="width: 20%;">วันที่ยื่นคำขอ</th>
                                <th style="width: 25%;">ความคืบหน้าของสายอนุมัติ</th>
                                <th class="text-center pe-4" style="width: 20%;">จัดการเอกสาร</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($history_data)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        ไม่มีข้อมูลประวัติคำขอในระบบ
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($history_data as $row): 
                                    $status = $row['status'];
                                    if ($status === 'pending') {
                                        $status_html = '<span class="badge bg-warning text-dark status-badge">รอเจ้าหน้าที่ผู้รับเอกสารตรวจสอบ</span>';
                                    } elseif ($status === 'admin_pass') {
                                        $status_html = '<span class="badge bg-info text-dark status-badge">รอหัวหน้าภาคพิจารณา</span>';
                                    } elseif ($status === 'dept_head_pass') {
                                        $status_html = '<span class="badge bg-primary text-white status-badge">รอผู้มีอำนาจอนุมัติ</span>';
                                    } elseif ($status === 'approved') {
                                        $status_html = '<span class="badge bg-success status-badge">อนุมัติแล้ว</span>';
                                    } elseif ($status === 'rejected') {
                                        $status_html = '<span class="badge bg-danger status-badge">ไม่อนุมัติ / ตีกลับ</span>';
                                    } else {
                                        $status_html = '<span class="badge bg-secondary status-badge">ไม่ทราบสถานะ</span>';
                                    }
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold"><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['doc_type']); ?></td>
                                    <td><?php echo $row['created_at'] ? $row['created_at']->format('d/m/Y H:i') : '-'; ?></td>
                                    <td><?php echo $status_html; ?></td>
                                    <td class="text-center pe-4">
                                        <a href="admin_review.php?type=<?php echo $row['type_key']; ?>&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary" target="_blank">ดูเอกสาร</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                </div>
        </div>

    </div>

</body>
</html>