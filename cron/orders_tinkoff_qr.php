<?php

// settings ERROR_LEVEL
if (error_reporting() === 0) {
	error_reporting(E_ALL & ~E_STRICT);
	ini_set('error_reporting', E_ALL);
	ini_set('display_errors', 1);
} else {
	error_reporting(E_ALL & ~E_NOTICE);
	ini_set('error_reporting', E_NOTICE);
	ini_set('display_errors', 0);
}

error_reporting(E_ALL & ~E_STRICT);
ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);

version_compare(PHP_VERSION, '5.2', '<') and exit('Requires PHP 5.2 or newer.');

// paths
define('__SITE_PATH',	realpath(dirname(__FILE__)) . '/../');
define('__CONFIG',		__SITE_PATH . 'config/');
define('__HELPERS',		__SITE_PATH . 'includes/helpers/');
define('__ENGINE',		__SITE_PATH . 'includes/engine/');
define('__DAL',			__SITE_PATH . 'includes/dal/');
define('__ENTITIES',	__SITE_PATH . 'includes/entities/');
define('__ENUMS',		__SITE_PATH . 'includes/enums/');

// logs
define('__LOGS',		__SITE_PATH . 'logs/');

include_once __CONFIG . 'config.php';
include_once __CONFIG . 'config.access.php';
include_once __CONFIG . 'config.db.php';

// include classes
include_once __HELPERS . 'eo.php';
include_once __HELPERS . 'common.php';
include_once __HELPERS . 'helper.php';
include_once __HELPERS . 'database.php';
include_once __HELPERS . 'exceptions.php';
include_once __HELPERS . 'uri.php';
include_once __HELPERS . 'logs.php';

// main class
$eo = new eo();

// database
$db_cfg = $DB[DB_ENVIRONMENT];
$database = new database($db_cfg['host'], $db_cfg['database'], $db_cfg['username'], $db_cfg['password']);

try {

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

	// security
	if (!isset($_GET['k']) || $_GET['k'] !== __CRON_KEY) {
		header('HTTP/1.0 403 Forbidden');
		echo '{"error":{"message":"You are forbidden","code":2}}';
		exit;
	}

	$eo->db = $database->getConnection();

	// start
	$limit = 50;
	$transactions = new TransactionsController($eo->db, 'transactions');
	$res = $transactions->get(array('conditions' => array(
				array('k' => 'terminalId', 'v' => __TINKOFF_QR_TERMINAL_ID),
				array('k' => 'externalId', 'v' => null, 'op' => BaseConditionOperationTypeEnum::NOT_EQUAL),
				array('k' => 'status', 'v' => TransactionStatusEnum::ADD)), 'orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC)), 'limits' => array($limit)));

	for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
		$resp = transactionGet($res[$i]->externalId);
		$resp = json_decode($resp);
		if (empty($resp)) continue;
		if ($resp->Success === false) {
			Logs::add(array(sprintf('Transaction not found. OrderId: %s, External ID: %s', $res[$i]->orderId, $res[$i]->externalId), $resp), 'orders_tinkoffqr.error.cron');
			continue;
		}
		if ($resp->Status === 'CONFIRMED') {
			Logs::add($resp, 'orders_tinkoffqr.good.cron.cron');
			$amount = $res[$i]->amount * 100;
			if ($resp->Amount !== $amount) {
				Logs::add(sprintf('Wrong amount. OrderId: %s, Transaction amount: %s, Tinkoff amount: %s', $res[$i]->orderId, $amount, $resp->Amount), 'orders_tinkoffqr.error.cron');
				continue;
			}

			$orderId = isset($resp->OrderId) ? (int)$resp->OrderId : 0;
			if ($orderId === 0) {
				Logs::add('OrderId not set', 'orders_tinkoffqr.error.cron');
				continue;
			}
			$orders = new OrdersController($eo->db, 'orders');
			$order = $orders->byIdGet($orderId);
			if ($order === null) {
				Logs::add(sprintf('Order not found by OrderId: %s', $orderId), 'orders_tinkoffqr.error.cron');
				continue;
			}
			if ($order->status === OrderStatusEnum::FINISH) {
				Logs::add(sprintf('Order already paid. OrderId: %s', $orderId), 'orders_tinkoffqr.error.cron');
				exit;
			}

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
			$statusinfo = orderstatuInfo::create(0, $orderId, null, 'CRON', 'Смена статуса после QR-оплаты', $orderInfo->status);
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
			if (is_null($accountInfo)) {
				Logs::add(sprintf('Accounting not found by OrderId: %s', $orderId), 'orders_tinkoffqr.error.cron');
				continue;
			}
			if ($accountInfo->status === CommonStatusEnum::IN_ACTIVE) {
				Logs::add(sprintf('Order already paid. OrderId: %s', $orderId), 'orders_tinkoffqr.error.cron');
				continue;
			}
			if ($accountInfo->isSurrender)
				Logs::add(sprintf('Debt delete skip for OrderId: %s', $orderId), 'tinkoffqr.pay.pay');
			else {
				$accountings->delete(array('conditions' => array(array('k' => 'orderId', 'v' => $orderId))));
				Logs::add(sprintf('Debt delete for OrderId: %s', $orderId), 'orders_tinkoffqr.good.cron');
				if ($accountInfo->surrender !== 0) {
					$amount = $accountInfo->surrender;
					$description = 'Начисление долга (сдачи) при оплате через QR-код';
					$info = accountingInfo::create(0, $accountInfo->areaId, $accountInfo->dayShiftId, null, $orderId, $amount, $amount, $amount, 0, $accountInfo->userId, $accountInfo->userName, $accountInfo->creatorUserId, $accountInfo->creatorUserName, $description, $accountInfo->direction, $accountInfo->type, true, false, $accountInfo->status);
					$accountings->add(baseInfo::create($info));
					Logs::add(sprintf('Debt QR-pay surrender add for OrderId: %s', $orderId), 'orders_tinkoffqr.good.cron');
				}
				Logs::add(sprintf('Tinkoff QR confirm success for OrderId: %s', $orderId), 'orders_tinkoffqr.finish.cron');
			}
		}
	}

}
catch(Exception $ex) {
	Logs::add($ex, 'exception.orders_tinkoffqr.cron');
	header('HTTP/1.0 500 Internal Server Error');
}

// db close
$eo->db = null;


// private functions

function transactionGet($externalId) {
	$plain = sprintf('%s%s%s', __TINKOFF_QR_PASSWORD, $externalId, __TINKOFF_QR_TERMINAL_ID);
	$token = hash('sha256', $plain);
	$vars = array(
		'TerminalKey'	=> __TINKOFF_QR_TERMINAL_ID,
		'PaymentId'		=> $externalId,
		'Token'			=> $token
	);

	$ch = curl_init();
	curl_setopt_array($ch, array(
		CURLOPT_URL => __TINKOFF_URL . 'GetState',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => json_encode($vars),
		CURLOPT_HTTPHEADER => array('Content-Type: application/json')
	));
	$response = curl_exec($ch);
	curl_close($ch);

	return $response;
}

?>