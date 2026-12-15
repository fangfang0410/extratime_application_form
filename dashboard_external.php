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
                </div>
                <div class="vr me-3 d-none d-md-block" style="height: 30px;"></div>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        
        <div class="row mb-4">
            <div class="col-100">
                <p class="text-muted">กรุณาเลือกบริการที่ต้องการด้านล่าง</p>
            </div>
        </div>

        <div class="row g-3 mb-5">

            <div class="col-md-4">
                <div class="card menu-card shadow-sm h-100 bg-white">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <div>
      
                            <h5 class="card-title fw-bold text-dark mb-2">ใบสมัครแพทย์ภายนอกโรงพยาบาล</h5>
                            <p class="card-text text-muted small">สำหรับแพทย์บุคคลภายนอก ที่ต้องการยื่นประวัติและแนบเอกสารเพื่อสมัครเข้าปฏิบัติงานนอกเวลา</p>
                        </div>
                        <a href="index_external.php" class="btn btn-primary fw-bold w-100 mt-3 py-2">เริ่มกรอกใบสมัคร</a>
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



    </div>

</body>
</html>