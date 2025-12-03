<?php
$st = microtime(true);

// PHP init
ini_set('memory_limit', '-1');

// Allow from any origin
if (isset($_SERVER['HTTP_ORIGIN'])) {
	// Decide if the origin in $_SERVER['HTTP_ORIGIN'] is one
	// you want to allow, and if so:
	header("Access-Control-Allow-Origin: *");
	header('Access-Control-Allow-Credentials: true');
	//header('Access-Control-Max-Age: 86400');    // cache for 1 day
}
// Access-Control headers are received during OPTIONS requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
	if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
		// may also be using PUT, PATCH, HEAD etc
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
	if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
		header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
	exit;
}

version_compare(PHP_VERSION, '5.2', '<') and exit('Requires PHP 5.2 or newer.');

// paths
define('__SITE_PATH',	realpath(dirname(__FILE__)) . '/');
define('__CONFIG',		__SITE_PATH . 'config/');
define('__CONTROLLERS',	__SITE_PATH . 'includes/controllers/');
define('__VIEW',		__SITE_PATH . 'includes/view/');
define('__COMPONENTS',	__SITE_PATH . 'includes/view/componets/');
define('__HELPERS',		__SITE_PATH . 'includes/helpers/');
define('__ENGINE',		__SITE_PATH . 'includes/engine/');
define('__DAL',			__SITE_PATH . 'includes/dal/');
define('__ENTITIES',	__SITE_PATH . 'includes/entities/');
define('__ENUMS',		__SITE_PATH . 'includes/enums/');
define('__PLUGINS',		__SITE_PATH . 'plugins/vendor/');

// logs
define('__LOGS',		__SITE_PATH . 'logs/');

// paths assets
define('__ASSETS',		__SITE_PATH . 'assets/');

include_once __CONFIG . 'config.php';
include_once __CONFIG . 'config.access.php';
include_once __CONFIG . 'config.db.php';
include_once __CONFIG . 'config.routes.php';

// settings ERROR_LEVEL
if (DB_ENVIRONMENT === 'development') {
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
}
else error_reporting(0);

// include classes
require __HELPERS . 'eo.php';
require __HELPERS . 'common.php';
require __HELPERS . 'helper.php';
require __HELPERS . 'geo.php';
require __HELPERS . 'cookies.php';
require __HELPERS . 'database.php';
require __HELPERS . 'exceptions.php';
require __HELPERS . 'uri.php';
require __HELPERS . 'minify.php';
require __HELPERS . 'logs.php';

// main class
$eo = new eo();
$eo->startTime = $st;

// uri
$eo->uri = new uri();

// database
$db_cfg = $DB[DB_ENVIRONMENT];
$database = new database($db_cfg['host'], $db_cfg['database'], $db_cfg['username'], $db_cfg['password']);

if (isset($_GET['ref'])) {
	$param = $_GET['ref'];
	echo "<script>localStorage.setItem('refcode', \"$param\");</script>";
	echo "<script>window.location.href = 'https://kfsamara.ru';</script>";
}

