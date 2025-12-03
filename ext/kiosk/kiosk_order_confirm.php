<?php

	require_once __ENGINE		. 'areas.php';
	require_once __ENGINE		. 'dayshifts.php';
	require_once __ENGINE		. 'pushes.php';
	require_once __ENGINE		. 'orderprints.php';
	require_once __ENGINE		. 'orders.php';
	require_once __ENGINE		. 'settings.php';
	require_once __ENGINE		. 'tg.php';
	require_once __ENGINE		. 'transactions.php';

	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'orderpaid.php';
	require_once __ENUMS		. 'orderstatus.php';
	require_once __ENUMS		. 'ordertransactionpaymenttype.php';
	require_once __ENUMS		. 'transactionstatus.php';
	require_once __ENUMS		. 'transactionpaymentsource.php';
	require_once __ENUMS		. 'transactionpaymenttype.php';

	if (!isset($postData)) {
		Logs::add('Post data not set', 'ext.kiosk_order_confirm');
		throw new Exception('Post data not set');
	}

	Logs::add($postData, 'ext.kiosk_order_confirm');

	$orderId = isset($postData['orderId']) ? (int)$postData['orderId'] : 0;
	if ($orderId === 0) {
		Logs::add('Order ID not set', 'ext.kiosk_order_confirm');
		throw new NotFoundException('Order not found');
	}
	$extrernalId = isset($postData['extrernalId']) ? $postData['extrernalId'] : null;
	if (is_null($extrernalId)) {
		Logs::add('PaymentType not set', 'ext.kiosk_order_confirm');
		throw new NotFoundException('ExtrernalId not set');
	}
	$paymentType = isset($postData['paymentType']) ? (int)$postData['orderId'] : null;
	if (is_null($paymentType)) {
		Logs::add('PaymentType not set', 'ext.kiosk_order_confirm');
		throw new NotFoundException('PaymentType not set');
	}

	$orders = new OrdersController($eo->db, 'orders');
	$orderInfo = $orders->byIdGet($orderId);
	if (is_null($orderInfo)) {
		Logs::add(sprintf('Order not found. ID: %s', $orderId), 'ext.kiosk_order_confirm');
		throw new NotFoundException('Order not found');
	}
	if ($orderInfo->status !== OrderStatusEnum::KIOSK_PREPARE) {
		Logs::add(sprintf('Order status is not KIOSK_PREPARE. ID: %s, Status: %s', $orderId, $orderInfo->status), 'ext.kiosk_order_confirm');
		throw new Exception('Order wrong status');
	}

	$dayshifts = new DayshiftsController($eo->db, 'dayshifts');
	$ds = $dayshifts->get(array('conditions' => array(array('k' => 'areaId', 'v' => $orderInfo->areaId), array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE))));
	
	$info = new orderInfo();
	$info->dayShiftId = $ds[0]->id;
	$info->paymentType = $paymentType === OrderPaymentTypeEnum::CASH ? OrderPaymentTypeEnum::CASH : OrderPaymentTypeEnum::CARD;
	$info->isPaid = OrderPaidEnum::PAID;
	$info->transactionPaymentType = $paymentType === OrderPaymentTypeEnum::CARD ? OrderTransactionPaymentTypeEnum::ONLINE : OrderTransactionPaymentTypeEnum::OFFLINE;
	$orders->update(array('data' => (array)$info, 'conditions' => array(array('k' => 'id', 'v' => $orderId))));

	$status = nextStatusGet($eo);
	$orders->statusUpdate(array('id' => $orderId, 'status' => $status));

	$transactions = new TransactionsController($eo->db, 'transactions');
	$tranInfo = new transactionInfo();
	$tranInfo->externalId = $extrernalId;
	$tranInfo->paymentType = TransactionPaymentTypeEnum::ONLINE;
	$tranInfo->source = TransactionPaymentSourceEnum::KIOSK;
	$tranInfo->status = TransactionStatusEnum::FINISH;
	$transactions->update(baseInfo::create($tranInfo, array(baseConditionInfo::create('orderId', $orderId))));

	// send message to Telegram
	$tg = new TgController();
	$res_tg = $tg->send($orderInfo, false);
	Logs::add($res_tg, 'ext.kiosk_order_confirm.tg');

	$printInfo = orderprintInfo::create(0, $info->areaId, $info->dayShiftId, $orderId, CommonStatusEnum::ACTIVE);
	$orderprints = new OrderPrintsController($eo->db, 'orderprints');
	$orderprints->add(baseInfo::create($printInfo));

	pushCook($orderInfo->clientId);

	$output = array('code' => 0);

	Logs::add($output, 'ext.kiosk_order_confirm.success');


	// private functions
	function nextStatusGet($eo) {
		if (!noDispatcherWork($eo)) return null;
		$settings = new SettingsController($eo->db, 'settings');
		$s = $settings->byCodeGet('no-cook');
		$isNoCook = $s->value === '1';
		$s = $settings->byCodeGet('no-collector');
		$isNoCollector = $s->value === '1';
		$s = $settings->byCodeGet('no-logist');
		$isNoLogist = $s->value === '1';

		$status = OrderStatusEnum::COOK_WAIT;
		if ($isNoCook) {
			$status = OrderStatusEnum::COLLECTOR_WAIT;
			if ($isNoCollector) {
				$status = OrderStatusEnum::LOGIST_WAIT;
				if ($isNoLogist) $status = OrderStatusEnum::COURIER_WAIT;
			}
		}
		return $status;
	}
	function noDispatcherWork($eo) {
		$settings = new SettingsController($eo->db, 'settings');
		$s = $settings->byCodeGet('no-dispatcher-stop');
		date_default_timezone_set('Europe/Samara');
		$stop = new DateTime($s->value);
		$now = new DateTime();
		return $stop > $now;
	}
	function pushCook($clientId) {
		$pushes = new PushesController();
		$pushes->cook($clientId);
	}

?>