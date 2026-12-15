# ระบบสมัครปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ (Extratime Application System)

ระบบจัดการคำขอสมัครปฏิบัติงานคลินิกพิเศษนอกเวลาราชการ และคำขอยุติการปฏิบัติงาน สำหรับบุคลากรทางการแพทย์ (ทั้งแพทย์ภายในและแพทย์ภายนอกโรงพยาบาล) พร้อมระบบยืนยันตัวตนผ่าน Med SSO, การอนุมัติแบบหลายลำดับขั้น (Multi-Step Approval Workflow) และการแจ้งเตือนผ่านอีเมลอัตโนมัติ

---

## ความสามารถหลัก (Key Features)

- **ระบบยืนยันตัวตน (Med SSO Integration)**
  - รองรับการเข้าสู่ระบบผ่าน Single Sign-On (`login.php`, `callback.php`) พร้อมตรวจสอบสิทธิ์ผู้ใช้งานอัตโนมัติตาม Role (`doctor`, `admin`, `dept_head`, `director`)
- **แบบฟอร์มคำขอออนไลน์ 3 ประเภท**
  1. **ใบสมัครแพทย์/บุคลากรภายใน (`index.php` -> `submit_form.php`)** — รองรับการอัปโหลดเอกสาร, Preview รูปถ่าย, และการแสดงช่องกรอกจำนวน "รับผู้ป่วยใหม่ทาง Line (คน)" เฉพาะผู้ที่เลือกตำแหน่งแพทย์
  2. **ใบสมัครแพทย์ภายนอก (`index_external.php` -> `submit_external.php`)** — สำหรับแพทย์ภายนอกโรงพยาบาล พร้อมแนบเอกสารประกอบการพิจารณา
  3. **ใบขอยุติการปฏิบัติงาน (`resign.php` -> `submit_resign.php`)** — สำหรับแจ้งยกเลิกหรือยุติการปฏิบัติงานนอกเวลา
- **สายอนุมัติแบบหลายลำดับขั้น (Approval Workflow)**
  1. ผู้ยื่นคำขอส่งแบบฟอร์ม (`pending`) -> ระบบแจ้งเตือนอีเมลไปยังเจ้าหน้าที่ผู้รับเอกสาร (`Admin`)
  2. เจ้าหน้าที่ตรวจสอบเอกสารและอนุมัติ (`admin_pass`) -> ส่งต่อให้หัวหน้าภาควิชา (`Dept Head`)
  3. หัวหน้าภาควิชา (หรือผู้อำนวยการในกรณีอนุมัติแทน) พิจารณา (`dept_head_pass`) -> ระบบแจ้งเตือนอีเมลไปยังผู้มีอำนาจอนุมัติ (`Director`)
  4. ผู้มีอำนาจอนุมัติขั้นสุดท้าย (`approved` / `rejected`) -> ระบบส่งอีเมลแจ้งผลการพิจารณาให้ผู้ยื่นคำขอทราบอัตโนมัติ
- **แดชบอร์ดและระบบจัดการเอกสาร**
  - `dashboard_internal.php`: ติดตามสถานะคำขอของตนเองสำหรับแพทย์ภายใน
  - `dashboard_external.php`: หน้าหลักสำหรับแพทย์ภายนอก
  - `dashboard_admin.php`: ศูนย์จัดการคำขอสำหรับ Admin / Dept Head / Director พร้อมการ์ดสรุปสถิติและตัวกรองตารางแบบโต้ตอบได้
  - `admin_review.php` + `admin_view_*.php`: หน้าตรวจสอบรายละเอียดแบบฟอร์ม เอกสารแนบ และบันทึกการอนุมัติ/ปฏิเสธ รองรับการพิมพ์แบบฟอร์ม (Print-ready A4 layout)

---

## เทคโนโลยีที่ใช้ (Tech Stack)

- **Backend:** PHP 8.3 (รองรับการจัดการ Warning ของ ODBC Driver บน SQL Server)
- **Database:** Microsoft SQL Server (`sqlsrv`) พร้อมเก็บข้อมูลแบบฟอร์มที่ยืดหยุ่นในรูปแบบ JSON (`form_data`)
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, Vanilla JavaScript
- **Email Service:** PHPMailer (SMTP / HTML Email Template)
- **Authentication:** OAuth / Token-based Med SSO API (cURL + Mozilla CA Bundle)