if (!$eo->uri->isapi) {
	$template = '';
	try {

		// functions
		function settingGet($code, $settings) {
			foreach ($settings as $s) {
				if ($s->code === $code) return $s->value;
			}
			return null;
		}
		function contentsGet($link, $contents) {
			return $contents->get(array('conditions' => array(array('k' => 'link', 'v' => $link ? $link : '/')), 'orders' => array(array('k' => 'sortOrder', 'isd' => BaseOrderTypeEnum::DESC))));
		}
		function adsGet($link, $ads) {
			return $ads->get(array('conditions' => array(array('k' => 'link', 'v' => $link ? $link : '/'))));
		}
		function pageInfoGet() {
			$pageInfo = new pagInfo();
			$pageInfo->title = __SITE_NAME;
			$pageInfo->description = __SITE_DESCRIPTION;
			$pageInfo->keywords = __SITE_KEYWORDS;
			return $pageInfo;
		}
		function pageInfoSettingsGet($settingsAll) {
			if (is_null($settingsAll)) return pageInfoGet();
			$pageInfo = new pagInfo();
			$pageInfo->title = settingGet('site-name', $settingsAll);
			$pageInfo->description = settingGet('site-description', $settingsAll);
			$pageInfo->keywords = settingGet('site-keywords', $settingsAll);
			return $pageInfo;
		}
		function pageInfoDefaultSet(pagInfo $pageInfo, $settingsAll) {
			$pi = pageInfoSettingsGet($settingsAll);
			$pageInfo->title = $pageInfo->title ?? $pi->title;
			$pageInfo->description = $pageInfo->description ?? $pi->description;
			$pageInfo->keywords = $pageInfo->keywords ?? $pi->keywords;
			return $pageInfo;
		}
		function categoryGet($id, $categories) {
			foreach ($categories as $cat) {
				if ($cat->id === $id) return $cat;
			}
			return null;
		}
		function sectionGet($id, $sections) {
			foreach ($sections as $sec) {
				if ($sec->id === $id) return $sec;
			}
			return null;
		}

		// prepare

		require_once __ENGINE	. 'ads.php';
		require_once __ENGINE	. 'categories.php';
		require_once __ENGINE	. 'clients.php';
		require_once __ENGINE	. 'clientaddresses.php';
		require_once __ENGINE	. 'contents.php';
		require_once __ENGINE	. 'discounts.php';
		require_once __ENGINE	. 'lotteries.php';
		require_once __ENGINE	. 'orders.php';
		require_once __ENGINE	. 'pages.php';
		require_once __ENGINE	. 'products.php';
		require_once __ENGINE	. 'sections.php';
		require_once __ENGINE	. 'settings.php';
		require_once __ENGINE	. 'stories.php';

		require_once __ENTITIES	. 'access.php';

		require_once __ENUMS	. 'accesstype.php';
		require_once __ENUMS	. 'commonstatus.php';
		require_once __ENUMS	. 'clientstatus.php';
		require_once __ENUMS	. 'measuretype.php';
		require_once __ENUMS	. 'ordertype.php';

		$routes = new routes();

		// pageInfo
		$pageInfo = pageInfoGet();

		// db connect
		$eo->db = $database->getConnection();

		$ads = new AdsController($eo->db, 'ads');
		$categories = new CategoriesController($eo->db, 'categories');
		$contents = new ContentsController($eo->db, 'contents');
		$clients = new ClientsController($eo->db, 'clients');
		$clientaddresses = new ClientAddressesController($eo->db, 'clientaddresses');
		$discounts = new DiscountsController($eo->db, 'discounts');
		$lotteries = new LotteriesController($eo->db, 'lotteries');
		$orders = new OrdersController($eo->db, 'orders');
		$pages = new PagesController($eo->db, 'pages');
		$products = new ProductsController($eo->db, 'products');
		$sections = new SectionsController($eo->db, 'sections');
		$settings = new SettingsController($eo->db, 'settings');
		$stories = new StoriesController($eo->db, 'stories');

		// sitemap
		//if ($eo->uri->origin === 'sitemap.xml') $sitemap->generate();

		// settings
		$sets = $settings->get();
		$settingsAll = array();
		foreach ($sets as $s) {
			$c = new stdClass();
			$c->code = $s->code;
			$c->value = $s->value;
			$c->areaId = $s->areaId ? (int)$s->areaId : null;
			array_push($settingsAll, $c);
		}
		$settingsListJSON = json_encode($settingsAll);

		// client
		$clientId = (int)cookies::get('user_id');
		$clientAddressesAll = array();
		if ($clientId) $clientAddressesAll = $clientaddresses->get(array('conditions' => array(array('k' => 'clientId', 'v' => $clientId))));
		$clientAddressesListJSON = json_encode($clientAddressesAll);
		
		// holidays check
		if (settingGet('holidays', $settingsAll)) {
			$pageInfo->title = settingGet('site-name', $settingsAll);
			$pageInfo->description = settingGet('site-description', $settingsAll);
			$pageInfo->keywords = settingGet('site-keywords', $settingsAll);
			throw new ExitException('holidays');
		}
		// start
		if (sizeof($eo->uri->path) === 0) {
			$storiesList = $stories->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE)),'orders' => array(array('k' => 'sortOrder', 'isd' => BaseOrderTypeEnum::DESC))));
			$sectionsAll = $sections->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE)),'orders' => array(array('k' => 'sortOrder', 'isd' => BaseOrderTypeEnum::ASC))));
			$categoriesAll = $categories->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE)),'orders' => array(array('k' => 'sortOrder', 'isd' => BaseOrderTypeEnum::ASC))));
			$orderHollidaysList = $orders->holidays($clientId);
			$lastLotery = $lotteries->lastWinnerGet();
			$contentsAll = contentsGet('/', $contents);
			$adsAll = adsGet('/', $ads);
			$productsList = array();
			$productsItems = $products->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE),array('k' => 'siteHide', 'v' => CommonStatusEnum::IN_ACTIVE)),'orders' => array(array('k' => 'sortOrder', 'isd' => BaseOrderTypeEnum::DESC))));
			$productsAll = array();
			for ($i = 0, $j = sizeof($productsItems); $i < $j; $i++) {
				if ($productsItems[$i]->area1Off === 1 && $productsItems[$i]->area2Off === 1) continue;
				$sec = sectionGet($productsItems[$i]->sectionId, $sectionsAll);
				if ($sec) {
					if ($productsItems[$i]->categoryId === 0) {
						array_push($productsAll, $productsItems[$i]);
						continue;
					}
					$cat = categoryGet($productsItems[$i]->categoryId, $categoriesAll);
					if ($cat) 
						array_push($productsAll, $productsItems[$i]);
				}
			}
			$productsSections = array_reduce(
				$productsAll,
				function($carry, $item) {
					$arr = isset($carry[$item->sectionId]) ? $carry[$item->sectionId] : array();
					array_push($arr, $item);
					$carry[$item->sectionId] = $arr;
					return $carry;
				},
				array()
			);
			foreach ($productsSections as $p) {
				$cats = array_reduce(
					$p,
					function($carry, $item) {
						$arr = isset($carry[$item->categoryId]) ? $carry[$item->categoryId] : array();
						array_push($arr, $item);
						$carry[$item->categoryId] = $arr;
						return $carry;
					},
					array()
				);
				usort($cats, function($a, $b) use ($categoriesAll) {
					$cat1 = categoryGet($a[0]->categoryId, $categoriesAll);
					$cat2 = categoryGet($b[0]->categoryId, $categoriesAll);
					if ($cat1 === null || $cat2 === null) return false;
					return $cat1->sortOrder < $cat2->sortOrder;
				});
				$productsList[$p[0]->sectionId] = $cats;
			}
			$productsListJSON = json_encode($productsAll);
			$discountsAll = $discounts->get(array('orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC))));
			$discountsListJSON = json_encode($discountsAll);
			$storiesListJSON = json_encode($storiesList);
			$pageInfo->title = settingGet('site-name', $settingsAll);
			$pageInfo->description = settingGet('site-description', $settingsAll);
			$pageInfo->keywords = settingGet('site-keywords', $settingsAll);
			$template = 'main';
		} else {
			$path = $eo->uri->path[0];
			if ($path === 'mobile') {
				require_once __VIEW . 'mobile.html';
				exit;
			}
			$contentsAll = contentsGet($path, $contents);
			$adsAll = adsGet('/', $ads);
			$routeInfo = $routes->in($eo->uri->origin);
			if (!is_null($routeInfo)) {
				if ($routeInfo->controller !== null) require_once __CONTROLLERS . $routeInfo->controller . '.php';
				throw new ExitException($routeInfo->template);
			}
			$path = str_replace('/', '', $path);
			$pi = $pages->get(array('conditions' => array(array('k' => 'link', 'v' => $path))));
			if (sizeof($pi) > 0) {
				$pageInfo = pageInfoDefaultSet($pi[0], $settingsAll);
				if (isset($eo->uri->qs['s']) && $eo->uri->qs['s'] === '1') {
					if ($pageInfo->isSimple) throw new ExitException('simple');
				}
				throw new ExitException('static');
			}
			$sectionInfo = $sections->get(array('conditions' => array(array('k' => 'link', 'v' => $path))));
			if (sizeof($sectionInfo) > 0) {
				$sectionInfo = $sectionInfo[0];
				$productsList = array();
				$productsAll = $products->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE),array('k' => 'sectionId', 'v' => $sectionInfo->id),array('k' => 'siteHide', 'v' => CommonStatusEnum::IN_ACTIVE)),'orders' => array(array('k' => 'sortOrder', 'isd' => BaseOrderTypeEnum::DESC))));
				if (sizeof($productsAll) > 0) {
					$productsSections = array_reduce(
						$productsAll,
						function($carry, $item) {
							$arr = isset($carry[$item->sectionId]) ? $carry[$item->sectionId] : array();
							array_push($arr, $item);
							$carry[$item->sectionId] = $arr;
							return $carry;
						},
						array()
					);
					foreach ($productsSections as $p) {
						$cats = array_reduce(
							$p,
							function($carry, $item) {
								$arr = isset($carry[$item->categoryId]) ? $carry[$item->categoryId] : array();
								array_push($arr, $item);
								$carry[$item->categoryId] = $arr;
								return $carry;
							},
							array()
						);
						$productsList[$p[0]->sectionId] = $cats;
					}
					$productsListJSON = json_encode($productsAll);
					$discountsAll = $discounts->get(array('orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC))));
					$discountsListJSON = json_encode($discountsAll);
					$pageInfo->title = $sectionInfo->name;
					$pageInfo->description = $sectionInfo->description ?? settingGet('site-description', $settingsAll);
					$pageInfo->keywords = $sectionInfo->keywords ?? settingGet('site-keywords', $settingsAll);
					throw new ExitException('sections');
				}
			}
			$pageInfo = pageInfoSettingsGet($settingsAll);
			throw new NotFoundException(sprintf('Page %s not found', $path));
		}
	}
	catch (ExitException $ex) {
		$template = $ex->message;
	}
	catch(DBException $ex) {
		Logs::add($ex, 'dbexception.index');
		header('HTTP/1.0 400 Bad Request');
		$template = '500';
	}
	catch(ForbiddenException $ex) {
		Logs::add($ex, 'forbiddenexception.index');
		header('HTTP/1.0 403 Forbidden');
		$template = '403';
	}
	catch(AuthException $ex) {
		Logs::add($ex, 'authexception.index');
		header('HTTP/1.0 401 Unauthorized');
		$template = '401';
	}
	catch(ArgumentException $ex) {
		Logs::add($ex, 'argument.index');
		header('HTTP/1.0 500 Internal Server Error');
		$template = '500';
	}
	catch(NotFoundException $ex) {
		Logs::add($ex, 'notfoundexception.index', true);
		header('HTTP/1.0 404 Not Found');
		$template = '404';
	}
	catch(Exception $ex) {
		Logs::add($ex);
		header('HTTP/1.0 500 Internal Server Error');
		$template = '500';
	}

	ob_start();
		require_once __VIEW . $template . '.html';
		$eo->output = ob_get_contents();
	ob_end_clean();

	$eo->loaded()->render();

	// db close
	$eo->db = null;

	exit;
}

