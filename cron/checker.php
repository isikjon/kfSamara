<?php

// settings ERROR_LEVEL
if (error_reporting() === 0) {
	error_reporting(E_ALL & ~E_STRICT);
	ini_set('error_reporting', E_ALL);
	ini_set('display_errors', 1);
} else {
	error_reporting(E_ALL & ~E_NOTICE);
	ini_set('error_reporting', E_NOTICE);
	ini_set('display_errors', 1);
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
include_once __ENUMS  . 'orderstatus.php';

// include classes
include_once __HELPERS . 'eo.php';
include_once __HELPERS . 'common.php';
include_once __HELPERS . 'helper.php';
include_once __HELPERS . 'database.php';
include_once __HELPERS . 'exceptions.php';
include_once __HELPERS . 'uri.php';
include_once __HELPERS . 'logs.php';

// database
$db_cfg = $DB[DB_ENVIRONMENT];
$database = new database($db_cfg['host'], $db_cfg['database'], $db_cfg['username'], $db_cfg['password']);

try {

	// security
	if (!isset($_GET['k']) || $_GET['k'] !== __CRON_KEY) {
		header('HTTP/1.0 403 Forbidden');
		echo '{"error":{"message":"You are forbidden","code":2}}';
		exit;
	}

	if (!isset($_GET['check'])) {
		echo '{"error":{"message":"The check type is not specified"}';
		exit;
	}

	require_once __ENGINE	. 'clients.php';
	require_once __ENGINE	. 'competitionclients.php';
	require_once __ENGINE	. 'competitions.php';
	require_once __ENGINE	. 'clientbalances.php';
	require_once __ENGINE	. 'clientpromocodes.php';
	require_once __ENGINE	. 'clientranks.php';
	require_once __ENGINE	. 'clientranktypes.php';
	require_once __ENGINE	. 'lotteries.php';
	require_once __ENGINE	. 'orders.php';
	require_once __ENGINE	. 'pushes.php';
	require_once __ENGINE	. 'settings.php';

	require_once __DAL		. 'competitionclients.php';
	require_once __DAL		. 'competitions.php';
	require_once __DAL		. 'clientbalances.php';
	require_once __DAL		. 'clientpromocodes.php';
	require_once __DAL		. 'clientranks.php';
	require_once __DAL		. 'lotteries.php';
	require_once __DAL		. 'orders.php';

	require_once __ENUMS	. 'commonstatus.php';
	require_once __ENUMS	. 'lotterystatus.php';
	require_once __ENUMS	. 'orderpickup.php';
	require_once __ENUMS	. 'pushtarget.php';


	$db = $database->getConnection();

	$statuses = array(
		OrderStatusEnum::FINISH,
		OrderStatusEnum::ARCHIVE
	);

	$type = $_GET['check'];

	Logs::add(sprintf('Checker CRON start. Type: %s', $type), 'checker.cron');

	switch ($type) {
		case 'lotteries':
			$lotteries = new LotteriesController($db, 'lotteries');
			$result = $lotteries->get(['conditions' => [['k' => 'dateTill', 'v' => time(), 'op' => BaseConditionOperationTypeEnum::LESS], ['k' => 'status', 'v' => LotteryStatusEnum::ACTIVE]]]);
			if (empty($result)) {
				echo '{"success":{"message":"Активные розыгрыши не найдены"}';
			} else {
				foreach ($result as $lottery) {
					//$lotteries->update(['data' => ['status' => LotteryStatusEnum::FINISH], 'conditions' => [['k' => 'dateTill', 'v' => time(), 'op' => BaseConditionOperationTypeEnum::LESS], ['k' => 'status', 'v' => LotteryStatusEnum::ACTIVE]]]);
				}
				echo '{"success":{"message":"Завершено ' . count($result) . ' розыгрышей"}';
			}
			break;

		case 'competitions':
			$competitionsc = new CompetitionsController($db, 'competitions');
			$clients = new CompetitionClientsController($db, 'competitionclients');
			$date = new DateTime('now');
			$date->modify('first day of last month');
			$date->setTime(0, 0, 0);
			$timestamp = $date->getTimestamp();
			$first_day = new DateTime(date('Y-m-01'));
			$timestamp2 = $first_day->getTimestamp();
			$currentMonth = date('m');
			$competitions = $competitionsc->get(['conditions' => [['k' => 'status', 'v' => 1], /*['k' => 'dateCreate', 'v' => $timestamp, 'op' => 3],*/ ['k' => 'dateCreate', 'v' => $timestamp2, 'op' => 2]]]);
			$count = 0;
			$tg = new TgController();
			if (count($competitions)) {
				$orders = new OrdersController($db, 'orders');
				foreach ($competitions as $competition) {
					$timestampMonth = date('m', $competition->dateCreate);
					if ($timestampMonth !== $currentMonth) {
						switch ($competition->type) {
							# лидер по заказам
							case 0:
								//echo 'Текущий конкурс: №' . $competition->id . '<br>';
								$resClient = $clients->get(['conditions' => [['k' => 'competitionId', 'v' => $competition->id]]]);
								if (empty($resClient)) {
									$result = $db->query('SELECT ClientId, ClientName, Phone, COUNT(*) as Count FROM orders 
										WHERE Status IN (' . implode(',', $statuses) . ') 
										AND ClientId > 0 
										AND DateCreate > ' . $timestamp . ' AND DateCreate < ' . $timestamp2 . ' 
										GROUP BY ClientId, ClientName, Phone ORDER BY COUNT(*) DESC LIMIT 1'
									)->fetchAll();
									if (!empty($result)) {
										$count++;
										//echo 'Определен победитель: (id ' . $result[0]->ClientId . ') ' . $result[0]->ClientName . ' с ' . $result[0]->Count . ' заказами';
										$res_tg = $tg->customSend('Определен победитель: (id ' . $result[0]->ClientId . ') ' . $result[0]->ClientName . ' с ' . $result[0]->Count . ' заказами');
										$db->exec('INSERT INTO competitionclients (CompetitionId, ClientId, ClientName, Phone, DateCreate) VALUES (' . $competition->id . ', "' . $result[0]->ClientId . '", "' . $result[0]->ClientName . '", "' . $result[0]->Phone . '", ' . time() . ')');
										$competitionsc->update(['data' => ['status' => 0], 'conditions' => [['k' => 'id', 'v' => $competition->id]]]);
										if ($competition->discount ?? 0 !== 0) {
											$clientpromocodes = new ClientpromocodesController($db, 'clientpromocodes');
											$promo = helper::generateCode();
											$id = $clientpromocodes->add(['data' => ['clientId' => $result[0]->ClientId, 'code' => $promo, 'type' => 1, 'status' => 1, 'discount' => $competition->discount]]);
											$clientpromocodes->update(['data' => ['status' => 1], 'conditions' => [['k' => 'id', 'v' => $id['id']]]]);
										}
										if ($competition->rankType ?? 0 !== 0) {
											$clientranks = new ClientranksController($db, 'clientranks');
											$id = $clientranks->add(['data' => ['clientId' => $result[0]->ClientId, 'rankType' => $competition->rankType], 'status' => 1]);
											$clientranks->update(['data' => ['status' => 1], 'conditions' => [['k' => 'id', 'v' => $id['id']]]]);
										}
										if ($competition->topUp ?? 0 !== 0) {
											$balances = new ClientbalancesController($db, 'clientbalances');
											$clients = new ClientsController($db, 'clients');
											$id = $balances->add(['data' => ['clientId' => $result[0]->ClientId, 'amount' => $competition->topUp, 'type' => 1, 'status' => 1, 'description' => 'Выигрыш в соревновании (№' . $competition->id . '): ' . $competition->name]]);
											$balance = $clients->get(['conditions' => [['k' => 'id', 'v' => $result[0]->ClientId]]]);
											if (isset($balance[0])) $balance = $balance[0]->balance;
											$clients->update(['data' => ['balance' => $balance + $competition->topUp], 'conditions' => [['k' => 'id', 'v' => $result[0]->ClientId]]]);
											$balances->update(['data' => ['status' => 1], 'conditions' => [['k' => 'id', 'v' => $id['id']]]]);
										}
									}
								} else {
									//echo 'Победитель соревнования по самому большому  количеству заказов: ' . gmdate('M Y', $competition->dateCreate) . ' - ' . $resClient[0]->clientName . ' ' . $resClient[0]->phone;
								}
								//echo '<br>';
								break;
							# самая большая покупка
							case 1:
								//echo 'Текущий конкурс: №' . $competition->id . '<br>';
								$resClient = $clients->get(['conditions' => [['k' => 'competitionId', 'v' => $competition->id]]]);
								if (empty($resClient)) {
									$result = $db->query('SELECT ClientId, ClientName, Phone, Price FROM orders 
										WHERE Price = (SELECT MAX(Price) FROM orders WHERE Status IN (' . implode(',', $statuses) . ') AND DateCreate > ' . $timestamp . ' AND DateCreate < ' . $timestamp2 . ')
										AND Status IN (' . implode(',', $statuses) . ')
										ORDER BY DateCreate ASC LIMIT 1'
									)->fetchAll();
									if (!empty($result)) {
										$count++;
										//echo 'Определен победитель: (id ' . $result[0]->ClientId . ') ' . $result[0]->ClientName . ' с суммой наибольшего заказа: ' . $result[0]->Price . 'р.';
										$res_tg = $tg->customSend('Определен победитель: (id ' . $result[0]->ClientId . ') ' . $result[0]->ClientName . ' с суммой наибольшего заказа: ' . $result[0]->Price . 'р.');
										$db->exec('INSERT INTO competitionclients (CompetitionId, ClientId, ClientName, Phone, DateCreate) VALUES (' . $competition->id . ', "' . $result[0]->ClientId . '", "' . $result[0]->ClientName . '", "' . $result[0]->Phone . '", ' . time() . ')');
										$competitionsc->update(['data' => ['status' => 0], 'conditions' => [['k' => 'id', 'v' => $competition->id]]]);
										if ($competition->discount ?? 0 !== 0) {
											$clientpromocodes = new ClientpromocodesController($db, 'clientpromocodes');
											$promo = helper::generateCode();
											$id = $clientpromocodes->add(['data' => ['clientId' => $result[0]->ClientId, 'code' => $promo, 'type' => 1, 'status' => 1, 'discount' => $competition->discount]]);
											$clientpromocodes->update(['data' => ['status' => 1], 'conditions' => [['k' => 'id', 'v' => $id['id']]]]);
										}
										if ($competition->rankType ?? 0 !== 0) {
											$clientranks = new ClientranksController($db, 'clientranks');
											$id = $clientranks->add(['data' => ['clientId' => $result[0]->ClientId, 'rankType' => $competition->rankType], 'status' => 1]);
											$clientranks->update(['data' => ['status' => 1], 'conditions' => [['k' => 'id', 'v' => $id['id']]]]);
										}
										if ($competition->topUp ?? 0 !== 0) {
											$balances = new ClientbalancesController($db, 'clientbalances');
											$clients = new ClientsController($db, 'clients');
											$id = $balances->add(['data' => ['clientId' => $result[0]->ClientId, 'amount' => $competition->topUp, 'type' => 1, 'status' => 1, 'description' => 'Выигрыш в соревновании (№' . $competition->id . '): ' . $competition->name]]);
											$balance = $clients->get(['conditions' => [['k' => 'id', 'v' => $result[0]->ClientId]]]);
											if (isset($balance[0])) $balance = $balance[0]->balance;
											$clients->update(['data' => ['balance' => $balance + $competition->topUp], 'conditions' => [['k' => 'id', 'v' => $result[0]->ClientId]]]);
											$balances->update(['data' => ['status' => 1], 'conditions' => [['k' => 'id', 'v' => $id['id']]]]);
										}
									} else {
										//echo 'Победитель не определен';
									}
								} else {
									//echo 'Победитель соревнования по самому большому заказу на дату ' . gmdate('M Y', $competition->dateCreate) . ' - ' . $resClient[0]->clientName . ' ' . $resClient[0]->phone;
								}
								//echo '<br>';
								break;
						}
					}
				}
			}
			echo '{"success":{"message":"Завершено ' . $count . ' соревнований"}';
			exit;

		case 'clientstatus':
			$pushes = new PushesController();
			$clientranks = new ClientRanksController($db, 'clientranks');   
			$result = $clientranks->get(['conditions' => [['k' => 'status', 'v' => 1], ['k' => 'dateCreate', 'v' => time() - 2592000, 'op' => 3]], 'orders' => [['k' => 'id', 'isd' => 1]]]);
			foreach ($result as $clientrank) {
				$daysout = floor(($clientrank->dateCreate + 2592000 - time()) / 86400);
				switch ($daysout) {
					case 1:
					case 2:
					case 5:
						pushSend('Статус на KF', sprintf('Ваш статус сгорит через %s! Успейте сделать заказ с максимальной выгодой!', declineDays($daysout)), $clientrank->clientId, $pushes);
						break;
					case 0:
						pushSend('Статус на KF', 'Ваш статус сгорел 😞', $clientrank->clientId, $pushes);
						break;
				}
			} 
			$result = $clientranks->get(['conditions' => [['k' => 'status', 'v' => 1], ['k' => 'dateCreate', 'v' => time() - 2592000, 'op' => 2]]]);
			$count = 0;
			if (!empty($result)) {
				foreach ($result as $clientrank) {
					$clientranks->update(['data' => ['status' => 0], 'conditions' => [['k' => 'id', 'v' => $clientrank->id]]]);
					//echo 'Изменен статус пользователя: ' . $clientrank->clientId . '<br>';
					$count++;
				}
			}
			echo '{"success":{"message":"Изменено ' . $count . ' статусов пользователей"}';
			break;

		case 'clientstatus_month':
			$dt = new DateTime('today');
			$day = $dt->format('d');
			if ($day !== '01') {
			 	break;
			}
			$settings = new SettingsController($db, 'settings');
			$set = $settings->byCodeGet('rank-pickup-amount');
			$pickupMinAmount = $set ? (int)$set->value : 0;
			$clientranktypes = new ClientranktypesController($db, 'clientranktypes');
			$ranktypes = $clientranktypes->get();
			$orders = new OrdersController($db, 'orders');
			$res = $orders->lastMonth();
			$clientsOrders = array();
			foreach ($res as $order) {
				if ($order->clientId === 0) continue;
				if ($order->isPickup === OrderPickupEnum::PICKUP) {
					if ($order->priceFull < $pickupMinAmount) {
						Logs::add(sprintf('Checker CRON clientstatus_month. Skip min amount. OrderId: %s, PriceFull: %s, MinAmount: %s', $order->id, $order->priceFull, $pickupMinAmount), 'checker.clientstatus_month.cron');
						continue;
					}
				}
				$clientId = $order->clientId;
				if (!isset($clientsOrders[$clientId]))
					$clientsOrders[$clientId] = array();
				$clientsOrders[$clientId][] = $order;
			}
			$clientranks = new ClientranksController($db, 'clientranks');
			$arr = array();
			foreach ($clientsOrders as $key => $value) {
				$rank = ordersRankGet(sizeof($value), $ranktypes);
				if ($rank === null) continue;
				$c = $clientranks->check($key);
				if ($c === null || $rank->count > $c->rankType) {
					$clientRank = common::classCreate('clientRanks');
					$clientRank->clientId = $key;
					$clientRank->orders = sizeof($value);
					$clientRank->rank = $rank;
					array_push($arr, $clientRank);
				}
			}
			$clients = new ClientsController($db, 'clients');
			$pushes = new PushesController();
			foreach ($arr as $item) {
				$clientrankInfo = new clientrankInfo();
				$clientrankInfo->status = CommonStatusEnum::IN_ACTIVE;
				$clientranks->update(baseInfo::create($clientrankInfo, array(baseConditionInfo::create('clientId', $item->clientId))));
				$clientrankInfo->clientId = $item->clientId;
				$clientrankInfo->rankType = $item->rank->id;
				$clientrankInfo->status = CommonStatusEnum::ACTIVE;
				$clientranks->add(baseInfo::create($clientrankInfo));
				$clientInfo = new clientInfo();
				$clientInfo->rankType = $item->rank->id;
				$clients->update(baseInfo::create($clientInfo, array(baseConditionInfo::create('id', $item->clientId))));
				pushSend('У вас новый статус', sprintf('Поздравляем! Вы получили статус %s!', $item->rank->name), $item->clientId, $pushes);
			}
			break;

		default:
			echo '{"error":{"message":"Type of check ' . $type . ' is not found"}';
			break;
	}
}
catch (Exception $ex) {
	Logs::add($ex, 'exception.checker.cron');
	header('HTTP/1.0 500 Internal Server Error');
}

// db close
$eo->db = null;


// private functions

function declineDays($daysout) {
	$mod10 = $daysout % 10;
	$mod100 = $daysout % 100;
	if ($mod10 === 1 && $mod100 !== 11) return $daysout . ' день';
	elseif (($mod10 >= 2 && $mod10 <= 4) && ($mod100 < 10 || $mod100 >= 20)) return $daysout . ' дня';
	else return $daysout . ' дней';
}

function ordersRankGet($orders, $ranks) {
	$rank = null;
	foreach ($ranks as $r) {
		if ($orders >= $r->count)
			$rank = $r;
	}
	return $rank;
}

function pushSend($title, $text, $value, $pushes) {
	$pushInfo = array(
		'title'		=> $title,
		'subtitle'	=> '',
		'text'		=> $text,
		'tag'		=> 'client_id',
		'value'		=> $value,
		'data'		=> null,
		'target'	=> PushTargetEnum::CLIENT
	);
	$pushes->add($pushInfo);
}