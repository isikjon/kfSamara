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

	require_once __ENGINE		. 'events.php';
	require_once __ENGINE		. 'orders.php';
	require_once __ENGINE		. 'orderstatuses.php';

	require_once __ENUMS		. 'eventtype.php';
	require_once __ENUMS		. 'orderstatus.php';


	// security
	if (!isset($_GET['k']) || $_GET['k'] !== __CRON_KEY) {
		header('HTTP/1.0 403 Forbidden');
		echo '{"error":{"message":"You are forbidden","code":2}}';
		exit;
	}

	$eo->db = $database->getConnection();

	// start
	$orders = new OrdersController($eo->db, 'orders');
	$res = $orders->get(array('conditions' => array(
				array('k' => 'status', 'v' => OrderStatusEnum::WAITING_USER_ADDED),
				array('k' => 'status', 'v' => OrderStatusEnum::WAITING_USER_PAID, 'con' => BaseConcatinationTypeEnum::CON_OR))));

	$now = time();
	$delay = 6 * 60;

	$orderstatuses = new OrderstatusesController($eo->db, 'orderstatuses');
	$events = new EventsController($eo->db, 'events');

	for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
		$info = $res[$i];
		if (($info->dateCreate + $delay) > $now) continue;
		$orderInfo = new orderInfo();
		if ($info->status === OrderStatusEnum::WAITING_USER_ADDED)
			$orderInfo->status = OrderStatusEnum::USER_ADDED;
		if ($info->status === OrderStatusEnum::WAITING_USER_PAID)
			$orderInfo->status = OrderStatusEnum::USER_PAID;
		$orders->update(baseInfo::create($orderInfo, array(baseConditionInfo::create('id', $info->id))));

		$statusInfo = orderstatuInfo::create(0, $info->id, null, 'CRON', 'Смена статуса после робота', $orderInfo->status);
		$res_status = $orderstatuses->add(baseInfo::create($statusInfo));
		$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res_status['id'], 'dataNew' => json_encode($statusInfo))));

		Logs::add(sprintf('Order status update. ID: %s, Status: %s', $info->id, $orderInfo->status), 'orders_waiting.update');

		@file_get_contents(sprintf('%s%s?phone=%s', __SAYBOT_CANCEL_URL, __SAYBOT_TOKEN, $info->phone));
	}

}
catch(Exception $ex) {
	Logs::add($ex, 'exception.orders_waiting');
	header('HTTP/1.0 500 Internal Server Error');
}

// db close
$eo->db = null;

?>