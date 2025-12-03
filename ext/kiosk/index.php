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
define('__SITE_PATH',	realpath(dirname(__FILE__)) . '/../../');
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
include_once __HELPERS . 'geo.php';
include_once __HELPERS . 'database.php';
include_once __HELPERS . 'exceptions.php';
include_once __HELPERS . 'uri.php';
include_once __HELPERS . 'logs.php';

// output
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: *");
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Content-Type: application/json; charset=UTF-8');

// main class
$eo = new eo();

// database
$db_cfg = $DB[DB_ENVIRONMENT];
$database = new database($db_cfg['host'], $db_cfg['database'], $db_cfg['username'], $db_cfg['password']);

try {

	// security
	if (!isset($_GET['key']) || $_GET['key'] !== __KIOSK_API_KEY)
		throw new ForbiddenException('You are forbidden');

	$eo->db = $database->getConnection();

	$method = $_GET['method'];

	// get POST data
	$postData = file_get_contents('php://input');
	$postData = json_decode($postData, true);
	if ($_POST) $postData = $_POST;

	$output = array();

	// methods
	switch ($method) {
		case 'productsGet':
			require_once 'kiosk_products_get.php';
			break;
		case 'clientGet':
			require_once 'kiosk_client_get.php';
			break;
		case 'orderCreate':
			require_once 'kiosk_order_create.php';
			break;
		case 'orderConfirm':
			require_once 'kiosk_order_confirm.php';
			break;
		default: throw new ForbiddenException('Wrong method');
	}

}
catch(ForbiddenException $ex) {
	Logs::add($ex, 'forbiddenexception.kiosk.api');
	header('HTTP/1.0 403 Forbidden');
	$output = array('code' => 3, 'message' => $ex->message);
}
catch(NotFoundException $ex) {
	Logs::add($ex, 'notfoundexception.kiosk.api');
	header('HTTP/1.0 404 Not Found', true);
	$output = array('code' => 6, 'message' => $ex->message);
}
catch(Exception $ex) {
	Logs::add($ex, 'exception.kiosk.api');
	header('HTTP/1.0 500 Internal Server Error');
	$output = array('code' => 1);
}

// db close
$eo->db = null;

echo json_encode($output);

?>