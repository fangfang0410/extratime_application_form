<?php
ini_set('session.cookie_path', '/research_mednu/'); 
ini_set('session.cookie_samesite', 'Lax'); 
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'db_config.php';

$user_role = $_SESSION['role'] ?? '';

// สร้าง Query ดึงข้อมูลจาก 3 ตารางมารวมกัน
$sql = "
    SELECT id, doc_fullname, created_at, status, 'internal' AS app_type, CAST(id AS varchar(50)) AS app_number FROM extratime_app_internal
    UNION ALL
    SELECT id, doc_fullname, created_at, status, 'external' AS app_type, app_number FROM extratime_app_external
    UNION ALL
    SELECT id, doc_fullname, created_at, status, 'resign' AS app_type, CAST(id AS varchar(50)) AS app_number FROM extratime_app_resignations
    ORDER BY created_at DESC
";
$stmt = sqlsrv_query($conn, $sql);

$pending_items = [];
$history_items = [];

$count_internal = 0;
$count_external = 0;
$count_resign = 0;
$count_pending = 0;

if ($stmt) {
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        // นับสถิติ
        if ($row['app_type'] === 'internal') $count_internal++;
        if ($row['app_type'] === 'external') $count_external++;
        if ($row['app_type'] === 'resign') $count_resign++;
        
        $status = $row['status'];
        
        // แยก Pending กับ History ตาม Role
        $is_pending = false;
        if ($user_role === 'admin' && $status === 'pending') {
            $is_pending = true;
        } elseif ($user_role === 'dept_head' && $status === 'admin_pass') {
            $is_pending = true;
        } elseif ($user_role === 'director' && ($status === 'dept_head_pass' || $status === 'admin_pass')) {
            $is_pending = true;
        }

        if ($is_pending) {
            $pending_items[] = $row;
            $count_pending++;
        } else {
            $history_items[] = $row;
        }
    }
}

/**
 * แปลงรหัสสถานะของใบคำขอเป็นข้อความภาษาไทยและคลาส CSS สำหรับ Badge
 *
 * @param string $status สถานะในฐานข้อมูล (pending, admin_pass, dept_head_pass, approved, rejected)
 * @return array{label: string, class: string} อาร์เรย์ประกอบด้วย 'label' และ 'class'
 */
function getStatusLabel($status) {
    switch ($status) {
        case 'pending': return ['label' => 'รอเจ้าหน้าที่ผู้รับเอกสารตรวจสอบ', 'class' => 'bg-warning text-dark status-badge'];
        case 'admin_pass': return ['label' => 'รอหัวหน้าภาคพิจารณา', 'class' => 'bg-info text-dark status-badge'];
        case 'dept_head_pass': return ['label' => 'รอผู้มีอำนาจอนุมัติ', 'class' => 'bg-primary text-white status-badge'];
        case 'approved': return ['label' => 'อนุมัติแล้ว', 'class' => 'bg-success status-badge'];
        case 'rejected': return ['label' => 'ไม่อนุมัติ', 'class' => 'bg-danger status-badge'];
        default: return ['label' => $status, 'class' => 'bg-secondary text-dark status-badge'];
    }
}

/**
 * แปลงรหัสประเภทใบคำขอเป็นชื่อภาษาไทยสำหรับแสดงผลในตาราง
 *
 * @param string $type ประเภทใบคำขอ (internal, external, resign)
 * @return string ชื่อประเภทคำขอภาษาไทย
 */
