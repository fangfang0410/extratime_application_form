<?php
/**
 * ตัวอย่างไฟล์ตั้งค่าระบบ (Template)
 * ให้คัดลอกไฟล์นี้เป็นชื่อ config.local.php แล้วกรอกค่าจริงสำหรับใช้งานบน Server
 */
return [
    'app_url' => 'https://example.com/extratime_application',
    'db' => [
        'server'       => 'YOUR_DB_SERVER_IP',
        'database'     => 'YOUR_DATABASE_NAME',
        'uid'          => 'YOUR_DB_USERNAME',
        'pwd'          => 'YOUR_DB_PASSWORD',
        'storage_base' => '//YOUR_STORAGE_SERVER/share_name',
    ],
    'mail' => [
        'host'           => 'smtp.gmail.com',
        'username'       => 'your-email@gmail.com',
        'password'       => 'YOUR_SMTP_APP_PASSWORD',
        'port'           => 587,
        'from_email'     => 'noreply@example.com',
        'from_name'      => 'ระบบบริการแพทย์นอกเวลา',
        'reply_to_email' => 'no-reply@example.com',
        'reply_to_name'  => 'No Reply',
    ],
    'sso' => [
        'client_id'    => 'YOUR_MED_SSO_CLIENT_ID',
        'login_url'    => 'https://sso.example.com/login',
        'api_base_url' => 'https://sso.example.com/api/Hr/GetPersonal',
        'redirect_uri' => 'https://example.com/extratime_application/callback.php',
    ],
    'notify' => [
        'admin_email'    => 'admin@example.com',
        'director_email' => 'director@example.com',
    ],
];
