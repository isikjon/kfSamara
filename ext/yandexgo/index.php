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

	// security
	// if (!isset($_GET['k']) || ($_GET['k'] !== __SAYBOT_KEY_NO && $_GET['k'] !== __SAYBOT_KEY_YES))
	// 	throw new ForbiddenException('Key not found');

	// $key = $_GET['k'];

	$eo->db = $database->getConnection();

	// methods
	// switch ($key) {
	// 	case __SAYBOT_KEY_NO:
	// 		require_once 'saybot_no.php';
	// 		break;
	// 	case __SAYBOT_KEY_YES:
	// 		require_once 'saybot_yes.php';
	// 		break;
	// 	default: throw new ForbiddenException('Wrong payment key');
	// }

}
catch(ForbiddenException $ex) {
	header('HTTP/1.0 403 Forbidden');
	exit;
}
catch(Exception $ex) {
	Logs::add($ex, 'exception.cron');
	header('HTTP/1.0 500 Internal Server Error');
}

// db close
$eo->db = null;

?>