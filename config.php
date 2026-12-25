<?php
// ค่าของร้าน อ่านจาก environment เท่านั้น ดูรายชื่อใน .env.example
// ห้ามเขียน private key ลงในไฟล์ที่อยู่ใน git

function ksher_config()
{
    $appid = getenv('KSHER_APPID');
    $keyFile = getenv('KSHER_PRIVATE_KEY_FILE');
    $baseUrl = getenv('KSHER_BASE_URL');

    if (!$appid || !$keyFile || !$baseUrl) {
        throw new RuntimeException('Set KSHER_APPID, KSHER_PRIVATE_KEY_FILE and KSHER_BASE_URL first (see README.md).');
    }
    if (!is_readable($keyFile)) {
        throw new RuntimeException('KSHER_PRIVATE_KEY_FILE cannot be read.');
    }

    return array(
        'appid' => $appid,
        'privatekey' => file_get_contents($keyFile),
        'base_url' => rtrim($baseUrl, '/'),
    );
}

// Ksher รับยอดเป็นสตางค์ (จำนวนเต็ม) เช่น 19.99 บาท = 1999
function ksher_satang($baht)
{
    if (!is_numeric($baht) || $baht <= 0) {
        throw new InvalidArgumentException('total_fee must be a number above 0');
    }
    return (int) round($baht * 100);
}
