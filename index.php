<?php

ini_set('session.cookie_path', '/research_mednu/'); 

ini_set('session.cookie_samesite', 'Lax'); 

session_start();



// ถ้ายังไม่ได้ล็อกอิน ให้เด้งไปหน้า login

if (!isset($_SESSION['username'])) {

    header("Location: login.php");

    exit();

}

?>

<!DOCTYPE html>

<html lang="th">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ใบสมัครปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Sarabun:ital,wght@0,300;0,400;0,700;1,400&display=swap" rel="stylesheet">

    

    <style>

        /* สไตล์หน้าจอเว็บทั่วไป */

        body { font-family: 'Sarabun', sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; font-size: 12px;}

        input, select, textarea, button, span, label, td {font-family: 'Sarabun', sans-serif !important; }

        /* จัดกรอบกระดาษฟอร์มขนาด A4 */

        .a4-container {  max-width: 850px;  margin: 0 auto 40px auto;  background: #fff;  padding: 50px 60px;  box-shadow: 0 4px 12px rgba(0,0,0,0.08);  box-sizing: border-box;  border-radius: 4px; }

        .page-break { page-break-before: always; }

        /* ส่วนหัวฟอร์ม */

        .header-table { width: 100%; margin-bottom: 25px; }

        .logo { width: 120px; height: auto; }

        .title-text { text-align: center; font-weight: bold; font-size: 12px; line-height: 1.6; padding-right: 20px; }

        .photo-box { width: 105px; height: 125px; border: 1px solid #333; text-align: center; vertical-align: middle; font-size: 12px; color: #555; }

        /* 💡 แก้ไข Layout ฟอร์มสั้น: ใช้การคุม Flow และสัดส่วนที่แน่นอน */

        .form-row { margin-bottom: 16px; width: 100%; display: flex;align-items: flex-end;}

        .form-group {  display: flex; align-items: flex-end; margin-right: 15px;}

        .form-group:last-child { margin-right: 0; }

        .label { white-space: nowrap; padding-bottom: 2px; font-size: 12px; }

        /* เส้นประสำหรับกรอกข้อมูล */

        .input-line { border: none; border-bottom: 1px dotted #333; background: transparent; padding: 0 5px; font-size: 12px; flex-grow: 1;color: #000;}

        .input-line:focus { outline: none; border-bottom: 1px solid #008c52; }

        .section-title {font-weight: bold;font-size: 17px; margin-top: 25px; margin-bottom: 15px; text-decoration: underline;}

        /* ตาราง Checkbox เลือกตำแหน่ง */

        .checkbox-table { width: 100%; margin: 15px 0; border-collapse: collapse; }

        .checkbox-table td { padding: 6px 4px; width: 25%; font-size: 12px; }

        .checkbox-table input[type="checkbox"] { margin-right: 6px; transform: scale(1.1); }

        /* โซนกล่องเซ็นชื่อท้ายหน้าแรก */

        .signature-zone { width: 100%; margin-top: 35px;}

        /* กล่องสถานะแอดมินและหัวหน้าภาควิชาในหน้าที่ 2 */

        .approval-section { display: flex; justify-content: space-between; margin-top: 30px; }

        .approval-box { width: 48%; border: 1px solid #333; padding: 20px; min-height: 220px; font-size: 15px; position: relative; }

        .approval-title { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 15px; }

        /* 1. ล็อกให้กล่องแม่เป็นจุดอ้างอิงพิกัด */

        .photo-box { width: 105px !important;  height: 125px !important; min-width: 105px !important; min-height: 125px !important;

            max-width: 105px !important;max-height: 125px !important;border: 1px solid #333; text-align: center; color: #555; 

            display: flex; align-items: center; justify-content: center; cursor: pointer; overflow: hidden;background-color: #fafafa;

            /* 💡 บรรทัดนี้สำคัญมาก: ต้องเปิดทางให้ของข้างในลอยทับกันได้ */

            position: relative; }

        /* 2. สั่งให้รูปภาพลอยขึ้นมาเคลือบและทับหน้าทุกอย่างในกล่อง */

        #photo_preview {position: absolute; /* 💡 สั่งลอยอิสระ ไม่แย่งพื้นที่จัดวางกับตัวหนังสือ */ top: 0;left: 0;width: 100%;height: 100%;

            object-fit: cover;/* 💡 ตัวคุมลำดับชั้น: ยิ่งเลขเยอะยิ่งอยู่บนสุด ใส่เลข 10 ไปเลยเพื่อทับตัวหนังสือให้มิด */z-index: 10; }

        /* 🖨️ รูปแบบระเบียบงานพิมพ์ออกทางเครื่องพิมพ์ */

        @media print {

            body { background: #fff; padding-top: 0 !important; }

            .no-print { display: none !important; }

            /* 💡 1. ขยายพื้นที่พิมพ์ให้ชิดขอบขึ้นอีกนิด และบีบช่องว่างระหว่างแถวของข้อมูล */

            .a4-container {  box-shadow: none; padding: 0 !important; max-width: 100%; margin: 0 !important;  }

            /* 💡 2. กระชับระยะห่างระหว่างบรรทัดให้แคบลงเฉพาะตอนพิมพ์ */

            .form-row, table { margin-bottom: 8px !important; }

            .section-title { margin-top: 10px !important; margin-bottom: 8px !important; }

            .checkbox-table td { padding: 4px 4px !important; }

            .signature-zone {  margin-top: 15px !important; }

            .input-line { border-bottom: 1px dotted #000 !important; background: transparent !important;-webkit-print-color-adjust: exact; print-color-adjust: exact;}

        }

        

    </style>

</head>

<body>



    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3 mb-4 no-print fixed-top">

        <div class="container">

            <a class="navbar-brand d-flex align-items-center" href="#">

                <img src="images/nuhlogo.png" alt="Logo" height="50" class="me-3" onerror="this.src='logo_mednu.png'">

                <div class="d-flex flex-column justify-content-center">

                    <span class="fw-bold text-dark" style="font-size: 1.2rem; line-height: 1.2;">ระบบใบสมัครแพทย์นอกเวลา</span> 

                    <small class="text-muted" style="font-size: 0.75rem;">โรงพยาบาลมหาวิทยาลัยนเรศวร</small>

                </div>

            </a>

            

            <div class="d-flex align-items-center">

                <div class="me-3 text-end d-none d-md-block">

                    <small class="text-muted d-block">ยินดีต้อนรับ</small>

                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username'] ?? ''); ?></span>

                </div>

                <div class="vr me-3 d-none d-md-block" style="height: 80px;"></div>

                <div class="no-print text-center d-flex justify-content-center align-items-center gap-3" style="margin-top: 0px; margin-bottom: 0px;">

                    <button type="button" class="btn btn-success fw-bold d-flex align-items-center py-2 px-4 fs-6" onclick="window.print()">

                        <span class="me-2"></span> พิมพ์ใบสมัคร

                    </button>

                    

                    <button type="submit" form="mainForm" class="btn btn-primary fw-bold d-flex align-items-center py-2 px-4 fs-6">

                        <span class="me-2"></span> ส่งใบสมัครเข้าระบบ

                    </button>

                </div>

            </div>

        </div>

    </nav>



    <form id="mainForm" action="submit_form.php" method="POST" enctype="multipart/form-data">

        <div class="a4-container">

            <td class="text-center align-middle" style="width: 15%;"><img src="images/nuhlogo.png" class="logo" alt="Logo"></td>

            <table class="header-table">

                <tr>

                    <td class="title-text">

                        คลินิกพิเศษนอกเวลาราชการ โรงพยาบาลมหาวิทยาลัยนเรศวร<br>

                        ใบสมัครปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ

                    </td>

                    <td style="width: 105px; min-width: 105px; max-width: 105px; vertical-align: middle;">

                        <input type="file" name="doctor_photo" id="doctor_photo_input" accept="image/*" style="display: none;">

                        <div class="photo-box" id="photo_container" onclick="document.getElementById('doctor_photo_input').click()" >

                            <img id="photo_preview" src="" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">                            

                            <div id="text_in_box" class="photo-overlay no-print" style="margin-top: 10px;">

                                <span>รูปถ่าย 1 นิ้ว</span><br>

                                <span>📸 กดเพื่อเลือกรูปภาพ</span>

                            </div>

                        </div>

                    </td>

                </tr>

            </table>



            <div class="form-row">

                <div class="form-group" style="width: 65%;">

                    <span class="label">ข้าพเจ้า</span>

                    <select name="title" class="input-line" style="width: 20%; padding: 2px;" required>

                        <option value="" disabled selected>คำนำหน้า</option>

                        <option value="นาย">นาย</option>

                        <option value="นาง">นาง</option>

                        <option value="นางสาว">นางสาว</option>

                    </select>

                    

                    <span class="label" style="margin-left: 10px; display: inline-block;">ชื่อ</span>

                    <input type="text" name="doctor_name" id="doctor_name" class="input-line" style="width: 50%;" required>

                </div>

                <div class="form-group" style="width: 35%;">

                    <span class="label">นามสกุล</span>

                    <input type="text" name="doctor_surname" id="doctor_surname" class="input-line" required>

                </div>

            </div>



            <div class="form-row">

                <div class="form-group" style="width: 100%;">

                    <span class="label">ชื่อ-นามสกุล ภาษาอังกฤษ (ตัวพิมพ์ใหญ่)</span>

                    <input type="text" name="doctor_en_name" id="doctor_en_name" class="input-line" style="text-transform: uppercase;">

                </div>

            </div>



            <div class="form-row">

                <div class="form-group" style="width: 50%;">

                    <span class="label">เลขบัตรประจำตัวประชาชน</span>

                    <input type="text" name="citizen_id" id="citizen_id" class="input-line" maxlength="13" required>

                </div>

                <div class="form-group" style="width: 25%;">

                    <span class="label">อายุ</span>

                    <input type="number" name="age" id="age" class="input-line" style="text-align:center;" required>

                    <span class="label">ปี</span>

                </div>

                <div class="form-group" style="width: 25%;">

                    <span class="label">เพศ</span>

                    <input type="text" name="gender" id="gender" class="input-line" style="text-align:center;">

                </div>

            </div>



            <div class="form-row">

                <div class="form-group" style="width: 50%;">

                    <span class="label">วัน เดือน ปี เกิด</span>

                    <input type="text" name="birth_date" id="birth_date" class="input-line">

                </div>

                <div class="form-group" style="width: 50%;">

                    <span class="label">สถานภาพ :</span>

                    <label style="white-space: nowrap; margin-right: 5px;"><input type="checkbox" name="status" value="โสด" checked> โสด</label>

                    <label style="white-space: nowrap; margin-right: 5px;"><input type="checkbox" name="status" value="สมรส"> สมรส</label>

                    <label style="white-space: nowrap; margin-right: 5px;"><input type="checkbox" name="status" value="หม้าย"> หม้าย</label>

                    <label style="white-space: nowrap; margin-right: 5px;">

                        <input type="checkbox" name="apply_pos" value="อื่นๆ"> อื่นๆ

                    </label>

                    <input type="text" name="apply_pos_other" class="input-line" style="min-width: 100px;">

                </div>

            </div>



            <div class="form-row">

                <div class="form-group" style="width: 100%;">

                    <span class="label">ที่อยู่ปัจจุบัน</span>

                    <input type="text" name="current_address" id="current_address" class="input-line">

                </div>

            </div>



            <div class="form-row">

                <div class="form-group" style="width: 50%;">

                    <span class="label">โทรศัพท์ (มือถือ)</span>

                    <input type="text" name="mobile_phone" id="mobile_phone" class="input-line">

                </div>

                <div class="form-group" style="width: 50%;">

                    <span class="label">E-mail Address :</span>

                    <input type="email" name="email_address" id="email_address" class="input-line">

                </div>

            </div>



            <div class="section-title">ประวัติการศึกษา :</div>

            <div class="form-row">

                <div class="form-group" style="width: 35%;">

                    <span class="label">วุฒิศึกษา</span>

                    <input type="text" name="edu_degree_1" class="input-line" value="">

                </div>

                <div class="form-group" style="width: 35%;">

                    <span class="label">สถาบัน</span>

                    <input type="text" name="edu_institute_1" class="input-line" value="">

                </div>

                <div class="form-group" style="width: 10%;">

                    <span class="label">พ.ศ. ที่จบ</span>

                    <input type="text" name="edu_year_1" class="input-line" style="text-align:center;" value="">

                </div>

            </div>

            <div class="form-row">

                <div class="form-group" style="width: 35%;">

                    <span class="label">วุฒิศึกษา</span>

                    <input type="text" name="edu_degree_2" class="input-line" value="">

                </div>

                <div class="form-group" style="width: 35%;">

                    <span class="label">สถาบัน</span>

                    <input type="text" name="edu_institute_2" class="input-line" value="">

                </div>

                <div class="form-group" style="width: 10%;">

                    <span class="label">พ.ศ. ที่จบ</span>

                    <input type="text" name="edu_year_2" class="input-line" style="text-align:center;" value="">

                </div>

            </div>



             <div class="form-row">

                <div class="form-group" style="width: 35%;">

                    <span class="label">วุฒิบัตร</span>

                    <input type="text" name="edu_degree_3" class="input-line" value="">

                </div>

                <div class="form-group" style="width: 35%;">

                    <span class="label">สถาบัน</span>

                    <input type="text" name="edu_institute_3" class="input-line" value="">

                </div>

                <div class="form-group" style="width: 10%;">

                    <span class="label">พ.ศ. ที่จบ</span>

                    <input type="text" name="edu_year_3" class="input-line" style="text-align:center;" value="">

                </div>

            </div>



            <div class="form-row" style="margin-top:20px;">

                <div class="form-group" style="width: 100%;">

                    <span class="label">ปฏิบัติงาน ณ โรงพยาบาลมหาวิทยาลัยนเรศวร คณะแพทยศาสตร์ เมื่อ</span>

                    <input type="text" name="start_work_date" class="input-line" value="">

                </div>

            </div>

            <div class="form-row">

                <div class="form-group" style="width: 100%;">

                    <span class="label">ตำแหน่ง</span>

                    <input type="text" name="job_position" class="input-line" value="">

                </div>

            </div>

   <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px; border: none;">

        <tr style="border: none;">

            

            <td style="width: 45%; border: none; padding: 0; padding-right: 10px; vertical-align: bottom;">

                <div style="display: flex; align-items: flex-end; width: 100%;">

                    <span class="label" style="white-space: nowrap;">สถานที่ทำงานปัจจุบัน ภาควิชา/หน่วยงาน</span>

                    <input type="text" name="department" id="department" class="input-line" style="flex-grow: 1; width: 100%;">

                </div>

            </td>

            

            <td style="width: 23%; border: none; padding: 0; padding-right: 10px; vertical-align: bottom;">

                <div style="display: flex; align-items: flex-end; width: 100%;">

                    <span class="label" style="white-space: nowrap;">ตึก</span>

                    <input type="text" name="building" class="input-line" value="" style="flex-grow: 1; width: 100%;">

                </div>

            </td>

            

            <td style="width: 10%; border: none; padding: 0; padding-right: 10px; vertical-align: bottom;">

                <div style="display: flex; align-items: flex-end; width: 100%;">

                    <span class="label" style="white-space: nowrap;">ชั้น</span>

                    <input type="text" name="floor" class="input-line text-center" value="" style="flex-grow: 1; width: 100%;">

                </div>

            </td>

            

            <td style="width: 22%; border: none; padding: 0; vertical-align: bottom;">

                <div style="display: flex; align-items: flex-end; width: 100%;">

                    <span class="label" style="white-space: nowrap;">เบอร์โทรศัพท์ภายใน</span>

                    <input type="text" name="internal_phone" id="internal_phone" class="input-line" style="flex-grow: 1; width: 100%;">

                </div>

            </td>

            

        </tr>

    </table>



            <div class="section-title">สมัครปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ : ในตำแหน่งดังนี้</div>

            <table class="checkbox-table">

                <tr>

                    <td><label><input type="checkbox" name="apply_pos" value="แพทย์" checked> แพทย์</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="พยาบาล"> พยาบาล</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="เภสัชกร"> เภสัชกร</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="นักฟิสิกส์การแพทย์"> นักฟิสิกส์การแพทย์</label></td>

                </tr>

                <tr>

                    <td><label><input type="checkbox" name="apply_pos" value="นักเทคโนโลยีหัวใจ"> นักเทคโนโลยีหัวใจและทรวงอก</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="นักรังสีการแพทย์"> นักรังสีการแพทย์</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="นักเทคนิคการแพทย์"> นักเทคนิคการแพทย์</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="ผู้ปฏิบัติงานเภสัชกรรม"> ผู้ปฏิบัติงานเภสัชกรรม</label></td>

                </tr>

                <tr>

                    <td><label><input type="checkbox" name="apply_pos" value="ผู้ปฏิบัติงานพยาบาล"> ผู้ปฏิบัติงานพยาบาล</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="พนักงานช่วยเหลือคนไข้"> พนักงานช่วยเหลือคนไข้</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="นักกิจกรรมบำบัด"> นักกิจกรรมบำบัด</label></td>

                    <td><label><input type="checkbox" name="apply_pos" value="นักกายภาพบำบัด"> นักกายภาพบำบัด</label></td>

                </tr>

                <tr>

                    <td style="display: flex; align-items: flex-end; width: 100%;">

                        <label style="white-space: nowrap; margin-right: 5px;">

                            <input type="checkbox" name="apply_pos" value="อื่นๆ"> อื่นๆ

                        </label>

                        <input type="text" name="apply_pos_other" class="input-line" style="min-width: 100px;">

                    </td>                

                </tr>

            </table>



            <div class="form-row">

                <div class="form-group" style="width: 150;">

                    <span class="label">เลขที่ใบประกอบวิชาชีพ</span>

                    <input type="text" name="license_no" class="input-line" style="width: calc(100% - 150px);"  required>

                </div>
                <div id="line_new_patients_container" class="form-group" style="width: 50%; padding-left: 20px; vertical-align: top;">
                    <span class="label">รับผู้ป่วยใหม่ทาง Line (คน)</span>
                    <input type="number" name="line_new_patients" class="input-line" style="width: 60px; text-align: center;" value="10">
                </div>

            </div>

            <div class="form-row">

                <div class="form-group" style="width: 100%;">

                    <span class="label">วันและเวลาที่ปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ</span>

                    <input type="text" name="work_time" class="input-line"  required>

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

                            <input type="text" name="applicant_signature" class="input-line text-center" style="width: 150px;" >

                        </div>

                        

                        <div class="d-flex align-items-end justify-content-center">

                            <span>(</span>

                            <input type="text" name="signature_name" id="signature_name" class="input-line text-center" style="width: 150px; font-weight: bold;">

                            <span>)</span>

                        </div>

                        

                        <div>

                            วันที่ <span id="current_date" class="input-line" style="padding: 0 15px; display: inline-block; min-width: 100px; text-align: center;"></span>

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

                    <input type="file" name="doc_license" class="form-control" accept="application/pdf, image/*" required>

                </div>

            </div>



            <div class="mb-4 row align-items-center">

                <div class="col-md-7">

                    <span class="fw">2. สำเนาบัตรประจำตัวประชาชน/บัตรประจำตัวพนักงาน พร้อมรับรองสำเนาถูกต้อง จำนวน 1 ฉบับ</span>

                    <span class="text-danger small d-block">*รองรับเฉพาะ PDF หรือไฟล์รูปภาพเท่านั้น</span>

                </div>

                <div class="col-md-5 no-print">

                    <input type="file" name="doc_citizen" class="form-control" accept="application/pdf, image/*" required>

                </div>

            </div>



            <div class="mb-4 row align-items-center">

                <div class="col-md-7">

                    <span class="fw">3. สำเนาทะเบียนบ้าน พร้อมรับรองสำเนาถูกต้อง จำนวน 1 ฉบับ</span>

                    <span class="text-danger small d-block">*รองรับเฉพาะ PDF หรือไฟล์รูปภาพเท่านั้น</span>

                </div>

                <div class="col-md-5 no-print">

                    <input type="file" name="doc_house_reg" class="form-control" accept="application/pdf, image/*" required>

                </div>

            </div>



        </div>



            <div class="approval-section">

                <div class="approval-box" style="display: flex; flex-direction: column; justify-content: space-between; font-size: 12px !important;">

                    <div>

                        <div class="approval-title" style="font-size: 13px; font-weight: bold;">สำหรับเจ้าหน้าที่ผู้รับเอกสาร</div>

                        

                        <div class="mb-2">

                            <label><input type="checkbox" name="admin_status" value="ครบถ้วน" style="transform: scale(0.9);" disabled> เอกสารครบถ้วน</label>

                        </div>

                        

                        <div class="d-flex align-items-end mb-2 w-100">

                            <label class="me-1" style="white-space: nowrap;">

                                <input type="checkbox" name="admin_status" value="ไม่ครบถ้วน" style="transform: scale(0.9);" disabled> เอกสารไม่ครบถ้วน เนื่องจาก

                            </label>

                            <input type="text" name="admin_reason" class="input-line" style="flex-grow: 1; font-size: 12px !important;" readonly>

                        </div>

                    </div>

                    

                    <div class="mt-2" style="text-align: center; line-height: 1.8;">

                        <div class="d-flex align-items-end justify-content-center">

                            <span style="white-space: nowrap;">ลงชื่อ</span>

                            <input type="text" name="admin_sign_name" class="input-line text-center" style="width: 160px; font-size: 12px !important;" readonly>

                        </div>

                        <div class="text-muted" style="font-size: 11px;">( เจ้าหน้าที่ผู้รับตรวจสอบผ่านระบบ )</div>

                        

                        <div class="d-flex align-items-end justify-content-center mt-1">

                            <span style="white-space: nowrap;">วันที่</span>

                            <input type="text" name="admin_sign_day" class="input-line text-center" style="width: 30px; font-size: 12px !important;" readonly>

                            <span class="mx-1">/</span>

                            <input type="text" name="admin_sign_month" class="input-line text-center" style="width: 70px; font-size: 12px !important;" readonly>

                            <span class="mx-1">/</span>

                            <input type="text" name="admin_sign_year" class="input-line text-center" style="width: 45px; font-size: 12px !important;" readonly>

                        </div>

                    </div>

                </div>

                

                <div class="approval-box" style="display: flex; flex-direction: column; justify-content: space-between; font-size: 12px !important;">

                    <div>

                        <div class="approval-title" style="font-size: 13px; font-weight: bold;">สำหรับผู้มีอำนาจอนุมัติ</div>

                        

                        <div class="mb-2">

                            <label><input type="checkbox" name="approver_status" value="อนุมัติ" style="transform: scale(0.9);" disabled> เห็นควรอนุมัติ</label>

                        </div>

                        

                        <div class="d-flex align-items-end mb-2 w-100">

                            <label class="me-1" style="white-space: nowrap;">

                                <input type="checkbox" name="approver_status" value="ไม่อนุมัติ" style="transform: scale(0.9);" disabled> ไม่อนุมัติ เนื่องจาก

                            </label>

                            <input type="text" name="approver_reason" class="input-line" style="flex-grow: 1; font-size: 12px !important;" readonly>

                        </div>

                    </div>

                    

                    <div class="mt-2" style="text-align: center; line-height: 1.8;">

                        <div class="d-flex align-items-end justify-content-center">

                            <span style="white-space: nowrap;">ลงชื่อ</span>

                            <input type="text" name="approver_sign_name" class="input-line text-center" style="width: 160px; font-size: 12px !important;" readonly>

                        </div>

                        <div class="text-muted" style="font-size: 11px;">( อนุมัติผ่านระบบอิเล็กทรอนิกส์ )</div>

                        

                        <div class="d-flex align-items-end justify-content-center mt-1">

                            <span style="white-space: nowrap;">วันที่</span>

                            <input type="text" name="approver_sign_day" class="input-line text-center" style="width: 30px; font-size: 12px !important;" readonly>

                            <span class="mx-1">/</span>

                            <input type="text" name="approver_sign_month" class="input-line text-center" style="width: 70px; font-size: 12px !important;" readonly>

                            <span class="mx-1">/</span>

                            <input type="text" name="approver_sign_year" class="input-line text-center" style="width: 45px; font-size: 12px !important;" readonly>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </form>



    <script>

        /**
         * แสดงวันที่ปัจจุบันในรูปแบบปฏิทินไทยเมื่อหน้าเว็บโหลดเสร็จ
         */
        window.addEventListener('DOMContentLoaded', () => {

            // วันที่ปัจจุบันเป็นแบบปฏิทินไทย

            const today = new Date();

            document.getElementById('current_date').innerText = today.toLocaleDateString('th-TH', {

                year: 'numeric', month: 'long', day: 'numeric'

            });

        });

/**
 * ตรวจสอบไฟล์รูปถ่ายที่ผู้สมัครเลือก และแสดงภาพตัวอย่าง (Preview) ในหน้าฟอร์มทันทีผ่าน FileReader
 */
document.getElementById('doctor_photo_input').addEventListener('change', function(event) {

    const file = event.target.files[0];

    if (file) {

        // ตรวจสอบว่าเป็นไฟล์รูปภาพจริงไหม

        if (!file.type.startsWith('image/')) {

            alert('กรุณาเลือกเฉพาะไฟล์รูปภาพเท่านั้นครับ');

            return;

        }



        const reader = new FileReader();

        reader.onload = function(e) {

            const previewImg = document.getElementById('photo_preview');

            const photoText = document.getElementById('photo_text');

            

            // นำพาร์ทรูปภาพไปใส่ในแท็ก img และสั่งให้แสดงผลแทนตัวหนังสือ

            previewImg.src = e.target.result;

            previewImg.style.display = 'block';

            if (photoText) {

                photoText.style.display = 'none';

            }

        }

        reader.readAsDataURL(file);

    }

});

    </script>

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

<script>
/**
 * ผูก Event กับ Checkbox ตำแหน่งที่สมัคร เพื่อควบคุมการแสดงช่องรับผู้ป่วยใหม่ทาง Line
 */
document.addEventListener('DOMContentLoaded', function() {
    var checkboxes = document.querySelectorAll('input[name="apply_pos"]');
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].addEventListener('change', toggleLinePatients);
    }
    toggleLinePatients();
});

/**
 * แสดงช่อง "รับผู้ป่วยใหม่ทาง Line (คน)" เฉพาะเมื่อมีการเลือกตำแหน่ง "แพทย์" เท่านั้น
 */
function toggleLinePatients() {
    var doctorChecked = false;
    var checkboxes = document.querySelectorAll('input[name="apply_pos"]');
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].value === 'แพทย์' && checkboxes[i].checked) {
            doctorChecked = true;
            break;
        }
    }
    var container = document.getElementById('line_new_patients_container');
    if (container) {
        container.style.display = doctorChecked ? 'inline-block' : 'none';
    }
}
</script>

</body>

</html>

