?<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ใบสมัครปฏิบัติงานแพทย์นอกเวลา (สำหรับแพทย์ภายนอกโรงพยาบาล)</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* 1. บังคับฟอนต์พื้นฐาน และช่อง Input ทุกประเภทให้ยอมสยบที่ 12px */
        body, html, p, span, div, td, th, label, input, textarea {  font-family: 'Sarabun', sans-serif !important; font-size: 12px !important; color: #000 !important;}
        body { background-color: #f4f6f9 !important;margin: 0;padding: 30px 0; }
        /* จำลองขนาดหน้ากระดาษ A4 บนหน้าเว็บ */
        .a4-container {  background-color: #ffffff; width: 210mm; min-height: 297mm;  margin: 0 auto; padding: 35mm 20mm 20mm 20mm;  box-shadow: 0 0 15px rgba(0,0,0,0.1); position: relative; box-sizing: border-box; }
        .form-header { text-align: center; margin-bottom: 25px; } 
        .form-title { font-weight: bold; margin-top: 10px; line-height: 1.4; }
        .section-title { font-weight: bold; margin-top: 15px; margin-bottom: 10px; border-bottom: 1px solid #ddd; padding-bottom: 3px; }
        /* สไตล์ช่องกรอกแบบเส้นประ */
        .input-line {  border: none !important;  border-bottom: 1px dotted #333 !important;  background: transparent !important; padding: 0 5px; outline: none;}
        .input-line:focus { border-bottom: 1px solid #000000 !important; }
        .label { font-weight: 600; }
        /* โครงสร้างกล่องพิจารณาด้านล่าง */
        .approval-section { display: flex; justify-content: space-between; margin-top: 30px; }
        .approval-box { width: 48%; border: 1px solid #333; padding: 15px; min-height: 220px; font-size: 15px; position: relative; }
        .approval-title { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 15px; }
        @media print {
        body {  background: #fff !important; padding: 0 !important;  }
        .no-print {  display: none !important; }
        /* 🔒 เดิมทีคุณตั้ง padding: 0; ทำให้ข้อความชนขอบ ให้แก้เป็นแบบนี้เพื่อให้ตอนพิมพ์จริงกระเถิบลงมาสวยๆ */
        .a4-container {  box-shadow: none;  margin: 0; width: 100%;  max-width: 100%; 
            /* ดันข้อความด้านบนลงมา 15 มิลลิเมตร และเว้นระยะซ้ายขวาไม่ให้ตัวหนังสือติดขอบกระดาษ */
            padding-top: 15mm !important;  padding-left: 10mm !important; padding-right: 10mm !important;}
        .input-line {  border-bottom: 1px dotted #000 !important; background: transparent !important;  -webkit-print-color-adjust: exact;  print-color-adjust: exact; }
        .approval-section { page-break-inside: avoid; }
        }
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            /* ใช้เงาสีขาวถมทับแทนระบบสีของเบราว์เซอร์ */
            -webkit-box-shadow: 0 0 0 30px #ffffff inset !important;
            box-shadow: 0 0 0 30px #ffffff inset !important;
            /* ล็อกสีตัวอักษรให้เป็นสีดำเข้มตามฟอร์ม */
            -webkit-text-fill-color: #000000 !important;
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
                        <span class="me-2"></span> พิมพ์ใบสมัคร
                    </button>
                    
                    <button type="submit" form="externalForm" class="btn btn-primary fw-bold d-flex align-items-center py-2 px-4 fs-6">
                        <span class="me-2"></span> ส่งใบสมัครเข้าระบบ
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <form id="externalForm" method="POST" action="submit_external.php" enctype="multipart/form-data">
        <div class="a4-container">
            
            <div style="margin-left: 50%; margin-bottom: 25px; line-height: 2;">
                <div class="d-flex align-items-end">
                    <span>เขียนที่</span>
                    <input type="text" name="write_at" class="input-line text-center" style="flex-grow: 1;"  required>
                </div>
                <div class="d-flex align-items-end mt-2">
                    <span>วันที่</span>
                    <input type="text" name="write_day" class="input-line text-center" style="width: 40px;">
                    <span class="mx-1">เดือน</span>
                    <input type="text" name="write_month" class="input-line text-center" style="width: 100px;" >
                    <span class="mx-1">พ.ศ.</span>
                    <input type="text" name="write_year" class="input-line text-center" style="width: 60px;" >
                </div>
            </div>

            <div class="doc-title-section mb-4">
                <div class="row g-0 mb-2">
                    <div style="width: 8%"><strong>เรื่อง</strong></div>
                    <div style="width: 92%">ขอความอนุเคราะห์ปฏิบัติงาน ณ คลินิกพิเศษนอกเวลาราชการ โรงพยาบาลมหาวิทยาลัยนเรศวร</div>
                </div>
                <div class="row g-0 mb-3">
                    <div style="width: 8%"><strong>เรียน</strong></div>
                    <div style="width: 92%">คณบดีคณะแพทยศาสตร์ (ผ่านผู้อำนวยการโรงพยาบาลมหาวิทยาลัยนเรศวร)</div>
                </div>
                
                <div class="row g-0">
                    <div style="width: 15%"><strong>สิ่งที่ส่งมาด้วย</strong></div>
                    <div style="width: 85%">
                        ๑. สำเนาใบอนุญาตประกอบวิชาชีพเวชกรรม พร้อมรับรองสำเนาถูกต้อง จำนวน ๑ ฉบับ<br>
                        ๒. สำเนาวุฒิบัตร/อนุมัติบัตรแสดงความรู้ความชำนาญในการประกอบวิชาชีพเวชกรรมสาขา...<br>
                        พร้อมรับรองสำเนาถูกต้อง <span class="float-end">จำนวน ๑ ฉบับ</span><br>
                        ๓. สำเนาบัตรประจำตัวประชาชน พร้อมรับรองสำเนาถูกต้อง <span class="float-end">จำนวน ๑ ฉบับ</span><br>
                        ๔. สำเนาบัญชีธนาคาร พร้อมรับรองสำเนาถูกต้อง <span class="float-end">จำนวน ๑ ฉบับ</span>
                    </div>
                </div>
            </div>

            <div class="line-height-custom" style="line-height: 2.3; font-size: 16px !important;">
                <div class="indent-custom" style="text-indent: 2cm; text-align: justify;">
                    ด้วย ข้าพเจ้า นายแพทย์/แพทย์หญิง 
                    <input type="text" name="doctor_name" class="input-line text-center" style="width: 250px;" required>
                    เป็นผู้ได้รับวุฒิบัตร/อนุมัติ
                </div>
                <div>
                    บัตร เพื่อแสดงความรู้ความชำนาญในการประกอบวิชาชีพเวชกรรม สาขา 
                    <input type="text" name="doctor_specialty" class="input-line text-center" style="width: 280px;" required>
                </div>
                <div class="text-start">
                    มีความประสงค์ที่จะนำความรู้ความสามารถและประสบการณ์ทางวิชาชีพ เพื่อสนับสนุนภารกิจด้านบริการทาง
                    การแพทย์ รวมถึงสนับสนุนภารกิจให้บริการตรวจรักษาผู้ป่วย ณ คลินิกพิเศษนอกเวลาราชการ ของทาง
                    โรงพยาบาลมหาวิทยาลัยนเรศวร คณะแพทยศาสตร์ ทั้งนี้ ข้าพเจ้ามีความพร้อมและยินดีเข้าปฏิบัติงานตามรายละเอียด ดังนี้
                </div>
                <div style="padding-left: 2cm;">
                    ๑. วัน/เวลาที่ประสงค์ปฏิบัติงาน : วัน (จ-อา) 
                    <input type="text" name="wish_days" class="input-line text-center" style="width: 110px;"  required>
                    เวลา 
                    <input type="text" name="wish_times" class="input-line text-center" style="width: 110px;"  required>
                    น.
                </div>
                <div style="padding-left: 2cm;">
                    ๒. ระยะเวลาการปฏิบัติงาน: ตั้งแต่วันที่ 
                    <input type="text" name="start_day" class="input-line text-center" style="width: 40px;" >
                    เดือน 
                    <input type="text" name="start_month" class="input-line text-center" style="width: 90px;" >
                    พ.ศ. 
                    <input type="text" name="start_year" class="input-line text-center" style="width: 55px;">
                    เป็นต้นไป
                </div>
                
                <div class="indent-custom mt-3">
                    จึงเรียนมาเพื่อโปรดพิจารณาอนุมัติ
                </div>
            </div>

            <div style="margin-left: 45%; margin-top: 40px; text-align: center; line-height: 2.2;">
                <div>ขอแสดงความนับถือ</div>
                <div class="d-flex align-items-end justify-content-center" style="margin-top: 25px;">
                    <span>(ลงชื่อ)</span>
                    <input type="text" name="app_sign" class="input-line text-center" style="width: 220px;" >
                </div>
                <div class="d-flex align-items-end justify-content-center">
                    <span>(</span>
                    <input type="text" name="app_fullname" class="input-line text-center" style="width: 240px; font-weight: bold;" >
                    <span>)</span>
                </div>
            </div>

            <div class="mt-4" style="line-height: 2;">
                <div><strong>ข้อมูลติดต่อ:</strong></div>
                <div class="d-flex align-items-end" style="width: 320px;">
                    <span style="white-space: nowrap;">โทร:</span>
                    <input type="text" name="contact_phone" class="input-line ps-2" style="flex-grow: 1;" required>
                </div>
                <div class="d-flex align-items-end" style="width: 320px;">
                    <span style="white-space: nowrap;">อีเมล:</span>
                    <input type="text" name="contact_email" class="input-line ps-2" style="flex-grow: 1;" required>
                </div>
            </div>

    </div> <div class="a4-container ">
        
        <h5 class="fw-bold text-decoration-underline">ส่วนแนบไฟล์เอกสารประกอบการสมัคร</h5>
        <p class="text-danger small mb-4">* รองรับเฉพาะไฟล์รูปภาพ (PNG, JPEG) หรือไฟล์ PDF เท่านั้น</p>

        <div class="ps-2 mb-5">
            
            <div class="row align-items-center mb-4">
                <div class="col-md-7">
                    <span class="fw-bold d-block">1. สำเนาใบอนุญาตประกอบวิชาชีพเวชกรรม (ใบ ว.)</span>
                    <small class="text-muted">ต้องทำการเซ็นรับรองสำเนาถูกต้องก่อนสแกนส่ง</small>
                </div>
                <div class="col-md-5 no-print">
                    <input type="file" name="upload_doc_v" class="form-control" accept="application/pdf, image/*" required>
                </div>
            </div>

            <div class="row align-items-center mb-4">
                <div class="col-md-7">
                    <span class="fw-bold d-block">2. สำเนาวุฒิบัตร / อนุมัติบัตรแสดงความรู้ความชำนาญ</span>
                    <small class="text-muted">สำเนาใบประกาศสาขาเฉพาะทางของแพทย์ผู้สมัคร</small>
                </div>
                <div class="col-md-5 no-print">
                    <input type="file" name="upload_doc_cert" class="form-control" accept="application/pdf, image/*" required>
                </div>
            </div>

            <div class="row align-items-center mb-4">
                <div class="col-md-7">
                    <span class="fw-bold d-block">3. สำเนาบัตรประจำตัวประชาชน</span>
                    <small class="text-muted">ตรวจสอบความชัดเจนของรูปหน้าและเลข 13 หลัก</small>
                </div>
                <div class="col-md-5 no-print">
                    <input type="file" name="upload_doc_idcard" class="form-control" accept="application/pdf, image/*" required>
                </div>
            </div>

            <div class="row align-items-center mb-4">
                <div class="col-md-7">
                    <span class="fw-bold d-block">4. สำเนาสมุดบัญชีธนาคาร (หน้าแรก)</span>
                    <small class="text-muted">สำหรับใช้ในการโอนเงินค่าตอบแทนเบี้ยเลี้ยงนอกเวลา</small>
                </div>
                <div class="col-md-5 no-print">
                    <input type="file" name="upload_doc_bank" class="form-control" accept="application/pdf, image/*" required>
                </div>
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