function getTypeLabel($type) {
    switch ($type) {
        case 'internal': return 'แพทย์ภายใน';
        case 'external': return 'แพทย์ภายนอก';
        case 'resign': return 'ขอยุติหน้าที่';
        default: return $type;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ระบบจัดการใบสมัครแพทย์นอกเวลา</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {font-family: 'Sarabun', sans-serif; background-color: #f4f6f9; margin: 0;padding-top: 80px;}
        .admin-table th {background-color: #f8f9fa; color: #495057; font-weight: 600; white-space: nowrap;}
        .admin-table td { vertical-align: middle;}
        .stat-card { transition: transform 0.2s, box-shadow 0.2s; border-radius: 12px; border: none; color: #ffffff !important; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 18px rgba(0,0,0,0.15) !important; }
        .stat-card .card-title { color: rgba(255, 255, 255, 0.9) !important; font-weight: 500; font-size: 0.95rem; }
        .bg-green-internal { background: linear-gradient(135deg, #34642d 25%, #ffffff 100%); }
        .bg-green-external { background: linear-gradient(135deg, #34642d 25%, #ffffff 100%); }
        .bg-green-resign { background: linear-gradient(135deg, #34642d 25%, #ffffff 100%); }
        .bg-green-pending { background: linear-gradient(135deg, #34642d 25%, #ffffff 100%); }
        .status-badge { padding: 6px 12px; border-radius: 50px; font-size: 12px; font-weight: bold;}
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3 fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="dashboard_admin.php">
                <img src="logo_mednu.png" alt="Logo" height="50" class="me-3" onerror="this.src='images/nuhlogo.png'">
                <div class="d-flex flex-column justify-content-center">
                    <span class="fw-bold text-dark" style="font-size: 1.2rem; line-height: 1.2;">ระบบบริการแพทย์นอกเวลา (ผู้ดูแลระบบ)</span> 
                    <small class="text-muted" style="font-size: 0.75rem;">โรงพยาบาลมหาวิทยาลัยนเรศวร</small>
                </div>
            </a>
            
            <div class="d-flex align-items-center">
                <div class="me-3 text-end d-none d-md-block">
                    <small class="text-muted d-block">ยินดีต้อนรับ (<?php echo htmlspecialchars(strtoupper($user_role)); ?>)</small>
                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username'] ?? 'ไม่ระบุชื่อ'); ?></span>
                </div>
                <div class="vr me-3 d-none d-md-block" style="height: 30px;"></div>
                <div>
                    <a href="logout.php" class="btn btn-outline-danger fw-bold py-2 px-3 btn-sm">ออกจากระบบ</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 my-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0">รายการคำขอการอนุมัติ</h4>
            <div class="text-muted small">ข้อมูลอัปเดตล่าสุด: <?php echo date('d/m/Y H:i'); ?></div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3" style="cursor: pointer;" onclick="filterTable('internal')">
                <div class="card stat-card bg-green-internal shadow-sm h-100" data-filter="internal">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">ใบสมัครแพทย์ภายใน</h6>
                                <h2 class="fw-bold mb-0"><?php echo $count_internal; ?> <span class="fs-6 fw-normal">รายการ</span></h2>
                            </div>
   
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3" style="cursor: pointer;" onclick="filterTable('external')">
                <div class="card stat-card bg-green-external shadow-sm h-100" data-filter="external">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">ใบสมัครแพทย์ภายนอก</h6>
                                <h2 class="fw-bold mb-0"><?php echo $count_external; ?> <span class="fs-6 fw-normal">รายการ</span></h2>
                            </div>
          
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3" style="cursor: pointer;" onclick="filterTable('resign')">
                <div class="card stat-card bg-green-resign shadow-sm h-100" data-filter="resign">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">ใบยุติการปฏิบัติงาน</h6>
                                <h2 class="fw-bold mb-0"><?php echo $count_resign; ?> <span class="fs-6 fw-normal">รายการ</span></h2>
                            </div>
     
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3" style="cursor: pointer;" onclick="filterTable('pending')">
                <div class="card stat-card bg-green-pending shadow-sm h-100" data-filter="pending">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">รอตรวจสอบ/อนุมัติ</h6>
                                <h2 class="fw-bold mb-0"><?php echo $count_pending; ?> <span class="fs-6 fw-normal">รายการ</span></h2>
                            </div>
        
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white pt-3 pb-0 border-bottom">
                <ul class="nav nav-tabs border-bottom-0" id="adminTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold text-primary" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                            🔴 รายการรอตรวจสอบ/อนุมัติ (<?php echo count($pending_items); ?>)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold text-muted" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">
                            ✅ ประวัติการดำเนินการ (<?php echo count($history_items); ?>)
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body p-0">
                <div class="tab-content" id="adminTabsContent">
                    
                    <div class="tab-pane fade show active" id="pending" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover admin-table mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th class="ps-4" style="width: 10%;">รหัสคำขอ</th>
                                        <th style="width: 15%;">วันที่ส่งข้อมูล</th>
                                        <th style="width: 25%;">ชื่อ-นามสกุล แพทย์</th>
                                        <th style="width: 20%;">ประเภทคำขอ</th>
                                        <th style="width: 15%;">สถานะปัจจุบัน</th>
                                        <th class="text-center pe-4" style="width: 15%;">จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pending_items as $item): ?>
                                        <?php $st = getStatusLabel($item['status']); ?>
                                        <tr class="data-row" data-type="<?php echo htmlspecialchars($item['app_type']); ?>" data-status="pending">
                                            <td class="ps-4 text-muted fw-bold"><?php echo htmlspecialchars($item['app_number']); ?></td>
                                            <td><?php echo $item['created_at'] ? $item['created_at']->format('d/m/Y H:i') : '-'; ?></td>
                                            <td><?php echo htmlspecialchars($item['doc_fullname']); ?></td>
                                            <td><?php echo getTypeLabel($item['app_type']); ?></td>
                                            <td><span class="badge <?php echo $st['class']; ?>"><?php echo $st['label']; ?></span></td>
                                            <td class="text-center pe-4">
                                                <a href="admin_review.php?type=<?php echo urlencode($item['app_type']); ?>&id=<?php echo urlencode($item['id']); ?>" class="btn btn-sm btn-outline-primary">ตรวจใบสมัคร</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="empty-row" style="<?php echo count($pending_items) > 0 ? 'display: none;' : ''; ?>">
                                        <td colspan="6" class="text-center py-4 text-muted">ไม่มีรายการตามตัวกรอง</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="history" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover admin-table mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th class="ps-4" style="width: 10%;">รหัสคำขอ</th>
                                        <th style="width: 15%;">วันที่ส่งข้อมูล</th>
                                        <th style="width: 25%;">ชื่อ-นามสกุล แพทย์</th>
                                        <th style="width: 20%;">ประเภทคำขอ</th>
                                        <th style="width: 15%;">สถานะสิ้นสุด</th>
                                        <th class="text-center pe-4" style="width: 15%;">จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($history_items as $item): ?>
                                        <?php $st = getStatusLabel($item['status']); ?>
                                        <tr class="data-row" data-type="<?php echo htmlspecialchars($item['app_type']); ?>" data-status="history">
                                            <td class="ps-4 text-muted fw-bold"><?php echo htmlspecialchars($item['app_number']); ?></td>
                                            <td><?php echo $item['created_at'] ? $item['created_at']->format('d/m/Y H:i') : '-'; ?></td>
                                            <td><?php echo htmlspecialchars($item['doc_fullname']); ?></td>
                                            <td><?php echo getTypeLabel($item['app_type']); ?></td>
                                            <td><span class="badge <?php echo $st['class']; ?>"><?php echo $st['label']; ?></span></td>
                                            <td class="text-center pe-4">
                                                <a href="admin_review.php?type=<?php echo urlencode($item['app_type']); ?>&id=<?php echo urlencode($item['id']); ?>" class="btn btn-sm btn-outline-secondary">ดูรายละเอียด</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="empty-row" style="<?php echo count($history_items) > 0 ? 'display: none;' : ''; ?>">
                                        <td colspan="6" class="text-center py-4 text-muted">ไม่มีรายการตามตัวกรอง</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    let currentFilter = 'all';

    /**
     * กรองรายการคำขอในตาราง (ทั้งแท็บ Pending และ History) ตามการ์ดสถิติที่ผู้ใช้คลิก
     * หากคลิกการ์ดเดิมซ้ำจะยกเลิกตัวกรองและกลับมาแสดงทุกรายการ
     *
     * @param {string} filterType ประเภทตัวกรอง ('internal', 'external', 'resign', 'pending', 'all')
     */
    function filterTable(filterType) {
        if (currentFilter === filterType) {
            currentFilter = 'all'; // Toggle off if clicked again
        } else {
            currentFilter = filterType;
        }
        
        // Update visual feedback on cards (dim unselected cards)
        document.querySelectorAll('.stat-card').forEach(card => {
            if (currentFilter === 'all' || card.getAttribute('data-filter') === currentFilter) {
                card.style.opacity = '1';
                card.style.transform = 'scale(1)';
            } else {
                card.style.opacity = '0.5';
                card.style.transform = 'scale(0.98)';
            }
        });

        // Filter rows in both tables
        document.querySelectorAll('table tbody').forEach(tbody => {
            let visibleCount = 0;
            const rows = tbody.querySelectorAll('tr.data-row');
            
            rows.forEach(row => {
                let show = false;
                if (currentFilter === 'all') {
                    show = true;
                } else if (currentFilter === 'pending') {
                    show = (row.getAttribute('data-status') === 'pending');
                } else {
                    show = (row.getAttribute('data-type') === currentFilter);
                }
                
                row.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });
            
            // Show or hide empty row message
            let emptyRow = tbody.querySelector('.empty-row');
            if (emptyRow) {
                emptyRow.style.display = (visibleCount === 0) ? '' : 'none';
            }
        });

        // If 'pending' is clicked, automatically switch to pending tab
        if (currentFilter === 'pending') {
            let pendingTab = new bootstrap.Tab(document.querySelector('#pending-tab'));
            pendingTab.show();
        }
    }
    </script>
</body>
</html>