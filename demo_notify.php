<?php

include_once 'ksher_pay_sdk.php';
include_once 'config.php';
$config = ksher_config();
$time = date("Y-m-d H:i:s", time());
$class = new KsherPay($config['appid'], $config['privatekey']);

//1.การรับข้อมูลพารามิเตอร์ (Receive Parameters)
$input = file_get_contents("php://input");
tempLog("------notify data ".$time." begin------" );

$query = urldecode($input);
if( !$query){
    tempLog("NO RETURN DATA" );
    echo json_encode(array('result'=>'FAIL',"msg"=>'NO RETURN DATA'));
    exit;
}

//2.การตรวจสอบความถูกต้องของพารามิเตอร์ (Validate Parameters)
$data_array = json_decode($query,true);
tempLog("notify data :".json_encode( $data_array) );
if( !isset( $data_array['data']) || !isset( $data_array['data']['mch_order_no']) || !$data_array['data']['mch_order_no']){
    tempLog("notify data FAIL" );
    echo json_encode(array('result'=>'FAIL',"msg"=>'RETURN DATA ERROR'));
    exit;
}
//3.การดำเนินการในการประมวลผลคำสั่งซื้อ (Process Order)
if( array_key_exists("code", $data_array)
    && array_key_exists("sign", $data_array)
    && array_key_exists("data", $data_array)
    && array_key_exists("result", $data_array['data'])
    && $data_array['data']["result"] == "SUCCESS"){
    //3.การตรวจสอบความถูกต้องของลายเซ็นดิจิทัล (Digital Signature Validation)
    $verify_sign = $class->verify_ksher_sign($data_array['data'], $data_array['sign']);
    tempLog("IN IF function sign :". $verify_sign );
    if( $verify_sign==1 ){
        //การอัพเดทข้อมูลของคำสั่งซื้อ (Update Order Information) change order status
        //....
        tempLog('change order status');
        echo json_encode(array('result'=>'SUCCESS',"msg"=>'OK'));
    } else {
        tempLog('VERIFY_KSHER_SIGN_FAIL');
        echo json_encode(array('result'=>'Fail',"msg"=>'VERIFY_KSHER_SIGN_FAIL'));
    }
}
//4.การส่งข้อมูลกลับให้ผู้ใช้งาน (Return Information)
tempLog("------notify data ".$time." end------" );



function tempLog( $string ){
    if( !$string ) return false;
    $file = dirname(__FILE__)."/notify_log_".date("Ymd").".txt";
    $handle = fopen( $file, 'a+');
    fwrite( $handle , $string."\r");
    fclose( $handle );
}
