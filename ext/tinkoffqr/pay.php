<?php

	// $var = array(
	// 	'TerminalKey'	=> '1692793891996',
	// 	'OrderId'		=> '576610',
	// 	'Success'		=> true,
	// 	'Status'		=> 'CONFIRMED',
	// 	'PaymentId'		=> 3865403571,
	// 	'ErrorCode'		=> '0',
	// 	'Amount'		=> 53000,
	// 	'CardId'		=> 392584424,
	// 	'Pan'			=> '220070******8570',
	// 	'ExpDate'		=> '0431',
	// 	'RebillId'		=> 1412686831,
	// 	'Token'			=> '98105ac95d324fd1969a839ad71ff5a7339b63c117d6f6aef48d0f77083e0356'
	// );

	require_once __ENGINE		. 'accountings.php';
	require_once __ENGINE		. 'courierorders.php';
	require_once __ENGINE		. 'events.php';
	require_once __ENGINE		. 'ordermoneyreports.php';
	require_once __ENGINE		. 'orders.php';
	require_once __ENGINE		. 'orderstatuses.php';
	require_once __ENGINE		. 'transactions.php';

	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'eventtype.php';
	require_once __ENUMS		. 'ordermoneyreportsstatus.php';
	require_once __ENUMS		. 'orderpaymenttype.php';
	require_once __ENUMS		. 'orderpaid.php';
	include_once __ENUMS  		. 'orderstatus.php';
	require_once __ENUMS		. 'ordertransactionpaymenttype.php';
	require_once __ENUMS		. 'transactionpaymenttype.php';
	require_once __ENUMS		. 'transactionpaymentsource.php';
	require_once __ENUMS		. 'transactionstatus.php';

	// get POST data
	$postData = file_get_contents('php://input');
	$postData = json_decode($postData, true);
	if ($_POST) $postData = $_POST;

	$data = $postData;
	//$data = $var;

	Logs::add($data, 'tinkoffqr.pay.pay.start');

	if ($data === null) ok('Data not set');

	$orderId = isset($data['OrderId']) ? (int)$data['OrderId'] : 0;
	if ($orderId === 0) ok('OrderId not set');
	if ($data['Success'] === false) ok('Payment fail for OrderId: %s', $orderId);
	if ($data['Status'] !== 'CONFIRMED') ok(sprintf('Status not CONFIRMED in OrderId: %s, Status: %s', $orderId, $data['Status']));

	$customerKey = isset($data['CustomerKey']) ? $data['CustomerKey'] : '';
	$recurrent = isset($data['Recurrent']) ? $data['Recurrent'] : '';
	$paymentId = $data['PaymentId'];
	$expDate = isset($data['ExpDate']) ? $data['ExpDate'] : '';
	$cardId = isset($data['CardId']) ? $data['CardId'] : '';
	$rebillId = isset($data['RebillId']) ? $data['RebillId'] : '';
	$pan = isset($data['Pan']) ? $data['Pan'] : '';

	$plain = $data['Amount'] . $cardId . $customerKey . $data['ErrorCode'] . $expDate . $data['OrderId'] . $pan . __TINKOFF_QR_PASSWORD . $paymentId . $rebillId . $recurrent . $data['Status'] . 'true' . __TINKOFF_QR_TERMINAL_ID;
	$token = hash('sha256', $plain);
	Logs::add(array($plain, $token, $data['Token']), 'tinkoffqr.pay.pay');

	if ($token !== $data['Token']) ok(sprintf('Token not valid in OrderId: %s', $orderId));

	$orders = new OrdersController($eo->db, 'orders');
	$order = $orders->byIdGet($orderId);
	if ($order === null) ok(sprintf('Order not found by OrderId: %s', $orderId));
	if ($order->status === OrderStatusEnum::FINISH) ok(sprintf('Order already paid. OrderId: %s', $orderId));

	$orderInfo = new orderInfo();
	$orderInfo->status = OrderStatusEnum::FINISH;
	$orderInfo->dateFinish = time();
	$orderInfo->isPaid = OrderPaidEnum::PAID;
	$orderInfo->transactionPaymentType = OrderTransactionPaymentTypeEnum::ONLINE;
	$orderInfo->paymentType = OrderPaymentTypeEnum::CARD;
	$orderInfo->isQR = true;

	$orders = new OrdersController($eo->db, 'orders');
	$orders->update(baseInfo::create($orderInfo, array(baseConditionInfo::create('id', $orderId))));

	$orderstatuses = new OrderstatusesController($eo->db, 'orderstatuses');
	$statusinfo = orderstatuInfo::create(0, $orderId, null, $order->clientName, 'Смена статуса после QR-оплаты', $orderInfo->status);
	$res = $orderstatuses->add(baseInfo::create($statusinfo));
	$events = new EventsController($eo->db, 'events');
	$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res['id'], $dataNew = json_encode($statusinfo))));

	$tranInfo = new transactionInfo();
	$tranInfo->source = TransactionPaymentSourceEnum::TINKOFF;
	$tranInfo->paymentType = TransactionPaymentTypeEnum::ONLINE;
	$tranInfo->status = TransactionStatusEnum::FINISH;
	$transactions = new TransactionsController($eo->db, 'transactions');
	$transactions->update(baseInfo::create($tranInfo, array(baseConditionInfo::create('orderId', $orderId))));

	$info = new courierOrderInfo();
	$info->status = CommonStatusEnum::IN_ACTIVE;
	$info->dateModify = time();
	$courierorders = new CourierordersController($eo->db, 'courierorders');
	$courierorders->update(baseInfo::create($info, array(baseConditionInfo::create('orderId', $orderId))));

	$info = new orderMoneyReportInfo();
	$info->status = OrderMoneyReportsStatusEnum::FINISH;
	$info->orderAmountFinal = $order->priceFull;
	$info->isOnline = true;
	$info->isPaid = true;
	$ordermoneyreports = new OrdermoneyreportsController($eo->db, 'ordermoneyreports');
	$ordermoneyreports->update(baseInfo::create($info, array(baseConditionInfo::create('orderId', $orderId))));

	$accountings = new AccountingsController($eo->db, 'accountings');
	$accountInfo = $accountings->byOrderIdGet($orderId);
	if (is_null($accountInfo)) ok(sprintf('Accounting not found by OrderId: %s', $orderId));
	if ($accountInfo->status === CommonStatusEnum::IN_ACTIVE) ok(sprintf('Order already paid. OrderId: %s', $orderId));
	if ($accountInfo->isSurrender)
		Logs::add(sprintf('Debt delete skip for OrderId: %s', $orderId), 'tinkoffqr.pay.pay');
	else {
		$accountings->delete(array('conditions' => array(array('k' => 'orderId', 'v' => $orderId))));
		Logs::add(sprintf('Debt delete for OrderId: %s', $orderId), 'tinkoffqr.pay.pay');
		if ($accountInfo->surrender !== 0) {
			$amount = $accountInfo->surrender;
			$description = 'Начисление долга (сдачи) при оплате через QR-код';
			$info = accountingInfo::create(0, $accountInfo->areaId, $accountInfo->dayShiftId, null, $orderId, $amount, $amount, $amount, 0, $accountInfo->userId, $accountInfo->userName, $accountInfo->creatorUserId, $accountInfo->creatorUserName, $description, $accountInfo->direction, $accountInfo->type, true, false, $accountInfo->status);
			$accountings->add(baseInfo::create($info));
			Logs::add(sprintf('Debt QR-pay surrender add for OrderId: %s', $orderId), 'tinkoffqr.pay.pay');
		}
	}

	Logs::add(sprintf('Tinkoff QR confirm success for OrderId: %s', $orderId), 'tinkoffqr.pay.pay');
/////////////////////////API_TO_NEW_SITE////////////

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.kfdostavka.ru/api_crm/prod-updates");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
curl_setopt($ch, CURLOPT_POST, TRUE);
curl_setopt($ch, CURLOPT_TIMEOUT_MS, 4000);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'ctrl' => 'transaction',
    'action' => 'pay',
    'bank' => 'tinkoffQR',
    'postData' => $data,
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json',
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
curl_close($ch);
/////////////////////////////////////////

	ok();
	exit;

	// functions

	function ok($message = null) {
		if ($message) Logs::add($message, 'tinkoffqr.pay.pay');
		echo 'OK';
		exit;
	}

?>