// api block

function sendSMS($db, $phone, $test = false) {
	$host	= __SMS_API_URL;
	$port	= __SMS_API_PORT;
	$login	= __SMS_LOGIN;
	$password	= __SMS_PASSWORD;
	$sender	= __SMS_SENDER;
	$wapurl	= __SMS_WAPURL;

	$date = time() - (60 * 60 * 12);
	$stmt = $db->prepare("SELECT * FROM sms WHERE phone = :phone AND DateCreate > :date");
	$stmt->bindValue(':phone', $phone);
	$stmt->bindValue(':date', $date);
	$stmt->execute();
	$row = $stmt->fetch(PDO::FETCH_ASSOC);
	if ($row) {
		echo 'more-sms';
		exit();
	}

	$code = sprintf('%04d', mt_rand(0, 9999));
	$text = 'Код подтверждения '. $code .' ';


	if ($test) {
		$stmt = $db->prepare("INSERT INTO sms (Phone, Text, Code, Session, DateCreate) VALUES ('$phone', '$text', '$code', '', UNIX_TIMESTAMP())");
		$stmt->execute();
		echo 'get-code-newpassword';
		exit();
	} else {
		$fp = fsockopen($host, $port, $errno, $errstr);
		if (!$fp) {
			echo "errno: $errno \nerrstr: $errstr\n";
			exit();
		}

		fwrite($fp, 'GET /send/' .
			'?phone=' . rawurlencode($phone) .
			'&text=' . rawurlencode($text) .
			($sender ? 'sender=' . rawurlencode($sender) : '') .
			($wapurl ? '&wapurl=' . rawurlencode($wapurl) : '') .
			" HTTP/1.0\n");
		fwrite($fp, 'Host: ' . $host . "\r\n");
		if ($login !== '') fwrite($fp, 'Authorization: Basic '. base64_encode($login .':'. $password) ."\n");
		fwrite($fp, "\n");
		$response = '';
		while(!feof($fp)) $response .= fread($fp, 1);
		fclose($fp);
		list($other, $responseBody) = explode("\r\n\r\n", $response, 2);

		$stmt = $db->prepare("INSERT INTO sms (Phone, Text, Code, Session, DateCreate) VALUES ('$phone', '$text', '$code', '$response', UNIX_TIMESTAMP())");
		$stmt->execute();
		return true;
		//return $responseBody;
	}
}

