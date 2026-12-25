<?php
include_once 'ksher_pay_sdk.php';
include_once 'config.php';
$config = ksher_config();

set_time_limit(0);
$class = new KsherPay($config['appid'], $config['privatekey']);
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action == 'native_pay') {
	echo "<br />---------<br />native_pay:<br />";
	$native_pay_data = array(
		"mch_order_no" => $_POST['mch_order_no'],
		"total_fee" => ksher_satang($_POST['total_fee']),
		"fee_type" => $_POST['fee_type'],
		"channel" => $_POST['channel'],
		"notify_url" => $config['base_url'] . '/demo_notify.php', //แจ้งเตือนเมื่อจ่ายสำเร็จ
		);

	$native_pay_response = $class->native_pay($native_pay_data);
	$native_pay_array = json_decode($native_pay_response, true);
	echo "<h1>ค่าที่ส่งไป</h1>";

	if (isset($native_pay_array['code']) && $native_pay_array['code'] == 0 && $native_pay_array['data']['imgdat']) {
		echo "<h2> Successfully Create C Scan B Order</h2>";
		echo "<p>Please scan QR code:<p>";
		echo "\n<img src='" . $native_pay_array['data']['imgdat'] . "'alt='payment qr code'>\n";
	} else {
		echo "<h2> Fail to Create C Scan B Order</h2>";
		echo "<p1> Here's the raw response :</p1>";
	print_r($native_pay_array);
	}
	exit;	
} else if ($action == 'gateway_pay') {
	echo "<br />gateway_pay<br />";
	$gateway_pay_data = array(
		'mch_order_no' => $_POST['mch_order_no'],
		"total_fee" => ksher_satang($_POST['total_fee']),
        "fee_type" => $_POST['fee_type'],
		"channel_list" => 'promptpay,card',
        'mch_code' => $_POST['mch_order_no'],
        'mch_redirect_url' => $config['base_url'],//นำทางไปหน้าที่เราต้องการ เมื่อชำระเงินสำเร็จ
        'mch_redirect_url_fail' => $config['base_url'] . '/fail.php', // หากการชำระไม่สำเร็จ
		'product_name' => $_POST['product_name'],
        'refer_url' => 'http://www.ksher.cn',
		"mch_notify_url" => $config['base_url'] . '/demo_notify.php', // callback
		'device' => '', // responsesivee
		'member_id' => 'pjaspjfpo212312'// รหัสผู้ใช้เพื่อใช้เก็บ บัตร 
	);

    $gateway_pay_response = $class->gateway_pay($gateway_pay_data);
    $gateway_pay_array = json_decode($gateway_pay_response, true);

	if (isset($gateway_pay_array['data']['pay_content'])) {
		echo $gateway_pay_array['data']['pay_content'];
		echo "<h2> Successfully Create Redirect Order</h2>";
		echo '<a href=' . $gateway_pay_array['data']['pay_content'] . '>enter link to pay</a>';
	} else {
		echo "<h2> Fail to create Redirect Order</h2>";
		echo "<p1> Here's the raw response </p1>";
		echo $gateway_pay_response;
    }
    exit();
} else{
	echo "not select";
	exit();
}