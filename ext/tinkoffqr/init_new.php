<?php

require_once __ENGINE		. 'orders.php';
require_once __ENGINE		. 'transactions.php';

require_once __ENUMS		. 'orderpaid.php';
include_once __ENUMS  		. 'orderstatus.php';

// headers
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: *");
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Content-Type: application/json; charset=UTF-8');

// prepare
$terminalId		= __TINKOFF_QR_TERMINAL_ID;
$password		= __TINKOFF_QR_PASSWORD;
$description	= __SITE_URL;
$pay_url		= __TINKOFF_URL;
$allowOrderStatuses = array(
    OrderStatusEnum::USER_ADDED,
    OrderStatusEnum::USER_PAID,
    OrderStatusEnum::OPERATOR_WAIT,
    OrderStatusEnum::COOK_WAIT,
    OrderStatusEnum::COOK_ACCEPTED,
    OrderStatusEnum::COOK_DONE,
    OrderStatusEnum::COLLECTOR_WAIT,
    OrderStatusEnum::COLLECTOR_ACCEPTED,
    OrderStatusEnum::COLLECTOR_DONE,
    OrderStatusEnum::LOGIST_WAIT,
    OrderStatusEnum::LOGIST_ACCEPTED,
    OrderStatusEnum::LOGIST_DONE,
    OrderStatusEnum::COURIER_WAIT,
    OrderStatusEnum::COURIER_ACCEPTED,
    OrderStatusEnum::COURIER_IN_ROUTE,
    OrderStatusEnum::COURIER_DONE
);

// get POST data
$postData = file_get_contents('php://input');
$postData = json_decode($postData, true);
if ($_POST) $postData = $_POST;

$data = $postData;

Logs::add($data, 'tinkoffqr.pay.init');

// start
try {
    $orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
    if ($orderId === 0) {
        Logs::add('OrderId not set', 'tinkoffqr.pay.init');
        dbClose($eo);
        exit;
    }
    $amount = isset($data['amount']) ? (int)$data['amount'] : 0;
    if ($amount === 0) {
        Logs::add('Amount not set', 'tinkoffqr.pay.init');
        dbClose($eo);
        exit;
    }
    $orders = new OrdersController($eo->db, 'orders');
    $orderInfo = $orders->byIdGet($orderId);
    if (empty($orderInfo)) {
        $message = sprintf('Order not found. OrderId: %s', $orderId);
        Logs::add($message, 'tinkoffqr.pay.init');
        throw new Exception($message);
    }
    if ($orderInfo->priceFull !== $amount) {
        $message = sprintf('Order amount not equal. OrderId: %s, PriceFull: %s, Amount: %s', $orderId, $orderInfo->priceFull, $amount);
        Logs::add($message, 'tinkoffqr.pay.init');
        throw new Exception($message);
    }
    if (!in_array($orderInfo->status, $allowOrderStatuses)) {
        $message = sprintf('Order in wrong status. OrderId: %s, Status: %s', $orderId, $orderInfo->status);
        Logs::add($message, 'tinkoffqr.pay.init');
        throw new Exception($message);
    }
    if ($orderInfo->isPaid === OrderPaidEnum::PAID) {
        $message = sprintf('Order in isPaid status. OrderId: %s', $orderId);
        Logs::add($message, 'tinkoffqr.pay.init');
        throw new Exception($message);
    }
    // tinkoff init
    $vars = array(
        'TerminalKey'		=> $terminalId,
        'OrderId'			=> $orderId,
        'Amount'			=> $orderInfo->priceFull * 100,
        'Description'		=> sprintf('Оплата заказа %s на %s', $orderId, $description),
        'RedirectDueDate'	=> date('c', strtotime("+20 minutes", time())),
        'Language'			=> 'ru'
    );
    Logs::add($vars, 'tinkoffqr.pay.prepare');
    $ch = curl_init();
    curl_setopt_array($ch, array(
        CURLOPT_URL => $pay_url . 'Init',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($vars),
        CURLOPT_HTTPHEADER => array('Content-Type: application/json')
    ));
    $response = curl_exec($ch);
    curl_close($ch);
    Logs::add($response, 'tinkoffqr.pay.prepare.response');
    $res = json_decode($response, JSON_OBJECT_AS_ARRAY);
    if ($res['Success'] === true) {
        // tinkoff get QR
        $paymentId = $res['PaymentId'];
        $dataType = 'IMAGE';
        $vars = array(
            'TerminalKey'		=> $terminalId,
            'PaymentId'			=> $paymentId,
            'DataType'			=> $dataType,
            'Token'				=> hash('sha256',  $dataType . $password . $paymentId . $terminalId)
        );
        Logs::add($vars, 'tinkoffqr.pay.qr');
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $pay_url . 'GetQr',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($vars),
            CURLOPT_HTTPHEADER => array('Content-Type: application/json')
        ));
        $response = curl_exec($ch);
        curl_close($ch);
        Logs::add($response, 'tinkoffqr.pay.qr.response');
        $res = json_decode($response, JSON_OBJECT_AS_ARRAY);
        if ($res['Success'] === true) {
            $tranInfo = new transactionInfo();
            $tranInfo->externalId = $paymentId;
            $tranInfo->terminalId = $terminalId;
            $transactions = new TransactionsController($eo->db, 'transactions');
            $transactions->update(baseInfo::create($tranInfo, array(baseConditionInfo::create('orderId', $orderId))));
            echo json_encode(array('qr' => $res['Data']));
            dbClose($eo);
            exit;
        }
    }
    if ($res['ErrorCode'] === "8") {
        $vars = array(
            'TerminalKey'		=> $terminalId,
            'OrderId'			=> $orderId,
            'Token'				=> hash('sha256',  $orderId . $password  . $terminalId)
        );

        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $pay_url . 'CheckOrder',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($vars),
            CURLOPT_HTTPHEADER => array('Content-Type: application/json')
        ));
        $response = curl_exec($ch);
        curl_close($ch);

        $res = json_decode($response, JSON_OBJECT_AS_ARRAY);

        if ($res['Success'] === true) {
            $paymentId = $res['Payments'][0]['PaymentId'];

            $dataType = 'IMAGE';
            $vars = array(
                'TerminalKey'		=> $terminalId,
                'PaymentId'			=> $paymentId,
                'DataType'			=> $dataType,
                'Token'				=> hash('sha256',  $dataType . $password . $paymentId . $terminalId)
            );
            $ch = curl_init();
            curl_setopt_array($ch, array(
                CURLOPT_URL => $pay_url . 'GetQr',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode($vars),
                CURLOPT_HTTPHEADER => array('Content-Type: application/json')
            ));
            $response = curl_exec($ch);
            curl_close($ch);

            Logs::add($response, 'tinkoffqr.pay.qr.response2');
            $res = json_decode($response, JSON_OBJECT_AS_ARRAY);
            if ($res['Success'] === true) {
                echo json_encode(array('qr' => $res['Data']));
                dbClose($eo);
                exit;
            }
        }
    }
    throw new Exception('Tinkoff payment notify error');
}
catch(Exception $ex) {
    Logs::add($ex);
    $eo->db = null;
    header('HTTP/1.0 500 Internal Server Error');
    echo json_encode(array('code' => 1, 'message' => $ex->getMessage()));
}


// private functions

function dbClose($eo) {
    $eo->db = null;
}

?>