if (isset($_POST['do']) and $_POST['do'] === 'auth') {
	$phone = (isset($_POST['phone']) and $_POST['phone']) ? $_POST['phone'] : '';
	$code = (isset($_POST['code']) and $_POST['code']) ? $_POST['code'] : '';
	$password = (isset($_POST['password']) and $_POST['password']) ? $_POST['password'] : '';
	$newpassword = (isset($_POST['newpassword']) and $_POST['newpassword']) ? $_POST['newpassword'] : '';

	if (!$phone) {
		echo 'error-phone';
		exit();
	}

	$db = $database->getConnection();

	$clients_stmt = $db->prepare("SELECT * FROM clients WHERE Phone = :phone");
	$clients_stmt->bindValue(':phone', $phone);
	$clients_stmt->execute();
	$clients_row = $clients_stmt->fetch(PDO::FETCH_ASSOC);

	if ($phone and $code and $newpassword) {
		$code_stmt = $db->prepare("SELECT * FROM sms WHERE Phone = :phone AND Code = :code");
		$code_stmt->bindValue(':phone', $phone);
		$code_stmt->bindValue(':code', $code);
		$code_stmt->execute();
		$code_row = $code_stmt->fetch(PDO::FETCH_ASSOC);

		if ($code_row) {
			$pass = md5($newpassword);
			if ($clients_row) {
				$stmt = $db->prepare("UPDATE clients SET Password = :pass WHERE id = :id");
				$stmt->execute([
					':pass' => $pass,
					':id' => $clients_row['id']
				]);
				cookies::set('user_id', $clients_row['id']);
				cookies::set('password', $newpassword);
				echo 'ok';
			} else {
				$stmt = $db->prepare("INSERT INTO clients (Phone, Password, DateCreate) VALUES ('$phone', '$pass', UNIX_TIMESTAMP())");
				$stmt->execute();
				cookies::set('user_id', $clients_row['id']);
				cookies::set('password', $newpassword);
				echo 'ok';
			}
		} else {
			echo 'error-code';
		}
	} elseif ($phone and $password) {
		$pass = md5($password);
		if ($clients_row and $clients_row['Password'] === $pass) {
			cookies::set('user_id', $clients_row['id']);
			cookies::set('password', $password);
			echo 'ok';
		} else {
			echo 'error-password';
		}
	} else {
		if ($clients_row) {
			if ($clients_row['Password']) {
				echo 'get-password';
			} else {
				$result = sendSMS($db, $phone, true);
				echo 'get-code-newpassword';
			}
		} else {
			$result = sendSMS($db, $phone, true);
			echo 'get-code-newpassword';
		}
	}

	exit();
}



