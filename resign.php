?<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบฟอร์มขอยุติการปฏิบัติงานแพทย์นอกเวลา</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* 🔒 บังคับฟอนต์ 12px ทั่วทั้งแผ่นกระดาษ */
        body, html, p, span, div, td, th, label, input, textarea { 
            font-family: 'Sarabun', sans-serif !important; 
            font-size: 13px !important; /* ปรับเป็น 13px ให้จดหมายดูไม่อึดอัดเกินไปสำหรับฟอร์มสั้น */
            color: #000 !important;
        }
        
        body { 
            background-color: #f4f6f9 !important;
            margin: 0;
            padding: 30px 0; 
        }
        
        /* จำลองขนาด A4 */
        .a4-container { 
            background-color: #ffffff;
            width: 210mm; 
            min-height: 297mm; 
            margin: 0 auto;
            padding: 25mm 20mm; 
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            position: relative;
            box-sizing: border-box;
        }
        
        /* สไตล์ช่องกรอกแบบเส้นประ */
        .input-line { 
            border: none !important; 
            border-bottom: 1px dotted #333 !important; 
            background: transparent !important;
            padding: 0 5px; 
            outline: none;
        }
        
        .input-line:focus { border-bottom: 1px solid #dc3545 !important; }
        
        /* ล้างสีพื้นหลัง Autofill ของเบราว์เซอร์ */
        input:-webkit-autofill, input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #ffffff inset !important;
            box-shadow: 0 0 0 30px #ffffff inset !important;
            -webkit-text-fill-color: #000000 !important;
        }

        .indent-custom {
            text-indent: 2.5cm;
            text-align: justify;
        }

        .approval-section { display: flex; justify-content: space-between; margin-top: 30px; }
        .approval-box { width: 48%; border: 1px solid #333; padding: 20px; min-height: 220px; font-size: 15px; position: relative; }
        .approval-title { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 15px; }
        /* ตั้งค่าการพิมพ์ */
        @media print {
            @page { size: A4 portrait; margin: 0; }
            body { background: #fff !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .a4-container { 
                box-shadow: none; margin: 0; width: 100%; max-width: 100%; 
                padding-top: 25mm !important; padding-left: 15mm !important; padding-right: 15mm !important;
            }
            .input-line { border-bottom: 1px dotted #000 !important; background: transparent !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .approval-section, .approval-box { page-break-inside: avoid !important; }
        }
    </style>
</head>
<body>

   <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3 mb-4 no-print fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="images/nuhlogo.png" alt="Logo" height="50" class="me-3" onerror="this.src='logo_mednu.png'">
                <div class="d-flex flex-column justify-content-center">
                    <span class="fw-bold text-dark" style="font-size: 16px; line-height: 1.2;">ระบบใบสมัครแพทย์นอกเวลา</span> 
                    <small class="text-muted" style="font-size: 12px;">โรงพยาบาลมหาวิทยาลัยนเรศวร</small>
                </div>
            </a>
            
            <div class="d-flex align-items-center">
                <div class="me-3 text-end d-none d-md-block">
                    <small class="text-muted d-block">ยินดีต้อนรับ</small>
                </div>
                <div class="vr me-3 d-none d-md-block" style="height: 80px;"></div>
                <div class="no-print text-center d-flex justify-content-center align-items-center gap-3" style="margin-top: 0px; margin-bottom: 0px;">
                    <button type="button" class="btn btn-success fw-bold d-flex align-items-center py-2 px-4 fs-6" onclick="window.print()">
                        <span class="me-2">🖨️</span> พิมพ์ใบสมัคร
                    </button>                    
                    <button type="submit" form="resignForm" class="btn btn-danger fw-bold d-flex align-items-center py-2 px-4 fs-6">
                        <span class="me-2">🛑</span> ส่งเรื่องขอยุติการปฏิบัติงาน
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <div class="a4-container">
        
        <div class="text-center mb-4">
            <img src="logo_mednu.png" alt="คณะแพทยศาสตร์ มน." height="75" onerror="this.src='images/nuhlogo.png'">
            <div style="font-size: 16px !important; font-weight: bold; margin-top: 15px;">
                แบบฟอร์มแจ้งความประสงค์ขอยุติการปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ<br>
                โรงพยาบาลมหาวิทยาลัยนเรศวร คณะแพทยศาสตร์ มหาวิทยาลัยนเรศวร
            </div>
        </div>

        <form id="resignForm" method="POST" action="submit_resign.php" autocomplete="off">
            
            <div style="margin-left: 55%; margin-bottom: 25px; line-height: 2;">
                <div class="d-flex align-items-end">
                    <span>เขียนที่</span>
                    <input type="text" name="write_at" class="input-line text-center" style="flex-grow: 1;"  required>
                </div>
                <div class="d-flex align-items-end mt-1">
                    <span>วันที่</span>
                    <input type="text" name="write_day" class="input-line text-center" style="width: 40px;">
                    <span class="mx-1">เดือน</span>
                    <input type="text" name="write_month" class="input-line text-center" style="width: 100px;">
                    <span class="mx-1">พ.ศ.</span>
                    <input type="text" name="write_year" class="input-line text-center" style="width: 60px;">
                </div>
            </div>

            <div style="line-height: 2; margin-bottom: 30px;">
                <div class="d-flex">
                    <div style="width: 8%; font-weight: bold;">เรื่อง</div>
                    <div style="flex-grow: 1;">ขอยุติการปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ</div>
                </div>
                <div class="d-flex mt-1">
                    <div style="width: 8%; font-weight: bold;">เรียน</div>
                    <div style="flex-grow: 1;">คณบดีคณะแพทยศาสตร์ (ผ่านผู้อำนวยการโรงพยาบาลมหาวิทยาลัยนเรศวร)</div>
                </div>
            </div>

            <div style="line-height: 2.4;">
                <div class="indent-custom">
                    ด้วย ข้าพเจ้า 
                    <input type="text" name="doctor_name" class="input-line text-center" style="width: 240px;" placeholder="ชื่อ-นามสกุล " required>
                    ตำแหน่ง
                    <input type="text" name="position" class="input-line text-center" style="width: 180px;" required>
                </div>
                <div>
                    สังกัดภาควิชา/หน่วยงาน 
                    <input type="text" name="department" class="input-line text-center" style="width: 280px;" required>
                    ซึ่งได้รับอนุมัติให้เข้าปฏิบัติงาน
                </div>
                <div>
                    ในคลินิกพิเศษนอกเวลาราชการ โรงพยาบาลมหาวิทยาลัยนเรศวร นั้น
                </div>
                
                <div class="indent-custom mt-2">
                    บัดนี้ ข้าพเจ้ามีความประสงค์ที่จะ <strong>ขอยุติการปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ</strong> เนื่องจาก
                </div>
                <div class="d-flex align-items-end w-100">
                    <input type="text" name="reason" class="input-line" style="flex-grow: 1;" required>
                </div>
                <div class="d-flex align-items-end w-100 mt-2">
                    <span>โดยขอให้มีผลตั้งแต่วันที่</span>
                    <input type="text" name="effective_day" class="input-line text-center mx-1" style="width: 50px;">
                    <span>เดือน</span>
                    <input type="text" name="effective_month" class="input-line text-center mx-1" style="width: 120px;">
                    <span>พ.ศ.</span>
                    <input type="text" name="effective_year" class="input-line text-center mx-1" style="width: 70px;">
                    <span>เป็นต้นไป</span>
                </div>
                
                <div class="indent-custom mt-4">
                    จึงเรียนมาเพื่อโปรดพิจารณาอนุมัติ และมอบหมายเจ้าหน้าที่ดำเนินการในส่วนที่เกี่ยวข้องต่อไป
                </div>
            </div>

            <div style="margin-left: 45%; margin-top: 50px; text-align: center; line-height: 2.2;">
                <div>ขอแสดงความนับถือ</div>
                <div class="d-flex align-items-end justify-content-center" style="margin-top: 30px;">
                    <span>(ลงชื่อ)</span>
                    <input type="text" name="app_sign" class="input-line text-center" style="width: 220px;">
                </div>
                <div class="d-flex align-items-end justify-content-center">
                    <span>(</span>
                    <input type="text" name="app_fullname" class="input-line text-center" style="width: 240px; font-weight: bold;">
                    <span>)</span>
                </div>
                <div class="d-flex align-items-end justify-content-center">
                    <span>วันที่</span>
                    <input type="text" name="app_day" class="input-line text-center mx-1" style="width: 40px;">
                    <span>/</span>
                    <input type="text" name="app_month" class="input-line text-center mx-1" style="width: 90px;">
                    <span>/</span>
                    <input type="text" name="app_year" class="input-line text-center mx-1" style="width: 60px;">
                </div>
            </div>

                                   <div class="approval-section" style="display: flex; flex-wrap: wrap; justify-content: space-between; margin-top: 30px;">
                <!-- กล่อง Admin -->
                <div class="approval-box" style="width: 48%; border: 1px solid #333; padding: 20px; font-size: 15px; margin-bottom: 20px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div class="approval-title" style="text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 15px;">สำหรับเจ้าหน้าที่ผู้รับเอกสาร</div>
                        
                        <div class="mb-2">
                            <label><input type="checkbox" disabled style="transform: scale(0.9);"> เอกสารครบถ้วน</label>
                        </div>
                        
                        <div class="mb-2 w-100">
                            <label style="display: block; margin-bottom: 5px;">
                                <input type="checkbox" disabled style="transform: scale(0.9);"> เอกสารไม่ครบถ้วน เนื่องจาก
                            </label>
                            <textarea class="form-control" rows="2" style="width: 100%; resize: none; border: 1px solid #ced4da; border-radius: 4px; background-color: transparent;" readonly placeholder="ระบุเหตุผล (ถ้ามี)"></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-2" style="text-align: center; line-height: 1.8;">
                        <div class="d-flex align-items-end justify-content-center">
                            <span style="white-space: nowrap;">ลงชื่อ</span>
                            <input type="text" class="input-line text-center" style="width: 160px; border-bottom: 1px dotted #000;" readonly>
                        </div>
                        <div class="text-muted" style="font-size: 11px;">( เจ้าหน้าที่ผู้รับตรวจสอบผ่านระบบ )</div>
                        
                        <div class="d-flex align-items-end justify-content-center mt-1">
                            <span style="white-space: nowrap;">วันที่</span>
                            <input type="text" class="input-line text-center" style="width: 30px; border-bottom: 1px dotted #000;" readonly>
                            <span class="mx-1">/</span>
                            <input type="text" class="input-line text-center" style="width: 70px; border-bottom: 1px dotted #000;" readonly>
                            <span class="mx-1">/</span>
                            <input type="text" class="input-line text-center" style="width: 45px; border-bottom: 1px dotted #000;" readonly>
                        </div>
                    </div>
                </div>

                <!-- กล่อง Dept Head -->
                <div class="approval-box" style="width: 48%; border: 1px solid #333; padding: 20px; font-size: 15px; margin-bottom: 20px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div class="approval-title" style="text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 15px;">สำหรับหัวหน้าภาควิชา</div>
                        
                        <div class="mb-2">
                            <label><input type="checkbox" disabled style="transform: scale(0.9);"> เห็นควรอนุมัติ</label>
                        </div>
                        
                        <div class="mb-2 w-100">
                            <label style="display: block; margin-bottom: 5px;">
                                <input type="checkbox" disabled style="transform: scale(0.9);"> ไม่เห็นควรอนุมัติ เนื่องจาก
                            </label>
                            <textarea class="form-control" rows="2" style="width: 100%; resize: none; border: 1px solid #ced4da; border-radius: 4px; background-color: transparent;" readonly placeholder="ระบุเหตุผล (ถ้ามี)"></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-2" style="text-align: center; line-height: 1.8;">
                        <div class="d-flex align-items-end justify-content-center">
                            <span style="white-space: nowrap;">ลงชื่อ</span>
                            <input type="text" class="input-line text-center" style="width: 160px; border-bottom: 1px dotted #000;" readonly>
                        </div>
                        <div class="text-muted" style="font-size: 11px;">( หัวหน้าภาควิชาอนุมัติผ่านระบบ )</div>
                        
                        <div class="d-flex align-items-end justify-content-center mt-1">
                            <span style="white-space: nowrap;">วันที่</span>
                            <input type="text" class="input-line text-center" style="width: 30px; border-bottom: 1px dotted #000;" readonly>
                            <span class="mx-1">/</span>
                            <input type="text" class="input-line text-center" style="width: 70px; border-bottom: 1px dotted #000;" readonly>
                            <span class="mx-1">/</span>
                            <input type="text" class="input-line text-center" style="width: 45px; border-bottom: 1px dotted #000;" readonly>
                        </div>
                    </div>
                </div>

                <!-- กล่อง Director -->
                <div class="approval-box" style="width: 100%; border: 1px solid #333; padding: 20px; font-size: 15px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div class="approval-title" style="text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 15px;">สำหรับผู้มีอำนาจอนุมัติ</div>
                        
                        <div class="mb-2">
                            <label><input type="checkbox" disabled style="transform: scale(0.9);"> เห็นควรอนุมัติ</label>
                        </div>
                        
                        <div class="mb-2 w-100">
                            <label style="display: block; margin-bottom: 5px;">
                                <input type="checkbox" disabled style="transform: scale(0.9);"> ไม่อนุมัติ เนื่องจาก
                            </label>
                            <textarea class="form-control" rows="2" style="width: 100%; resize: none; border: 1px solid #ced4da; border-radius: 4px; background-color: transparent;" readonly placeholder="ระบุเหตุผล (ถ้ามี)"></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-2" style="text-align: center; line-height: 1.8;">
                        <div class="d-flex align-items-end justify-content-center">
                            <span style="white-space: nowrap;">ลงชื่อ</span>
                            <input type="text" class="input-line text-center" style="width: 160px; border-bottom: 1px dotted #000;" readonly>
                        </div>
                        <div class="text-muted" style="font-size: 11px;">( อนุมัติผ่านระบบอิเล็กทรอนิกส์ )</div>
                        
                        <div class="d-flex align-items-end justify-content-center mt-1">
                            <span style="white-space: nowrap;">วันที่</span>
                            <input type="text" class="input-line text-center" style="width: 30px; border-bottom: 1px dotted #000;" readonly>
                            <span class="mx-1">/</span>
                            <input type="text" class="input-line text-center" style="width: 70px; border-bottom: 1px dotted #000;" readonly>
                            <span class="mx-1">/</span>
                            <input type="text" class="input-line text-center" style="width: 45px; border-bottom: 1px dotted #000;" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    </div>

<script>
/**
 * ป้องกันการกดส่งฟอร์มซ้ำ โดยปิดการใช้งานปุ่ม Submit และแสดง Spinner ขณะรอส่งข้อมูล
 */
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            let btn = this.querySelector('button[type="submit"]');
            if (btn) {
                setTimeout(() => {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> กำลังประมวลผล...';
                }, 10);
            }
        });
    });
});
</script>
</body>
</html>
