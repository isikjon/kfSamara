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

	require_once __ENGINE	. 'clientpromocodes.php';
	require_once __ENGINE	. 'dayshifts.php';
	require_once __ENGINE	. 'orders.php';
	require_once __ENGINE	. 'orderstatuses.php';
	require_once __ENGINE	. 'pushes.php';
	require_once __ENGINE	. 'settings.php';

	require_once __ENUMS	. 'clientpromocodetarget.php';
	require_once __ENUMS	. 'commonstatus.php';
	require_once __ENUMS	. 'promocodetype.php';
	require_once __ENUMS	. 'orderpickup.php';
	require_once __ENUMS	. 'orderstatus.php';

	// security
	if (!isset($_GET['k']) || $_GET['k'] !== __CRON_KEY) {
		header('HTTP/1.0 403 Forbidden');
		echo '{"error":{"message":"You are forbidden","code":2}}';
		exit;
	}

	$eo->db = $database->getConnection();

	// start
	date_default_timezone_set('Europe/Samara');

	Logs::add('Orders delay check', 'orders_delay_discount');

	$settings = new SettingsController($eo->db, 'settings');
	$set = $settings->byCodeGet('courier-delay-discount');
	if ($set->value === '1') {
		Logs::add('Orders delay check start', 'orders_delay_discount');
		$set = $settings->byCodeGet('courier-delay-discount-days');
		$days = (int)$set->value * 24 * 60 * 60;
		$set = $settings->byCodeGet('courier-delay-discount-percent');
		$discountPercent = (int)$set->value;
		$set = $settings->byCodeGet('courier-delay-discount-percent-max');
		$discountMax = (int)$set->value;

		$orders = new OrdersController($eo->db, 'orders');
		$orderstatuses = new OrderstatusesController($eo->db, 'orderstatuses');
		$clientpromocodes = new ClientpromocodesController($eo->db, 'clientpromocodes');
		$pushes = new PushesController();

		$dayshifts = new DayshiftsController($eo->db, 'dayshifts');
		$ds = $dayshifts->activeGet();

		for ($a = 0, $b = sizeof($ds); $a < $b; $a++) {
			$res = $orders->delayGet($ds[$a]->id);
			Logs::add(sprintf('Orders delay count: %s, DayShiftId: %s', sizeof($res), $ds[$a]->id), 'orders_delay_discount');
			for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
				$orderInfo = $res[$i];
				if ($orderInfo->isPickup === OrderPickupEnum::PICKUP) continue;
				$res_statuses = $orderstatuses->byStatusesGet($orderInfo->id, array(OrderStatusEnum::COURIER_DONE,OrderStatusEnum::FINISH));
				if (sizeof($res_statuses) > 0) {
					$statusInfo = $res_statuses[0];
					$endDate = $orderInfo->dateCreate + (60 * 60 * ($orderInfo->delayMode === 1 ? 2 : 1.5) + (20 * 60));
					if ($endDate > $statusInfo->dateCreate) continue;

					$last = $endDate - $statusInfo->dateCreate;

					$delay_time = ceil($last / 60);

					$discount = ceil($last / (60 * 5)) * $discountPercent;
					if ($discount > $discountMax) $discount = $discountMax;

					$info = new orderInfo();
					$info->isDelay = 1;
					$orders->update(baseInfo::create($info, array(baseConditionInfo::create('id', $orderInfo->id))));

					Logs::add(sprintf('Order delay discount update. ID: %s', $orderInfo->id), 'orders_delay_discount');

					$code = sprintf('OD-%s-%s', $orderInfo->id, $discount);
					$dateTill = time() + $days;
					$description = sprintf('Скидка %s%% за опоздание заказа на %s мин', $discount, $delay_time);

					$promoInfo = clientpromocodInfo::create(0, $orderInfo->clientId, $orderInfo->id, $code, $discount, PromoCodeTypeEnum::PERCENT, CommonStatusEnum::ACTIVE, 1, ClientPromoCodeTargetEnum::ORDER_DELAY, $description, $dateTill);
					$clientpromocodes->add(baseInfo::create($promoInfo));

					Logs::add(sprintf('Discount add. ID: %s, ClientId: %s', $orderInfo->id, $orderInfo->clientId), 'orders_delay_discount');

					$pushes->delay($orderInfo->clientId, $discount, $dateTill);
				}
			}
		}
	}

}
catch(Exception $ex) {
	Logs::add($ex, 'exception.orders_delay_discount');
	header('HTTP/1.0 500 Internal Server Error');
}

// db close
$eo->db = null;

?>