// output
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: *");
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Content-Type: application/json; charset=UTF-8');

try {

	// notice and error handler
	function errHandle($errNo, $errStr, $errFile, $errLine) {
		$msg = "$errStr in $errFile on line $errLine";
		if (DB_ENVIRONMENT === 'development') echo $msg;
		else throw new Exception($msg, $errNo);
	}
	set_error_handler('errHandle');

	// db connect
	$eo->db = $database->getConnection();

	$ctrl = $eo->uri->controller;
	$action = $eo->uri->action;
	$id = $eo->uri->id;

	if ($ctrl === '' || $action === '') throw new ForbiddenException('You are forbidden');

	// access init
	$access = new access();
	$access->init(json_decode(file_get_contents(__CONFIG . 'access.json'), true));
	// check forbidden end-points
	if ($access::checkForbidden($ctrl, array('sms'))) throw new ForbiddenException('Method not allowed');

	// token
	if ($ctrl === 'tokens') {
		// tokens handler
		throw new ForbiddenException('Operation not allowed');
	}

	// get POST data
	$postData = file_get_contents('php://input');
	$postData = json_decode($postData, true);
	if ($_POST) $postData = $_POST;

	// logs
	if ($ctrl === 'logs' && $action === 'add') {
		Logs::add($postData);
		echo json_encode(array('code' => 0));
		exit;
	}

	// license
	require_once __ENGINE	. 'license.php';
	require_once __ENUMS	. 'commonstatus.php';

	// $license = new LicenseController($eo->db, 'license');
	// $licenseInfo = $license->get(array('conditions' => array(array('k' => 'apiKey', 'v' => __KEY),array('k' => 'domain', 'v' => $eo->uri::host()))));
	// if (is_null($licenseInfo) || sizeof($licenseInfo) === 0) throw new ForbiddenException('License not found');
	// else if ($licenseInfo[0]->status === CommonStatusEnum::IN_ACTIVE) throw new ForbiddenException('License expired');

	// security
	require __ENGINE . 'tokens.php';
	//require __ENTITIES	. 'token.php';

	$tokens = new TokensController($eo->db, 'tokens');
	//$tokens->delete(null);

	$token = null;
	if ($ctrl === 'users' && $action === 'login') {
		/*
		require __ENGINE . 'users.php';
		if (empty($postData)) throw new AuthException('User not found');
		$users = new UsersController($eo->db, 'users');
		$userInfo = $users->get($postData);
		if ($userInfo === null || sizeof($userInfo) !== 1) throw new AuthException('User not allowed');
		$token = helper::guidGet();
		$baseInfo = baseInfo::create(tokenInfo::create(0, $userInfo[0]->id, $token, null, helper::expireGet()), null, null, null);
		$res = $tokens->add($baseInfo);
		if (is_null($res)) throw new AuthException('Token not created');
		echo json_encode(array('code' => 0, 'data' => array('token' => $token, 'user' => helper::forbiddenKeysRemove($userInfo))));
		exit;
		*/
	} else {
		// определить список методов которым не нужен токен! либо ждать от них secret key
		if ($ctrl === 'dispatchercalls' && $action === 'newcall') {
		} else {
			$headers = getallheaders();
			$token = isset($headers['Authentication']) ? $headers['Authentication'] : (isset($headers['authentication']) ? $headers['authentication'] : null);
			if (is_null($token)) throw new AuthException('Token not found');
			if (in_array($token, array(__API_KEY, __API_KEY_FULL))) $tokenInfo = tokenInfo::create(0, 0, $token);
			else {
				$tokenInfo = $tokens->get(array('conditions' => array(array('k' => 'token', 'v' => $token))));
				if (empty($tokenInfo)) throw new AuthException('Token expire');
				//update token
				//$tokens->update();
			}
		}
	}

	// check access
	if ($token === __API_KEY) {
		if (!$access->allow(new accessInfo($ctrl, $action))) throw new ForbiddenException(sprintf('Controller not allowed. Controller: %s, Action: %s', $ctrl, $action));
	}
	
	// main action
	$ctrl_file = __ENGINE . $ctrl . '.php';
	if (!file_exists($ctrl_file)) throw new NotFoundException('Method not found');

	require $ctrl_file;
	$controllerName = $ctrl . 'controller';
	$class = new $controllerName($eo->db, $ctrl);

	if (!method_exists($class, $action)) throw new NotFoundException('Action not found');

	// remove forbidden keys
	$data = $class->$action($postData);
	$data = helper::forbiddenKeysRemove($data);

    /////////////////////////API_TO_NEW_SITE////////////

    $res = strpos($action,'get');

    if($res === false && !isset($_GET['from_new_site'])) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.kfdostavka.ru/api_crm/prod-updates");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_TIMEOUT_MS, 4000);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'ctrl' => $ctrl,
            'action' => $action,
            'postData' => $postData,
            'response' => $data,
        ]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        curl_close($ch);
    }
