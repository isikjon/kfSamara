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
define('__SITE_PATH',	realpath(dirname(__FILE__)) . '/../../../');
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

$output = '';

try {
	$key = isset($_POST['key']) ? $_POST['key'] : null;
	$method = isset($_POST['method']) ? $_POST['method'] : null;

	// security
	if (is_null($key) || !in_array($key, array(__COURIER_GET_KEY, __COURIER_PAY_KEY)))
		throw new ForbiddenException('You are forbidden');
	if (is_null($method))
		throw new NotFoundException('Method not found');

	$eo->db = $database->getConnection();

	// methods
	switch ($method) {
		case 'auth':
			if ($key !== __COURIER_GET_KEY) throw new ForbiddenException('Wrong auth key');
			require_once 'couriers_get.php';
			break;
		case 'payment':
			if ($key !== __COURIER_PAY_KEY) throw new ForbiddenException('Wrong payment key');
			require_once 'couriers_payment.php';
			break;
	}

}
catch(ForbiddenException $ex) {
	Logs::add($ex, 'forbiddenexception.ext.courier');
	$output = array('code' => 3, 'message' => 'Доступ запрещен');
	header('HTTP/1.0 403 Forbidden');
}
catch(NotFoundException $ex) {
	Logs::add($ex, 'notfoundexception.ext.courier');
	$output = array('code' => 6, 'message' => 'Курьер не найден', 'description' => $ex->message);
	header('HTTP/1.0 404 Not Found', true);
}
catch(ExitException $ex) {
	$output = array('code' => 6, 'message' => $ex->message);
	header('HTTP/1.0 404 Not Found', true);
}
catch(Exception $ex) {
	Logs::add($ex, 'exception.ext.courier');
	header('HTTP/1.0 500 Internal Server Error');
}

// db close
$eo->db = null;

echo json_encode($output);

?>