<?php

// ไฟล์นี้ถูก include มาจาก admin_review.php

// ตัวแปรที่มีให้ใช้: $app_data, $user_role, $app_id, $app_type

$fd = json_decode($app_data['form_data'] ?? '{}', true);



$thai_months = [

    1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',

    5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',

    9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'

];



$created_time = time();

if (isset($app_data['created_at'])) {

    if ($app_data['created_at'] instanceof DateTime) {

        $created_time = $app_data['created_at']->getTimestamp();

    } elseif (is_string($app_data['created_at'])) {

        $created_time = strtotime($app_data['created_at']);

    }

}

$created_date_str = date('j', $created_time) . ' ' . $thai_months[(int)date('n', $created_time)] . ' ' . (date('Y', $created_time) + 543);

?>

<!DOCTYPE html>

<html lang="th">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ตรวจสอบใบสมัครปฏิบัติงาน (ภายใน)</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>

        body { font-family: 'Sarabun', sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px 0; font-size: 13px;}

        input, select, textarea, button, span, label, td {font-family: 'Sarabun', sans-serif !important; }

        .a4-container {  max-width: 850px;  margin: 0 auto 40px auto;  background: #fff;  padding: 50px 60px;  box-shadow: 0 4px 12px rgba(0,0,0,0.08);  box-sizing: border-box;  border-radius: 4px; }

        .page-break { page-break-before: always; }

        .header-table { width: 100%; margin-bottom: 25px; }

        .logo { width: 120px; height: auto; }

        .title-text { text-align: center; font-weight: bold; font-size: 14px; line-height: 1.6; padding-right: 20px; }

        .photo-box { width: 105px; height: 125px; border: 1px solid #333; text-align: center; vertical-align: middle; font-size: 12px; color: #555; display: flex; align-items: center; justify-content: center; background-color: #fafafa;}

        .form-row { margin-bottom: 16px; width: 100%; display: flex;align-items: flex-end;}

        .form-group {  display: flex; align-items: flex-end; margin-right: 15px;}

        .form-group:last-child { margin-right: 0; }

        .label { white-space: nowrap; padding-bottom: 2px; font-size: 13px; }

        .input-line { border: none; border-bottom: 1px dotted #333; background: transparent; padding: 0 5px; font-size: 14px; flex-grow: 1;color: #000;}

        .input-line:focus { outline: none; }

        .section-title {font-weight: bold;font-size: 15px; margin-top: 25px; margin-bottom: 15px; text-decoration: underline;}

        .checkbox-table { width: 100%; margin: 15px 0; border-collapse: collapse; }

        .checkbox-table td { padding: 6px 4px; width: 25%; font-size: 13px; }

        .checkbox-table input[type="checkbox"] { margin-right: 6px; transform: scale(1.1); }

        .signature-zone { width: 100%; margin-top: 35px;}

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

            .photo-box { height: 110px !important; width: 90px !important; }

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

<table class="header-table">

                <tr>

                    <td class="title-text">

                        คลินิกพิเศษนอกเวลาราชการ โรงพยาบาลมหาวิทยาลัยนเรศวร<br>

                        ใบสมัครปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ

                    </td>

                    <td style="width: 105px; min-width: 105px; max-width: 105px; vertical-align: middle;">

                        <div class="photo-box" id="photo_container">

                            <?php if (!empty($fd['doctor_photo'])): ?>

                                <img id="photo_preview" src="<?= htmlspecialchars($fd['doctor_photo']) ?>" style="width: 100%; height: 100%; object-fit: cover;">

                            <?php else: ?>

                                <div id="text_in_box" class="photo-overlay no-print" style="margin-top: 10px;">

                                    <span>รูปถ่าย 1 นิ้ว</span><br>

                                    <span class="text-muted">(ไม่ได้แนบรูป)</span>

                                </div>

                            <?php endif; ?>

                        </div>

                    </td>

                </tr>

            </table>

<div class="form-row">

                <div class="form-group" style="width: 65%;">

                    <span class="label">ข้าพเจ้า</span>

                    <select name="title" class="input-line readonly-input" style="width: 20%; padding: 2px;" disabled>

                        <option disabled>คำนำหน้า</option>

                        <option value="นาย" <?= (($fd['title'] ?? '') == 'นาย') ? 'selected' : '' ?>>นาย</option>

                        <option value="นาง" <?= (($fd['title'] ?? '') == 'นาง') ? 'selected' : '' ?>>นาง</option>

                        <option value="นางสาว" <?= (($fd['title'] ?? '') == 'นางสาว') ? 'selected' : '' ?>>นางสาว</option>

                    </select>

                    

                    <span class="label" style="margin-left: 10px; display: inline-block;">ชื่อ</span>

                    <input type="text" name="doctor_name" id="doctor_name" class="input-line" style="width: 50%;" required value="<?= htmlspecialchars($fd['doctor_name'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

                <div class="form-group" style="width: 35%;">

                    <span class="label">นามสกุล</span>

                    <input type="text" name="doctor_surname" id="doctor_surname" class="input-line" required value="<?= htmlspecialchars($fd['doctor_surname'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>



            <div class="form-row">

                <div class="form-group" style="width: 100%;">

                    <span class="label">ชื่อ-นามสกุล ภาษาอังกฤษ (ตัวพิมพ์ใหญ่)</span>

                    <input type="text" name="doctor_en_name" id="doctor_en_name" class="input-line" style="text-transform: uppercase;" value="<?= htmlspecialchars($fd['doctor_en_name'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>



            <div class="form-row">

                <div class="form-group" style="width: 50%;">

                    <span class="label">เลขบัตรประจำตัวประชาชน</span>

                    <input type="text" name="citizen_id" id="citizen_id" class="input-line" maxlength="13" required value="<?= htmlspecialchars($fd['citizen_id'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

                <div class="form-group" style="width: 25%;">

                    <span class="label">อายุ</span>

                    <input type="text" name="age" id="age" class="input-line" style="text-align:center;" required value="<?= htmlspecialchars($fd['age'] ?? '') ?>" readonly class="input-line readonly-input">

                    <span class="label">ปี</span>

                </div>

                <div class="form-group" style="width: 25%;">

                    <span class="label">เพศ</span>

                    <input type="text" name="gender" id="gender" class="input-line" style="text-align:center;" value="<?= htmlspecialchars($fd['gender'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>



            <div class="form-row">

                <div class="form-group" style="width: 50%;">

                    <span class="label">วัน เดือน ปี เกิด</span>

                    <input type="text" name="birth_date" id="birth_date" class="input-line" value="<?= htmlspecialchars($fd['birth_date'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

                <div class="form-group" style="width: 50%;">

                    <span class="label">สถานภาพ :</span>

                    <label style="white-space: nowrap; margin-right: 5px;"><input type="checkbox" name="status" value="โสด" <?= (($fd['status'] ?? '') == 'โสด') ? 'checked' : '' ?> disabled> โสด</label>

                    <label style="white-space: nowrap; margin-right: 5px;"><input type="checkbox" name="status" value="สมรส" <?= (($fd['status'] ?? '') == 'สมรส') ? 'checked' : '' ?> disabled> สมรส</label>

                    <label style="white-space: nowrap; margin-right: 5px;"><input type="checkbox" name="status" value="หม้าย" <?= (($fd['status'] ?? '') == 'หม้าย') ? 'checked' : '' ?> disabled> หม้าย</label>

                    <label style="white-space: nowrap; margin-right: 5px;">

                        <input type="checkbox" name="apply_pos" value="อื่นๆ" <?= (($fd['apply_pos'] ?? '') == 'อื่นๆ') ? 'checked' : '' ?> disabled> อื่นๆ

                    </label>

                    <input type="text" name="apply_pos_other" class="input-line" style="min-width: 100px;" value="<?= htmlspecialchars($fd['apply_pos_other'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>



            <div class="form-row">

                <div class="form-group" style="width: 100%;">

                    <span class="label">ที่อยู่ปัจจุบัน</span>

                    <input type="text" name="current_address" id="current_address" class="input-line" value="<?= htmlspecialchars($fd['current_address'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>



            <div class="form-row">

                <div class="form-group" style="width: 50%;">

                    <span class="label">โทรศัพท์ (มือถือ)</span>

                    <input type="text" name="mobile_phone" id="mobile_phone" class="input-line" value="<?= htmlspecialchars($fd['mobile_phone'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

                <div class="form-group" style="width: 50%;">

                    <span class="label">E-mail Address :</span>

                    <input type="text" name="email_address" id="email_address" class="input-line" value="<?= htmlspecialchars($fd['email_address'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>



            <div class="section-title">ประวัติการศึกษา :</div>

            <div class="form-row">

                <div class="form-group" style="width: 35%;">

                    <span class="label">วุฒิศึกษา</span>

                    <input type="text" name="edu_degree_1" class="input-line" value="<?= htmlspecialchars($fd['edu_degree_1'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

                <div class="form-group" style="width: 35%;">

                    <span class="label">สถาบัน</span>

                    <input type="text" name="edu_institute_1" class="input-line" value="<?= htmlspecialchars($fd['edu_institute_1'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

                <div class="form-group" style="width: 10%;">

                    <span class="label">พ.ศ. ที่จบ</span>

                    <input type="text" name="edu_year_1" class="input-line" style="text-align:center;" value="<?= htmlspecialchars($fd['edu_year_1'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>

            <div class="form-row">

                <div class="form-group" style="width: 35%;">

                    <span class="label">วุฒิศึกษา</span>

                    <input type="text" name="edu_degree_2" class="input-line" value="<?= htmlspecialchars($fd['edu_degree_2'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

                <div class="form-group" style="width: 35%;">

                    <span class="label">สถาบัน</span>

                    <input type="text" name="edu_institute_2" class="input-line" value="<?= htmlspecialchars($fd['edu_institute_2'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

                <div class="form-group" style="width: 10%;">

                    <span class="label">พ.ศ. ที่จบ</span>

                    <input type="text" name="edu_year_2" class="input-line" style="text-align:center;" value="<?= htmlspecialchars($fd['edu_year_2'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>



             <div class="form-row">

                <div class="form-group" style="width: 35%;">

                    <span class="label">วุฒิบัตร</span>

                    <input type="text" name="edu_degree_3" class="input-line" value="<?= htmlspecialchars($fd['edu_degree_3'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

                <div class="form-group" style="width: 35%;">

                    <span class="label">สถาบัน</span>

                    <input type="text" name="edu_institute_3" class="input-line" value="<?= htmlspecialchars($fd['edu_institute_3'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

                <div class="form-group" style="width: 10%;">

                    <span class="label">พ.ศ. ที่จบ</span>

                    <input type="text" name="edu_year_3" class="input-line" style="text-align:center;" value="<?= htmlspecialchars($fd['edu_year_3'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>



            <div class="form-row" style="margin-top:20px;">

                <div class="form-group" style="width: 100%;">

                    <span class="label">ปฏิบัติงาน ณ โรงพยาบาลมหาวิทยาลัยนเรศวร คณะแพทยศาสตร์ เมื่อ</span>

                    <input type="text" name="start_work_date" class="input-line" value="<?= htmlspecialchars($fd['start_work_date'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>

            <div class="form-row">

                <div class="form-group" style="width: 100%;">

                    <span class="label">ตำแหน่ง</span>

                    <input type="text" name="job_position" class="input-line" value="<?= htmlspecialchars($fd['job_position'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>

   <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px; border: none;">

        <tr style="border: none;">

            

            <td style="width: 45%; border: none; padding: 0; padding-right: 10px; vertical-align: bottom;">

                <div style="display: flex; align-items: flex-end; width: 100%;">

                    <span class="label" style="white-space: nowrap;">สถานที่ทำงานปัจจุบัน ภาควิชา/หน่วยงาน</span>

                    <input type="text" name="department" id="department" class="input-line" style="flex-grow: 1; width: 100%;" value="<?= htmlspecialchars($fd['department'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </td>

            

            <td style="width: 23%; border: none; padding: 0; padding-right: 10px; vertical-align: bottom;">

                <div style="display: flex; align-items: flex-end; width: 100%;">

                    <span class="label" style="white-space: nowrap;">ตึก</span>

                    <input type="text" name="building" class="input-line" style="flex-grow: 1; width: 100%;" value="<?= htmlspecialchars($fd['building'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </td>

            

            <td style="width: 10%; border: none; padding: 0; padding-right: 10px; vertical-align: bottom;">

                <div style="display: flex; align-items: flex-end; width: 100%;">

                    <span class="label" style="white-space: nowrap;">ชั้น</span>

                    <input type="text" name="floor" class="input-line text-center" style="flex-grow: 1; width: 100%;" value="<?= htmlspecialchars($fd['floor'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </td>

            

            <td style="width: 22%; border: none; padding: 0; vertical-align: bottom;">

                <div style="display: flex; align-items: flex-end; width: 100%;">

                    <span class="label" style="white-space: nowrap;">เบอร์โทรศัพท์ภายใน</span>

                    <input type="text" name="internal_phone" id="internal_phone" class="input-line" style="flex-grow: 1; width: 100%;" value="<?= htmlspecialchars($fd['internal_phone'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </td>

            

        </tr>

    </table>



            <div class="section-title">สมัครปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ : ในตำแหน่งดังนี้</div>

            <table class="checkbox-table">

                <tr>

                    <td><label><input type="checkbox" name="apply_pos" value="แพทย์" <?= (($fd['apply_pos'] ?? '') == 'แพทย์') ? 'checked' : '' ?> disabled> แพทย์</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="พยาบาล" <?= (($fd['apply_pos'] ?? '') == 'พยาบาล') ? 'checked' : '' ?> disabled> พยาบาล</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="เภสัชกร" <?= (($fd['apply_pos'] ?? '') == 'เภสัชกร') ? 'checked' : '' ?> disabled> เภสัชกร</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="นักฟิสิกส์การแพทย์" <?= (($fd['apply_pos'] ?? '') == 'นักฟิสิกส์การแพทย์') ? 'checked' : '' ?> disabled> นักฟิสิกส์การแพทย์</label></td>

                </tr>

                <tr>

                    <td><label><input type="checkbox" name="apply_pos" value="นักเทคโนโลยีหัวใจ" <?= (($fd['apply_pos'] ?? '') == 'นักเทคโนโลยีหัวใจ') ? 'checked' : '' ?> disabled> นักเทคโนโลยีหัวใจและทรวงอก</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="นักรังสีการแพทย์" <?= (($fd['apply_pos'] ?? '') == 'นักรังสีการแพทย์') ? 'checked' : '' ?> disabled> นักรังสีการแพทย์</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="นักเทคนิคการแพทย์" <?= (($fd['apply_pos'] ?? '') == 'นักเทคนิคการแพทย์') ? 'checked' : '' ?> disabled> นักเทคนิคการแพทย์</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="ผู้ปฏิบัติงานเภสัชกรรม" <?= (($fd['apply_pos'] ?? '') == 'ผู้ปฏิบัติงานเภสัชกรรม') ? 'checked' : '' ?> disabled> ผู้ปฏิบัติงานเภสัชกรรม</label></td>

                </tr>

                <tr>

                    <td><label><input type="checkbox" name="apply_pos" value="ผู้ปฏิบัติงานพยาบาล" <?= (($fd['apply_pos'] ?? '') == 'ผู้ปฏิบัติงานพยาบาล') ? 'checked' : '' ?> disabled> ผู้ปฏิบัติงานพยาบาล</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="พนักงานช่วยเหลือคนไข้" <?= (($fd['apply_pos'] ?? '') == 'พนักงานช่วยเหลือคนไข้') ? 'checked' : '' ?> disabled> พนักงานช่วยเหลือคนไข้</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="นักกิจกรรมบำบัด" <?= (($fd['apply_pos'] ?? '') == 'นักกิจกรรมบำบัด') ? 'checked' : '' ?> disabled> นักกิจกรรมบำบัด</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="นักกายภาพบำบัด" <?= (($fd['apply_pos'] ?? '') == 'นักกายภาพบำบัด') ? 'checked' : '' ?> disabled> นักกายภาพบำบัด</label></td>

                </tr>

                <tr>

                    <td style="display: flex; align-items: flex-end; width: 100%;">

                        <label style="white-space: nowrap; margin-right: 5px;">

                            <input type="checkbox" name="apply_pos" value="อื่นๆ" <?= (($fd['apply_pos'] ?? '') == 'อื่นๆ') ? 'checked' : '' ?> disabled> อื่นๆ

                        </label>

                        <input type="text" name="apply_pos_other" class="input-line" style="min-width: 100px;" value="<?= htmlspecialchars($fd['apply_pos_other'] ?? '') ?>" readonly class="input-line readonly-input">

                    </td>                

                </tr>

            </table>



            <div class="form-row">

                <div class="form-group" style="width: 150;">

                    <span class="label">เลขที่ใบประกอบวิชาชีพ</span>

                    <input type="text" name="license_no" class="input-line" style="width: calc(100% - 150px);"  required value="<?= htmlspecialchars($fd['license_no'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>
                <?php
                // Check if position is แพทย์
                $pos_val = $fd['apply_pos'] ?? '';
                $is_doctor = false;
                if (is_array($pos_val)) {
                    $is_doctor = in_array('แพทย์', $pos_val);
                } else {
                    // It might be a comma separated string or just 'แพทย์'
                    $is_doctor = ($pos_val === 'แพทย์' || strpos($pos_val, 'แพทย์') !== false) && strpos($pos_val, 'การแพทย์') === false;
                }
                if ($is_doctor): ?>
                <div class="form-group" style="width: 50%; padding-left: 20px;">
                    <span class="label">รับผู้ป่วยใหม่ทาง Line (คน)</span>
                    <input type="text" name="line_new_patients" class="input-line readonly-input" style="width: 60px; text-align: center;" value="<?= htmlspecialchars($fd['line_new_patients'] ?? '10') ?>" readonly>
                </div>
                <?php endif; ?>

            </div>

            <div class="form-row">

                <div class="form-group" style="width: 100%;">

                    <span class="label">วันและเวลาที่ปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ</span>

                    <input type="text" name="work_time" class="input-line"  required value="<?= htmlspecialchars($fd['work_time'] ?? '') ?>" readonly class="input-line readonly-input">

                </div>

            </div>



            <p class="text-center font-weight-bold" style="margin-top: 25px; font-weight: bold; font-size:15px;">

                มีความประสงค์จะปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ โรงพยาบาลมหาวิทยาลัยนเรศวร คณะแพทยศาสตร์

            </p>



            <table class="signature-zone">

                <tr>

                    <td style="width: 60%;">

                        <div style="font-size: 13px; color: #444; line-height: 1.6;">

                            <b>หมายเหตุ : คุณสมบัติของผู้สมัคร</b><br>

                            1. เป็นบุคลากรของคณะแพทยศาสตร์ มหาวิทยาลัยนเรศวร<br>

                            2. ได้รับความเห็นชอบในการปฏิบัติงานคลินิกพิเศษฯ จากผู้บังคับบัญชา

                        </div>

                    </td>

                    <td style="text-align: center; line-height: 2.2; width: 45%; vertical-align: bottom;">

                        <div class="d-flex align-items-end justify-content-center">

                            <span style="white-space: nowrap;">ลงนามผู้สมัคร</span>

                            <input type="text" name="applicant_signature" class="input-line text-center" style="width: 150px;"  value="<?= htmlspecialchars($fd['applicant_signature'] ?? '') ?>" readonly class="input-line readonly-input">

                        </div>

                        

                        <div class="d-flex align-items-end justify-content-center">

                            <span>(</span>

                            <input type="text" name="signature_name" id="signature_name" class="input-line text-center" style="width: 150px; font-weight: bold;" value="<?= htmlspecialchars($fd['signature_name'] ?? '') ?>" readonly class="input-line readonly-input">

                            <span>)</span>

                        </div>

                        

                        <div>

                            วันที่ <span id="current_date" class="input-line" style="padding: 0 15px; display: inline-block; min-width: 100px; text-align: center; color:#0056b3; font-weight:bold;"><?= $created_date_str ?></span>

                        </div>

                    </td>

                </tr>

            </table>

        

        </div>



        <div class="a4-container page-break">

<h5 class="fw-bold text-decoration-underline mb-3">เอกสารประกอบการสมัคร</h5>

            <div class="ms-3 mb-5">

        

            <div class="mb-4 row align-items-center">

                <div class="col-md-7">

                    <span class="fw">1. สำเนาใบอนุญาตเป็นผู้ประกอบวิชาชีพเวชหรือใบอนุญาตเป็นผู้ประกอบโรคศิลปะ พร้อมรับรองสำเนาถูกต้อง จำนวน 1 ฉบับ</span>

                    <span class="text-danger small d-block">*รองรับเฉพาะ PDF หรือไฟล์รูปภาพเท่านั้น</span>

                </div>

                <div class="col-md-5 no-print">

                    <?php if (!empty($fd['doc_license'])): ?><a href="<?= htmlspecialchars($fd['doc_license']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">📄 ดูเอกสาร</a><?php else: ?><span class="text-muted">ไม่ได้แนบไฟล์</span><?php endif; ?>

                </div>

            </div>



            <div class="mb-4 row align-items-center">

                <div class="col-md-7">

                    <span class="fw">2. สำเนาบัตรประจำตัวประชาชน/บัตรประจำตัวพนักงาน พร้อมรับรองสำเนาถูกต้อง จำนวน 1 ฉบับ</span>

                    <span class="text-danger small d-block">*รองรับเฉพาะ PDF หรือไฟล์รูปภาพเท่านั้น</span>

                </div>

                <div class="col-md-5 no-print">

                    <?php if (!empty($fd['doc_citizen'])): ?><a href="<?= htmlspecialchars($fd['doc_citizen']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">📄 ดูเอกสาร</a><?php else: ?><span class="text-muted">ไม่ได้แนบไฟล์</span><?php endif; ?>

                </div>

            </div>



            <div class="mb-4 row align-items-center">

                <div class="col-md-7">

                    <span class="fw">3. สำเนาทะเบียนบ้าน พร้อมรับรองสำเนาถูกต้อง จำนวน 1 ฉบับ</span>

                    <span class="text-danger small d-block">*รองรับเฉพาะ PDF หรือไฟล์รูปภาพเท่านั้น</span>

                </div>

                <div class="col-md-5 no-print">

                    <?php if (!empty($fd['doc_house_reg'])): ?><a href="<?= htmlspecialchars($fd['doc_house_reg']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">📄 ดูเอกสาร</a><?php else: ?><span class="text-muted">ไม่ได้แนบไฟล์</span><?php endif; ?>

                </div>

            </div>

<!-- ส่วนของ Admin & Director -->

            <div class="approval-section">

                <!-- กล่อง Admin -->

                <div class="approval-box" style="display: flex; flex-direction: column; justify-content: space-between; <?php echo ($user_role === 'admin') ? 'border: 2px solid #008c52; background: #f0fdf4;' : 'background: #f8f9fa; opacity: 0.8;'; ?>">

                    <div>

                        <div class="approval-title">สำหรับเจ้าหน้าที่ผู้รับเอกสาร</div>

                        

                        <?php if ($user_role === 'admin' && $app_data['status'] === 'pending'): ?>

                            <div class="mb-3">

                                <label style="cursor: pointer;"><input type="radio" name="decision" value="approve" required style="transform: scale(1.2); margin-right: 5px;"> เอกสารครบถ้วน / ผ่านการตรวจสอบ</label>

                            </div>

                            <div class="d-flex align-items-end mb-3 w-100">

                                <label class="me-2" style="white-space: nowrap; cursor: pointer;">

                                    <input type="radio" name="decision" value="reject" required style="transform: scale(1.2); margin-right: 5px;"> ไม่ครบถ้วน เนื่องจาก

                                </label>

                                <input type="text" name="reject_reason" class="input-line" style="flex-grow: 1; border-bottom: 1px solid #333;" placeholder="ระบุเหตุผล (ถ้ามี)">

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

                            <input type="text" <?php echo ($user_role === 'admin' && $app_data['status'] === 'pending') ? 'name="sign_name" required' : ''; ?> class="input-line text-center <?php echo ($user_role === 'admin' && $app_data['status'] === 'pending') ? '' : 'readonly-input'; ?>" style="width: 160px;" value="<?php echo htmlspecialchars($app_data['admin_sign'] ?? ''); ?>" <?php echo ($user_role === 'admin' && $app_data['status'] === 'pending') ? '' : 'readonly'; ?>>

                        </div>

                        <div class="text-muted" style="font-size: 11px;">( เจ้าหน้าที่ผู้รับตรวจสอบผ่านระบบ )</div>

                        <?php if ($user_role === 'admin' && $app_data['status'] === 'pending'): ?>

                            <button type="submit" class="btn btn-success mt-3 w-100 font-weight-bold d-print-none">บันทึกผลตรวจสอบ (เจ้าหน้าที่ผู้รับเอกสาร)</button>

                        <?php endif; ?>

                    </div>

                </div>

                

                <!-- กล่อง Director -->

                <div class="approval-box" style="display: flex; flex-direction: column; justify-content: space-between; <?php echo ($user_role === 'director') ? 'border: 2px solid #0d6efd; background: #f0f8ff;' : 'background: #f8f9fa; opacity: 0.8;'; ?>">

                    <div>

                        <div class="approval-title">สำหรับผู้มีอำนาจอนุมัติ</div>

                        

                        <?php if ($user_role === 'director' && $app_data['status'] === 'admin_pass'): ?>

                            <div class="mb-3">

                                <label style="cursor: pointer;"><input type="radio" name="decision" value="approve" required style="transform: scale(1.2); margin-right: 5px;"> เห็นควรอนุมัติ</label>

                            </div>

                            <div class="d-flex align-items-end mb-3 w-100">

                                <label class="me-2" style="white-space: nowrap; cursor: pointer;">

                                    <input type="radio" name="decision" value="reject" required style="transform: scale(1.2); margin-right: 5px;"> ไม่อนุมัติ เนื่องจาก

                                </label>

                                <input type="text" name="reject_reason" class="input-line" style="flex-grow: 1; border-bottom: 1px solid #333;" placeholder="ระบุเหตุผล (ถ้ามี)">

                            </div>

                        <?php else: ?>

                            <div class="mb-2">

                                <b>ผลการอนุมัติ:</b> <?php echo $app_data['status'] === 'approved' ? 'อนุมัติแล้ว' : ($app_data['status'] === 'rejected' ? 'ไม่อนุมัติ' : '-'); ?>

                            </div>

                            <div class="mb-2">

                                <b>ความเห็น:</b> <?php echo htmlspecialchars($app_data['approver_comment'] ?? '-'); ?>

                            </div>

                        <?php endif; ?>

                    </div>

                    

                    <div class="mt-2" style="text-align: center; line-height: 1.8;">

                        <div class="d-flex align-items-end justify-content-center">

                            <span style="white-space: nowrap;">ลงชื่อ</span>

                            <input type="text" <?php echo ($user_role === 'director' && $app_data['status'] === 'admin_pass') ? 'name="sign_name"' : ''; ?> class="input-line text-center readonly-input" style="width: 160px;" value="<?php echo htmlspecialchars(($user_role === 'director' && $app_data['status'] === 'admin_pass') ? $_SESSION['fullname'] : ($app_data['approver_sign'] ?? '')); ?>" readonly>

                        </div>

                        <div class="text-muted" style="font-size: 11px;">( อนุมัติผ่านระบบอิเล็กทรอนิกส์ )</div>

                        <?php if ($user_role === 'director' && $app_data['status'] === 'admin_pass'): ?>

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



