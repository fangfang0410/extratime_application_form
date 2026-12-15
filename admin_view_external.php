?<?php
// ไฟล์นี้ถูก include มาจาก admin_review.php
$fd = json_decode($app_data['form_data'] ?? '{}', true);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตรวจสอบใบสมัครปฏิบัติงาน (ภายนอก)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px 0; font-size: 13px;}
        input, select, textarea, button, span, label, td {font-family: 'Sarabun', sans-serif !important; }
        .a4-container {  max-width: 850px;  margin: 0 auto 40px auto;  background: #fff;  padding: 50px 60px;  box-shadow: 0 4px 12px rgba(0,0,0,0.08);  box-sizing: border-box;  border-radius: 4px; }
        .page-break { page-break-before: always; }
        .input-line { border: none; border-bottom: 1px dotted #333; background: transparent; padding: 0 5px; font-size: 14px; flex-grow: 1;color: #000;}
        .input-line:focus { outline: none; }
        .approval-section { display: flex; justify-content: space-between; margin-top: 30px; }
        .approval-box { width: 48%; border: 1px solid #333; padding: 20px; min-height: 220px; font-size: 14px; position: relative; }
        .approval-title { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 15px; }
        input.readonly-input, select.readonly-input { pointer-events: none; color: #0056b3 !important; font-weight: bold; }
        @media print {
            body { font-size: 11px !important; padding: 0 !important; margin: 0 !important; background: #fff !important; }
            .a4-container { padding: 0 !important; margin: 0 !important; box-shadow: none !important; max-width: 100% !important; border: none !important; }
            .form-row { margin-bottom: 6px !important; }
            .section-title { margin-top: 12px !important; margin-bottom: 6px !important; font-size: 13px !important; }
            .signature-zone { margin-top: 15px !important; page-break-inside: avoid; }
            .approval-section { margin-top: 15px !important; page-break-inside: avoid; }
            .approval-box { padding: 10px 15px !important; page-break-inside: avoid; }
            .header-table { margin-bottom: 10px !important; }
        }
    </style>
</head>
<body>

    <div class="container text-center mb-3 d-print-none">
        <a href="<?php echo htmlspecialchars($back_url); ?>" class="btn btn-secondary me-2">กลับหน้ารายการ</a>
        <button type="button" class="btn btn-info text-white" onclick="window.print()">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer" viewBox="0 0 16 16" style="margin-bottom: 2px;">
              <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
              <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1"/>
            </svg> พิมพ์เอกสาร
        </button>
    </div>

    <form method="POST">
<div class="a4-container">
        
        <form id="externalForm" method="POST" action="submit_external.php" enctype="multipart/form-data">
            
            <div style="margin-left: 50%; margin-bottom: 25px; line-height: 2;">
                <div class="d-flex align-items-end">
                    <span>เขียนที่</span>
                    <input type="text" name="write_at" class="input-line text-center" style="flex-grow: 1;"  required value="<?= htmlspecialchars($fd['write_at'] ?? '') ?>" readonly class="input-line readonly-input">
                </div>
                <div class="d-flex align-items-end mt-2">
                    <span>วันที่</span>
                    <input type="text" name="write_day" class="input-line text-center" style="width: 40px;" value="<?= htmlspecialchars($fd['write_day'] ?? '') ?>" readonly class="input-line readonly-input">
                    <span class="mx-1">เดือน</span>
                    <input type="text" name="write_month" class="input-line text-center" style="width: 100px;"  value="<?= htmlspecialchars($fd['write_month'] ?? '') ?>" readonly class="input-line readonly-input">
                    <span class="mx-1">พ.ศ.</span>
                    <input type="text" name="write_year" class="input-line text-center" style="width: 60px;"  value="<?= htmlspecialchars($fd['write_year'] ?? '') ?>" readonly class="input-line readonly-input">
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
                    <input type="text" name="doctor_name" class="input-line text-center" style="width: 250px;" required value="<?= htmlspecialchars($fd['doctor_name'] ?? '') ?>" readonly class="input-line readonly-input">
                    เป็นผู้ได้รับวุฒิบัตร/อนุมัติ
                </div>
                <div>
                    บัตร เพื่อแสดงความรู้ความชำนาญในการประกอบวิชาชีพเวชกรรม สาขา 
                    <input type="text" name="doctor_specialty" class="input-line text-center" style="width: 280px;" required value="<?= htmlspecialchars($fd['doctor_specialty'] ?? '') ?>" readonly class="input-line readonly-input">
                </div>
                <div class="text-start">
                    มีความประสงค์ที่จะนำความรู้ความสามารถและประสบการณ์ทางวิชาชีพ เพื่อสนับสนุนภารกิจด้านบริการทาง
                    การแพทย์ รวมถึงสนับสนุนภารกิจให้บริการตรวจรักษาผู้ป่วย ณ คลินิกพิเศษนอกเวลาราชการ ของทาง
                    โรงพยาบาลมหาวิทยาลัยนเรศวร คณะแพทยศาสตร์ ทั้งนี้ ข้าพเจ้ามีความพร้อมและยินดีเข้าปฏิบัติงานตามรายละเอียด ดังนี้
                </div>
                <div style="padding-left: 2cm;">
                    ๑. วัน/เวลาที่ประสงค์ปฏิบัติงาน : วัน (จ-อา) 
                    <input type="text" name="wish_days" class="input-line text-center" style="width: 110px;"  required value="<?= htmlspecialchars($fd['wish_days'] ?? '') ?>" readonly class="input-line readonly-input">
                    เวลา 
                    <input type="text" name="wish_times" class="input-line text-center" style="width: 110px;"  required value="<?= htmlspecialchars($fd['wish_times'] ?? '') ?>" readonly class="input-line readonly-input">
                    น.
                </div>
                <div style="padding-left: 2cm;">
                    ๒. ระยะเวลาการปฏิบัติงาน: ตั้งแต่วันที่ 
                    <input type="text" name="start_day" class="input-line text-center" style="width: 40px;"  value="<?= htmlspecialchars($fd['start_day'] ?? '') ?>" readonly class="input-line readonly-input">
                    เดือน 
                    <input type="text" name="start_month" class="input-line text-center" style="width: 90px;"  value="<?= htmlspecialchars($fd['start_month'] ?? '') ?>" readonly class="input-line readonly-input">
                    พ.ศ. 
                    <input type="text" name="start_year" class="input-line text-center" style="width: 55px;" value="<?= htmlspecialchars($fd['start_year'] ?? '') ?>" readonly class="input-line readonly-input">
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
                    <input type="text" name="app_sign" class="input-line text-center" style="width: 220px;"  value="<?= htmlspecialchars($fd['app_sign'] ?? '') ?>" readonly class="input-line readonly-input">
                </div>
                <div class="d-flex align-items-end justify-content-center">
                    <span>(</span>
                    <input type="text" name="app_fullname" class="input-line text-center" style="width: 240px; font-weight: bold;"  value="<?= htmlspecialchars($fd['app_fullname'] ?? '') ?>" readonly class="input-line readonly-input">
                    <span>)</span>
                </div>
            </div>

            <div class="mt-4" style="line-height: 2;">
                <div><strong>ข้อมูลติดต่อ:</strong></div>
                <div class="d-flex align-items-end" style="width: 320px;">
                    <span style="white-space: nowrap;">โทร:</span>
                    <input type="text" name="contact_phone" class="input-line ps-2" style="flex-grow: 1;" required value="<?= htmlspecialchars($fd['contact_phone'] ?? '') ?>" readonly class="input-line readonly-input">
                </div>
                <div class="d-flex align-items-end" style="width: 320px;">
                    <span style="white-space: nowrap;">อีเมล:</span>
                    <input type="text" name="contact_email" class="input-line ps-2" style="flex-grow: 1;" required value="<?= htmlspecialchars($fd['contact_email'] ?? '') ?>" readonly class="input-line readonly-input">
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
                    <?php if (!empty($fd['file_license'])): ?><a href="<?= htmlspecialchars($fd['file_license']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">📄 ดูเอกสาร</a><?php else: ?><span class="text-muted">ไม่ได้แนบไฟล์</span><?php endif; ?>
                </div>
            </div>

            <div class="row align-items-center mb-4">
                <div class="col-md-7">
                    <span class="fw-bold d-block">2. สำเนาวุฒิบัตร / อนุมัติบัตรแสดงความรู้ความชำนาญ</span>
                    <small class="text-muted">สำเนาใบประกาศสาขาเฉพาะทางของแพทย์ผู้สมัคร</small>
                </div>
                <div class="col-md-5 no-print">
                    <?php if (!empty($fd['file_cert'])): ?><a href="<?= htmlspecialchars($fd['file_cert']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">📄 ดูเอกสาร</a><?php else: ?><span class="text-muted">ไม่ได้แนบไฟล์</span><?php endif; ?>
                </div>
            </div>

            <div class="row align-items-center mb-4">
                <div class="col-md-7">
                    <span class="fw-bold d-block">3. สำเนาบัตรประจำตัวประชาชน</span>
                    <small class="text-muted">ตรวจสอบความชัดเจนของรูปหน้าและเลข 13 หลัก</small>
                </div>
                <div class="col-md-5 no-print">
                    <?php if (!empty($fd['file_idcard'])): ?><a href="<?= htmlspecialchars($fd['file_idcard']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">📄 ดูเอกสาร</a><?php else: ?><span class="text-muted">ไม่ได้แนบไฟล์</span><?php endif; ?>
                </div>
            </div>

            <div class="row align-items-center mb-4">
                <div class="col-md-7">
                    <span class="fw-bold d-block">4. สำเนาสมุดบัญชีธนาคาร (หน้าแรก)</span>
                    <small class="text-muted">สำหรับใช้ในการโอนเงินค่าตอบแทนเบี้ยเลี้ยงนอกเวลา</small>
                </div>
                <div class="col-md-5 no-print">
                    <?php if (!empty($fd['file_bank'])): ?><a href="<?= htmlspecialchars($fd['file_bank']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">📄 ดูเอกสาร</a><?php else: ?><span class="text-muted">ไม่ได้แนบไฟล์</span><?php endif; ?>
                </div>
            </div>

        </div>

        
<!-- ส่วนของ Admin & Director -->
                                    <div class="approval-section" style="display: flex; flex-wrap: wrap; justify-content: space-between; margin-top: 30px;">
                <!-- กล่อง Admin -->
                <div class="approval-box" style="width: 48%; border: 1px solid #333; padding: 20px; font-size: 15px; margin-bottom: 20px; display: flex; flex-direction: column; justify-content: space-between; <?php echo ($user_role === 'admin') ? 'background: #ffffff; border: 1px solid #333; box-shadow: 0 0 10px rgba(0,0,0,0.1);' : 'background: #f8f9fa; opacity: 0.8;'; ?>">
                    <div>
                        <div class="approval-title" style="text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 15px;">สำหรับเจ้าหน้าที่ผู้รับเอกสาร</div>
                        
                        <?php if ($user_role === 'admin' && $app_data['status'] === 'pending'): ?>
                            <div class="mb-3">
                                <label style="cursor: pointer;"><input type="radio" name="decision" value="approve" required style="transform: scale(1.2); margin-right: 5px;"> เอกสารครบถ้วน / ผ่านการตรวจสอบ</label>
                            </div>
                            <div class="mb-3 w-100">
                                <label style="cursor: pointer; display: block; margin-bottom: 5px;">
                                    <input type="radio" name="decision" value="reject" required style="transform: scale(1.2); margin-right: 5px;"> ไม่ครบถ้วน เนื่องจาก
                                </label>
                                <textarea name="reject_reason" class="form-control" rows="2" style="width: 100%; resize: vertical; border: 1px solid #ced4da; border-radius: 4px;" placeholder="ระบุเหตุผล (ถ้ามี)"></textarea>
                            </div>
                        <?php else: ?>
                            <div class="mb-2">
                                <b>ผลการตรวจสอบ:</b> <?php echo $app_data['status'] !== 'pending' ? 'ตรวจสอบแล้ว' : '-'; ?>
                            </div>
                            <div class="mb-2">
                                <b>ความเห็น:</b> <?php echo htmlspecialchars($app_data['admin_comment'] ?? '-'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-2" style="text-align: center; line-height: 1.8;">
                        <div class="d-flex align-items-end justify-content-center">
                            <span style="white-space: nowrap;">ลงชื่อ</span>
                            <input type="text" <?php echo ($user_role === 'admin' && $app_data['status'] === 'pending') ? 'name="sign_name"' : ''; ?> class="input-line text-center readonly-input" style="width: 160px; border-bottom: 1px dotted #000;" value="<?php echo htmlspecialchars(($user_role === 'admin' && $app_data['status'] === 'pending') ? $_SESSION['fullname'] : ($app_data['admin_sign'] ?? '')); ?>" readonly>
                        </div>
                        <div class="text-muted" style="font-size: 11px;">( เจ้าหน้าที่ผู้รับตรวจสอบผ่านระบบ )</div>
                        <?php if ($user_role === 'admin' && $app_data['status'] === 'pending'): ?>
                            <button type="submit" class="btn btn-success mt-3 w-100 font-weight-bold d-print-none">บันทึกผลตรวจสอบ</button>
                        <?php endif; ?>
                    </div>
                </div>

                <?php $can_action_dept = (($user_role === 'dept_head' || $user_role === 'director') && $app_data['status'] === 'admin_pass'); ?>
                <!-- กล่อง Dept Head -->
                <div class="approval-box" style="width: 48%; border: 1px solid #333; padding: 20px; font-size: 15px; margin-bottom: 20px; display: flex; flex-direction: column; justify-content: space-between; <?php echo ($user_role === 'dept_head' || $can_action_dept) ? 'background: #ffffff; border: 1px solid #333; box-shadow: 0 0 10px rgba(0,0,0,0.1);' : 'background: #f8f9fa; opacity: 0.8;'; ?>">
                    <div>
                        <div class="approval-title" style="text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 15px;">สำหรับหัวหน้าภาควิชา</div>
                        
                        <?php if ($can_action_dept): ?>
                            <div class="mb-3">
                                <label style="cursor: pointer;"><input type="radio" name="decision" value="approve" required style="transform: scale(1.2); margin-right: 5px;"> เห็นควรอนุมัติ</label>
                            </div>
                            <div class="mb-3 w-100">
                                <label style="cursor: pointer; display: block; margin-bottom: 5px;">
                                    <input type="radio" name="decision" value="reject" required style="transform: scale(1.2); margin-right: 5px;"> ไม่เห็นควรอนุมัติ เนื่องจาก
                                </label>
                                <textarea name="reject_reason" class="form-control" rows="2" style="width: 100%; resize: vertical; border: 1px solid #ced4da; border-radius: 4px;" placeholder="ระบุเหตุผล (ถ้ามี)"></textarea>
                            </div>
                        <?php else: ?>
                            <div class="mb-2">
                                <b>ผลการพิจารณา:</b> <?php echo in_array($app_data['status'], ['dept_head_pass', 'approved']) ? 'พิจารณาแล้ว' : (($app_data['status'] === 'rejected' && !empty($app_data['dept_head_sign'])) ? 'ไม่อนุมัติ' : '-'); ?>
                            </div>
                            <div class="mb-2">
                                <b>ความเห็น:</b> <?php echo htmlspecialchars($app_data['dept_head_comment'] ?? '-'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-2" style="text-align: center; line-height: 1.8;">
                        <div class="d-flex align-items-end justify-content-center">
                            <span style="white-space: nowrap;">ลงชื่อ</span>
                            <input type="text" <?php echo $can_action_dept ? 'name="sign_name"' : ''; ?> class="input-line text-center readonly-input" style="width: 160px; border-bottom: 1px dotted #000;" value="<?php echo htmlspecialchars($can_action_dept ? $_SESSION['fullname'] : ($app_data['dept_head_sign'] ?? '')); ?>" readonly>
                        </div>
                        <div class="text-muted" style="font-size: 11px;">( หัวหน้าภาควิชาอนุมัติผ่านระบบ )</div>
                        <?php if ($can_action_dept): ?>
                            <button type="submit" class="btn btn-warning mt-3 w-100 font-weight-bold d-print-none text-dark">บันทึกผลพิจารณา (หัวหน้าภาค)</button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- กล่อง Director -->
                <div class="approval-box" style="width: 100%; border: 1px solid #333; padding: 20px; font-size: 15px; display: flex; flex-direction: column; justify-content: space-between; <?php echo ($user_role === 'director') ? 'background: #ffffff; border: 1px solid #333; box-shadow: 0 0 10px rgba(0,0,0,0.1);' : 'background: #f8f9fa; opacity: 0.8;'; ?>">
                    <div>
                        <div class="approval-title" style="text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 15px;">สำหรับผู้มีอำนาจอนุมัติ</div>
                        
                        <?php if ($user_role === 'director' && $app_data['status'] === 'dept_head_pass'): ?>
                            <div class="mb-3">
                                <label style="cursor: pointer;"><input type="radio" name="decision" value="approve" required style="transform: scale(1.2); margin-right: 5px;"> เห็นควรอนุมัติ</label>
                            </div>
                            <div class="mb-3 w-100">
                                <label style="cursor: pointer; display: block; margin-bottom: 5px;">
                                    <input type="radio" name="decision" value="reject" required style="transform: scale(1.2); margin-right: 5px;"> ไม่อนุมัติ เนื่องจาก
                                </label>
                                <textarea name="reject_reason" class="form-control" rows="2" style="width: 100%; resize: vertical; border: 1px solid #ced4da; border-radius: 4px;" placeholder="ระบุเหตุผล (ถ้ามี)"></textarea>
                            </div>
                        <?php else: ?>
                            <div class="mb-2">
                                <b>ผลการอนุมัติ:</b> <?php echo $app_data['status'] === 'approved' ? 'อนุมัติแล้ว' : (($app_data['status'] === 'rejected' && !empty($app_data['approver_sign'])) ? 'ไม่อนุมัติ' : '-'); ?>
                            </div>
                            <div class="mb-2">
                                <b>ความเห็น:</b> <?php echo htmlspecialchars($app_data['approver_comment'] ?? '-'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-2" style="text-align: center; line-height: 1.8;">
                        <div class="d-flex align-items-end justify-content-center">
                            <span style="white-space: nowrap;">ลงชื่อ</span>
                            <input type="text" <?php echo ($user_role === 'director' && $app_data['status'] === 'dept_head_pass') ? 'name="sign_name"' : ''; ?> class="input-line text-center readonly-input" style="width: 160px; border-bottom: 1px dotted #000;" value="<?php echo htmlspecialchars(($user_role === 'director' && $app_data['status'] === 'dept_head_pass') ? $_SESSION['fullname'] : ($app_data['approver_sign'] ?? '')); ?>" readonly>
                        </div>
                        <div class="text-muted" style="font-size: 11px;">( อนุมัติผ่านระบบอิเล็กทรอนิกส์ )</div>
                        <?php if ($user_role === 'director' && $app_data['status'] === 'dept_head_pass'): ?>
                            <button type="submit" class="btn btn-primary mt-3 w-100 font-weight-bold d-print-none">บันทึกผลอนุมัติ (Director)</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </form>
<script>
/**
 * ป้องกันการกดส่งผลการพิจารณาซ้ำ โดยปิดการใช้งานปุ่ม Submit และแสดง Spinner ขณะบันทึกข้อมูล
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

