<?php
// php tests/run.php  (ไม่ต่ออินเทอร์เน็ต ใช้กุญแจที่สร้างใหม่ทุกครั้ง)
require __DIR__ . '/../ksher_pay_sdk.php';
require __DIR__ . '/../config.php';

$failed = 0;
function check($name, $ok)
{
    global $failed;
    echo ($ok ? 'ok   ' : 'FAIL ') . $name . "\n";
    if (!$ok) $failed++;
}

$pair = openssl_pkey_new(array('private_key_bits' => 2048));
openssl_pkey_export($pair, $private);
$details = openssl_pkey_get_details($pair);

$ksher = new KsherPay('mch-test', $private);
$ksher->pubkey = $details['key'];
$data = array('mch_order_no' => '1', 'total_fee' => 1999, 'result' => 'SUCCESS');
$sign = $ksher->ksher_sign($data);

check('own signature is accepted', $ksher->verify_ksher_sign($data, $sign) === 1);
check('changed amount is refused', $ksher->verify_ksher_sign(array('total_fee' => 1) + $data, $sign) !== 1);
check('broken signature is refused', $ksher->verify_ksher_sign($data, 'abcd') !== 1);

check('19.99 baht is 1999 satang', ksher_satang('19.99') === 1999);
check('1 baht is 100 satang', ksher_satang('1') === 100);
foreach (array('abc', '0', '-5') as $bad) {
    $refused = false;
    try { ksher_satang($bad); } catch (InvalidArgumentException $e) { $refused = true; }
    check("amount '$bad' is refused", $refused);
}

putenv('KSHER_APPID');
$refused = false;
try { ksher_config(); } catch (RuntimeException $e) { $refused = true; }
check('missing settings stop the page', $refused);

exit($failed ? 1 : 0);