---

## โครงสร้างไฟล์หลัก (Project Structure)

```text
├── config.php                 # ตัวโหลดการตั้งค่าจาก config.local.php
├── config.example.php         # ตัวอย่างไฟล์ตั้งค่า (Template สำหรับสร้าง config.local.php)
├── db_config.php              # การเชื่อมต่อ SQL Server พร้อมรองรับ PHP 8.3 ODBC warning
├── mailer.php                 # ฟังก์ชันส่งอีเมล PHPMailer และเทมเพลตอีเมล HTML
├── login.php                  # หน้าส่งคำขอเข้าสู่ระบบผ่าน SSO
├── callback.php               # รับ Token จาก SSO, ตรวจสอบสิทธิ์ และสร้าง Session
├── logout.php                 # ล้าง Session และออกจากระบบ
├── index.php                  # แบบฟอร์มใบสมัครสำหรับบุคลากรภายใน
├── index_external.php         # แบบฟอร์มใบสมัครสำหรับแพทย์ภายนอก
├── resign.php                 # แบบฟอร์มขอยุติการปฏิบัติงาน
├── submit_form.php            # บันทึกใบสมัครภายใน + แจ้งเตือนอีเมล
├── submit_external.php        # บันทึกใบสมัครภายนอก + แจ้งเตือนอีเมล
├── submit_resign.php          # บันทึกใบขอยุติ + แจ้งเตือนอีเมล
├── dashboard_internal.php     # แดชบอร์ดประวัติคำขอของแพทย์ภายใน
├── dashboard_external.php     # แดชบอร์ดสำหรับแพทย์ภายนอก
├── dashboard_admin.php        # แดชบอร์ดผู้ดูแลและผู้อนุมัติ (Admin / Dept Head / Director)
├── admin_review.php           # ประมวลผลการอนุมัติ/ไม่อนุมัติ และส่งอีเมลตามสายงาน
├── admin_view_internal.php    # มุมมองเอกสารใบสมัครภายในสำหรับผู้อนุมัติ
├── admin_view_external.php    # มุมมองเอกสารใบสมัครภายนอกสำหรับผู้อนุมัติ
├── admin_view_resign.php      # มุมมองเอกสารขอยุติสำหรับผู้อนุมัติ
├── certs/cacert.pem           # CA Bundle สำหรับเชื่อมต่อ HTTPS/SSO API
├── images/                    # โลโก้และรูปภาพประกอบระบบ
└── PHPMailer/                 # ไลบรารีสำหรับส่งอีเมล SMTP
```

---

## การติดตั้งและใช้งาน (Setup)

1. **Clone โปรเจกต์** ลงบนเว็บเซิร์ฟเวอร์ที่รองรับ PHP 8.x พร้อม Extension `sqlsrv` และ `curl`
2. **สร้างไฟล์ตั้งค่าส่วนตัว** โดยคัดลอก `config.example.php` เป็น `config.local.php`
   ```bash
   cp config.example.php config.local.php
   ```
3. **แก้ไขค่าใน `config.local.php`** ให้ตรงกับสภาพแวดล้อมของคุณ:
   - `app_url`: URL หลักของระบบ
   - `db`: ข้อมูลเชื่อมต่อ SQL Server (`server`, `database`, `uid`, `pwd`)
   - `mail`: ข้อมูลบัญชี SMTP สำหรับส่งอีเมลแจ้งเตือน
   - `sso`: `client_id` และ URL สำหรับเชื่อมต่อระบบ SSO
   - `notify`: อีเมลผู้รับผิดชอบ (`admin_email`, `director_email`)
4. ตรวจสอบสิทธิ์การเขียนไฟล์ของโฟลเดอร์ `uploads/` เพื่อให้ระบบจัดเก็บไฟล์แนบจากผู้สมัครได้

> **หมายเหตุ:** ไฟล์ `config.local.php`, `uploads/` และ log ถูกตั้งค่าไว้ใน `.gitignore` เพื่อป้องกันข้อมูลลับและเอกสารส่วนบุคคลรั่วไหลสู่ Public Repository
