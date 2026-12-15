<?php
/**
 * โหลดค่าการตั้งค่าและข้อมูลลับของระบบจากไฟล์ config.local.php
 * (ไฟล์ config.local.php ถูกกำหนดให้อยู่ใน .gitignore เพื่อไม่ให้อัปโหลดขึ้น GitHub)
 *
 * @return array อาร์เรย์ค่าการตั้งค่าของระบบทั้งหมด
 */
function get_app_config(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }

    $local_file = __DIR__ . '/config.local.php';
    if (!is_file($local_file)) {
        http_response_code(500);
        die('ไม่พบไฟล์ตั้งค่าระบบ (config.local.php) กรุณาคัดลอกจาก config.example.php และกรอกค่าให้ครบถ้วน');
    }

    $loaded = require $local_file;
    if (!is_array($loaded)) {
        http_response_code(500);
        die('รูปแบบไฟล์ config.local.php ไม่ถูกต้อง');
    }

    $config = $loaded;
    return $config;
}
