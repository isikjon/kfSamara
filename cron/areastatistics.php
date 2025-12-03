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

	require_once __ENGINE	. 'areas.php';
	require_once __ENGINE	. 'areastatistics.php';
	require_once __ENGINE	. 'dayshifts.php';
	require_once __ENGINE	. 'orders.php';

	require_once __ENUMS	. 'commonstatus.php';
	require_once __ENUMS	. 'ratetype.php';

	// security
	if (!isset($_GET['k']) || $_GET['k'] !== __CRON_KEY) {
		header('HTTP/1.0 403 Forbidden');
		echo '{"error":{"message":"You are forbidden","code":2}}';
		exit;
	}

	$eo->db = $database->getConnection();

	// start
	$orders = new OrdersController($eo->db, 'orders');
	$areastatistics = new AreaStatisticsController($eo->db, 'areastatistics');
	$dayshifts = new DayshiftsController($eo->db, 'dayshifts');
	$areas = new AreasController($eo->db, 'areas');

	Logs::add('Area statistics start', 'areastatistics');

	$res_ares = $areas->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE))));
	foreach ($res_ares as $area) {
		$ds = $dayshifts->lastInActiveGet($area->id);
		$res = $orders->finishByDayShift($ds->id);

		$log = array(); // orders rate
		$users = array(); // users rate

		$ratePositive = 0;
		$rateNegative = 0;
		$rateNeutral = 0;

		$info = new areaStatisticInfo();
		$info->areaId = $area->id;
		$info->areaName = $area->name;
		$info->dayShiftId = $ds->id;
		$info->dayShiftDate = $ds->date;
		$info->ordersCount = sizeof($res);

		for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
			$orderInfo = $res[$i];
			$r = 0;
			switch ($orderInfo->rating) {
				case 1:
					$r = RateTypeEnum::NEGATIVE;
					$ratePositive++;
					break;
				case 2:
					$r = RateTypeEnum::POSITIVE;
					$rateNegative++;
					break;
				default:
					$r = RateTypeEnum::NEUTRAL;
					$rateNeutral++;
					break;
			}
			array_push($log, array('id' => $orderInfo->id, 'rate' => $r));
		}

		$info->rate = ($ratePositive * 2) + ($rateNegative * -2) + ($rateNeutral * 1);
		$info->ordersWithRate = $ratePositive + $rateNegative;
		$info->ordersPositive = $ratePositive;
		$info->ordersNegative = $rateNegative;
		$info->ordersNeutral = $rateNeutral;

		$info->log = sizeof($log) ? json_encode($log) : null;
		$info->users = sizeof($users) ? json_encode($users) : null;

		$areastatistics->add(baseInfo::create($info));
	}

	Logs::add('Area statistics finish', 'areastatistics');

}
catch(Exception $ex) {
	Logs::add($ex, 'exception.areastatistics');
	header('HTTP/1.0 500 Internal Server Error');
}

// db close
$eo->db = null;

?>