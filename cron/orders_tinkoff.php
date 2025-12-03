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

	require_once __ENGINE		. 'transactions.php';

	require_once __ENUMS		. 'transactionstatus.php';
	require_once __ENUMS		. 'transactionpaymentsource.php';
	require_once __ENUMS		. 'transactionpaymenttype.php';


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
				array('k' => 'paymentType', 'v' => TransactionPaymentTypeEnum::ONLINE),
				array('k' => 'externalId', 'v' => null, 'op' => BaseConditionOperationTypeEnum::NOT_EQUAL),
				array('k' => 'source', 'v' => TransactionPaymentSourceEnum::TINKOFF),
				array('k' => 'status', 'v' => TransactionStatusEnum::ADD)), 'orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC)), 'limits' => array($limit)));

	for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
		$resp = transactionGet($res[$i]->externalId);
		$resp = json_decode($resp);
		if (empty($resp)) continue;
		if ($resp->Success === false) {
			Logs::add(array(sprintf('Transaction not found. Order ID: %s, External ID: %s', $res[$i]->orderId, $res[$i]->externalId), $resp), 'orders_tinkoff.error');
			continue;
		}
		if ($resp->Status === 'CONFIRMED') {
			Logs::add($resp, 'orders_tinkoff.good');
			$amount = $res[$i]->amount * 100;
			if ($resp->Amount !== $amount) {
				Logs::add(sprintf('Wrong amount. Order ID: %s, Transaction amount: %s, Tinkoff amount: %s', $res[$i]->orderId, $amount, $resp->Amount), 'orders_tinkoff.error');
				continue;
			}
			@file_get_contents(sprintf('%s?orderId=%s', __SBER_SUCCESS_URL, $res[$i]->externalId));
		}
	}

}
catch(Exception $ex) {
	Logs::add($ex, 'exception.orders_tinkoff');
	header('HTTP/1.0 500 Internal Server Error');
}

// db close
$eo->db = null;


// private functions

function transactionGet($externalId) {
	$plain = sprintf('%s%s%s', __TINKOFF_PASSWORD, $externalId, __TINKOFF_TERMINAL_ID);
	$token = hash('sha256', $plain);
	$vars = array(
		'TerminalKey'	=> __TINKOFF_TERMINAL_ID,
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