/////////////////////////////////////////

	$eo->output = array('code' => 0, 'data' => $data);
}
catch(DBException $ex) {
	Logs::add($ex, 'dbexception.index.api');
	header('HTTP/1.0 400 Bad Request');
	$eo->output = array('code' => 2, 'message' => $ex->message);
}
catch(ForbiddenException $ex) {
	Logs::add($ex, 'forbiddenexception.index.api');
	header('HTTP/1.0 403 Forbidden');
	$eo->output = array('code' => 3, 'message' => $ex->message);
}
catch(AuthException $ex) {
	Logs::add($ex, 'authexception.index.api');
	header('HTTP/1.0 401 Unauthorized');
	$eo->output = array('code' => 4, 'message' => $ex->message);
}
catch(ArgumentException $ex) {
	Logs::add($ex, 'argument.index.api');
	header('HTTP/1.0 500 Internal Server Error');
	$eo->output = array('code' => 5, 'message' => $ex->message);
}
catch(NotFoundException $ex) {
	Logs::add($ex, 'notfoundexception.index.api');
	header('HTTP/1.0 404 Not Found', true);
	$eo->output = array('code' => 6, 'message' => $ex->message);
}
catch(Exception $ex) {
	Logs::add($ex);
	header('HTTP/1.0 500 Internal Server Error');
	$eo->output = array('code' => 1);
}

// db close
$eo->db = null;

// output
echo json_encode($eo->output);

?>