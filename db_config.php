<?php

require_once __DIR__ . '/config.php';
$app_config = get_app_config();

$serverName = $app_config['db']['server'];
$connectionInfo = array(
    "Database" => $app_config['db']['database'],
    "UID" => $app_config['db']['uid'],
    "PWD" => $app_config['db']['pwd'],
    "CharacterSet" => "UTF-8" 
);

/**
 * ตรวจสอบว่า Error จาก sqlsrv_connect เป็นเพียงคำเตือนของ ODBC Attribute บน PHP 8.3 หรือไม่
 * (เช่น SQLSTATE IM006 / HY092 / 01000) เพื่ออนุญาตให้ลองเชื่อมต่อใหม่โดยปิด WarningsReturnAsErrors ชั่วคราว
 *
 * @param array $errors รายการ error ที่ได้จาก sqlsrv_errors()
 * @return bool คืนค่า true หากเป็นคำเตือน ODBC Attribute ที่ปลอดภัยและสามารถเชื่อมต่อซ้ำได้
 */
if (!function_exists('extratime_is_odbc_attribute_warning')) {
    function extratime_is_odbc_attribute_warning(array $errors): bool
    {
        $found = false;
        foreach ($errors as $error) {
            $state = (string) ($error['SQLSTATE'] ?? '');
            $code = (int) ($error['code'] ?? -1);
            if ($state === 'IM006' && $code === 0 && stripos((string) ($error['message'] ?? ''), 'SQLSetConnectAttr') !== false) {
                $found = true;
                continue;
            }
            if ($state === 'HY092' && $code === 0 && stripos((string) ($error['message'] ?? ''), 'Invalid attribute/option identifier') !== false) {
                continue;
            }
            if ($state === '01000' && in_array($code, [5701, 5703], true)) {
                continue;
            }
            return false;
        }
        return $found;
    }
}

$conn = sqlsrv_connect($serverName, $connectionInfo);

if ($conn === false) {
    $errors = sqlsrv_errors(SQLSRV_ERR_ALL) ?? [];
    if (extratime_is_odbc_attribute_warning($errors)) {
        $warningsAsErrors = sqlsrv_get_config('WarningsReturnAsErrors');
        if ($warningsAsErrors === true && sqlsrv_configure('WarningsReturnAsErrors', false)) {
            try {
                $conn = sqlsrv_connect($serverName, $connectionInfo);
            } finally {
                sqlsrv_configure('WarningsReturnAsErrors', $warningsAsErrors);
            }
        }
    }
}

if (!$conn) {
    die(print_r(sqlsrv_errors(), true));
}

if (!defined('STORAGE_BASE')) {
    define('STORAGE_BASE', $app_config['db']['storage_base'] ?? '');
}

?>
