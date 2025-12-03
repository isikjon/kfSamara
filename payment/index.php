<?

// paths
define('__SITE_PATH',	realpath(dirname(__FILE__)) . '/../');

define('__CONFIG',		__SITE_PATH . 'config/');
define('__HELPERS',		__SITE_PATH . 'includes/helpers/');
define('__ENGINE',		__SITE_PATH . 'includes/engine/');
define('__DAL',			__SITE_PATH . 'includes/dal/');
define('__ENTITIES',	__SITE_PATH . 'includes/entities/');
define('__ENUMS',		__SITE_PATH . 'includes/enums/');

define('__LOGS',		__SITE_PATH . '/logs/');

include_once __CONFIG . 'config.php';
include_once __CONFIG . 'config.access.php';
include_once __CONFIG . 'config.db.php';

// include classes
require_once __HELPERS . 'eo.php';
require_once __HELPERS . 'common.php';
require_once __HELPERS . 'helper.php';
require_once __HELPERS . 'database.php';
require_once __HELPERS . 'exceptions.php';
require_once __HELPERS . 'logs.php';

// main class
$eo = new eo();

// database
$db_cfg = $DB[DB_ENVIRONMENT];
$database = new database($db_cfg['host'], $db_cfg['database'], $db_cfg['username'], $db_cfg['password']);

// prepare
$login 					= __SBER_USERNAME;
$password				= __SBER_PASSWORD;
$url_sber				= __SBER_URL;
$url_sber_success		= __SBER_SUCCESS_URL;
$url_sber_fail			= __SBER_FAIL_URL;
$terminalId				= __TINKOFF_TERMINAL_ID;
$url_tinkoff			= __TINKOFF_URL;
$url_tinkoff_success	= __TINKOFF_SUCCESS_URL;
$url_tinkoff_fail		= __TINKOFF_FAIL_URL;
$url_site				= __SITE_URL;
$amount					= null;
$description			= null;
$targetId				= null;
$targetType				= null;
$phone					= null;

// data
$id = (int)$_GET['id'];
$type = isset($_GET['type']) ? $_GET['type'] : null;
$clientId = isset($_GET['clientId']) ? (int)$_GET['clientId'] : null;

$orderId = 0;
$paymentSource = 0;

// start
try {

	$eo->db = $database->getConnection();
	
	if ($id === 0) throw new Exception('Order number is zero');

	require_once __ENGINE	. 'clients.php';
	require_once __ENGINE	. 'clientbalances.php';
	require_once __ENGINE	. 'clientbalancetiers.php';
	require_once __ENGINE	. 'clientranktypes.php';
	require_once __ENGINE	. 'clientranks.php';
	require_once __ENGINE	. 'fortunewheelclients.php';
	require_once __ENGINE	. 'fortunewheelprices.php';
	require_once __ENGINE	. 'lotteries.php';
	require_once __ENGINE	. 'lotteryclients.php';
	require_once __ENGINE	. 'orders.php';
	require_once __ENGINE	. 'transactions.php';

	require_once __ENUMS	. 'clientbalancetype.php';
	require_once __ENUMS	. 'commonstatus.php';
	require_once __ENUMS	. 'fortunewheelstatus.php';
	require_once __ENUMS	. 'orderstatus.php';
	require_once __ENUMS	. 'transactiontargettype.php';
	require_once __ENUMS	. 'transactionstatus.php';
	require_once __ENUMS	. 'transactionpaymentsource.php';
	require_once __ENUMS	. 'transactionpaymenttype.php';


	$paymentSource = isset($_GET['source']) ? (int)$_GET['source'] : TransactionPaymentSourceEnum::UNKNOWN;

	$clients = new ClientsController($eo->db, 'clients');
	$clientInfo = $clients->byIdGet(array('id' => $clientId));

	if ($type === null) {
		$orders = new OrdersController($eo->db, 'orders');
		$orderInfo = $orders->byIdGet($id);
		if ($orderInfo === null) throw new Exception("Order not found. ID: $id");
		//if ($orderInfo->status !== OrderStatusEnum::USER_ADDED) throw new Exception("Wrong status. ID: $id, Status:$orderInfo->status");
		if (($orderInfo->dateCreate + 3600) < time()) throw new Exception("Order expire. ID: $id");
		$description = $url_site;
		$amount = $orderInfo->priceFull;
		$orderId = $id;
		$phone = $orderInfo->phone;
		// order pay only from Sberbank and Tinkoff. for CloudPayments use another method (pay-cloudpayments.php)
		if ($paymentSource === TransactionPaymentSourceEnum::CLOUDPAYMENTS) $paymentSource = TransactionPaymentSourceEnum::UNKNOWN;
	}
	if ($type === 'status') {
		$clientranktypes = new ClientranktypesController($eo->db, 'clientranktypes');
		$rankInfo = $clientranktypes->byIdGet($id);
		if ($rankInfo === null) throw new Exception("RankType not found. ID: $id");
		if ($clientInfo === null) throw new Exception("Client not found. ID: $clientId");
		$clientranks = new ClientRanksController($eo->db, 'clientranks');
		$res = $clientranks->add(baseInfo::create(clientrankInfo::create(0, $clientId, $id, CommonStatusEnum::IN_ACTIVE)));
		$orderId = (int)$res['id'];
		$targetId = $orderId;
		$targetType = TransactionTargetTypeEnum::STATUS;
		$description = $rankInfo->name;
		$amount = $rankInfo->price;
		$phone = $clientInfo->phone;
	}
	if ($type === 'fortunewheel') {
		$fortunewheelprices = new FortunewheelpricesController($eo->db, 'fortunewheelprices');
		$priceInfo = $fortunewheelprices->byIdGet($id);
		if ($priceInfo === null) throw new Exception("FortuneWheelPrice not found. ID: $id");
		if ($clientInfo === null) throw new Exception("Client not found. ID: $clientId");
		$fortunewheelclients = new FortunewheelclientsController($eo->db, 'fortunewheelclients');
		$fortunewheelclientInfo = new fortunewheelclientInfo();
		$fortunewheelclientInfo->id = 0;
		$fortunewheelclientInfo->clientId = $clientId;
		$fortunewheelclientInfo->clientName = $clientInfo->name;
		$fortunewheelclientInfo->phone = $clientInfo->phone;
		$fortunewheelclientInfo->price = $priceInfo->price;
		$fortunewheelclientInfo->status = FortuneWheelStatusEnum::IN_ACTIVE;
		$res = $fortunewheelclients->add(baseInfo::create($fortunewheelclientInfo));
		$orderId = (int)$res['id'];
		$targetId = $orderId;
		$targetType = TransactionTargetTypeEnum::FORTUNE_WHEEL;
		$description = 'Попытка вращения колеса';
		$amount = $priceInfo->price;
		$phone = $clientInfo->phone;
	}
	if ($type === 'lottery') {
		$lotteries = new LotteriesController($eo->db, 'lotteries');
		$lotteryInfo = $lotteries->byIdGet($id);
		if ($lotteryInfo === null) throw new Exception("Lottery not found. ID: $id");
		if ($clientInfo === null) throw new Exception("Client not found. ID: $clientId");
		$lotteryclients = new LotteryClientsController($eo->db, 'lotteryclients');
		$res = $lotteryclients->add(baseInfo::create(lotteryclientInfo::create(0, $id, $clientId, $clientInfo->name, $clientInfo->phone, 0, CommonStatusEnum::IN_ACTIVE)));
		$orderId = (int)$res['id'];
		$targetId = $orderId;
		$targetType = TransactionTargetTypeEnum::LOTTERY;
		$description = $lotteryInfo->name;
		$amount = $lotteryInfo->price;
		$phone = $clientInfo->phone;
	}
	if ($type === 'balance') {
		$clientbalancetiers = new ClientBalanceTiersController($eo->db, 'clientbalancetiers');
		$balanceInfo = $clientbalancetiers->byIdGet($id);
		if ($balanceInfo === null) throw new Exception("Client balance tier not found. ID: $id");
		if ($clientInfo === null) throw new Exception("Client not found. ID: $clientId");
		$clientbalances = new ClientBalancesController($eo->db, 'clientbalances');
		$res = $clientbalances->add(baseInfo::create(clientbalancInfo::create(0, $clientId, $balanceInfo->amount, ClientBalanceTypeEnum::TOPUP, 'Пополнение баланса', null, CommonStatusEnum::IN_ACTIVE)));
		$orderId = (int)$res['id'];
		$targetId = $orderId;
		$targetType = TransactionTargetTypeEnum::BALANCE;
		$description = 'Пополнение баланса счета';
		$amount = $balanceInfo->amount;
		$phone = $clientInfo->phone;
	}

	Logs::add("OrderID: $orderId, Type: $type", 'payment-start');
	Logs::add("Amount: $amount", 'payment-start');

	if ($paymentSource === TransactionPaymentSourceEnum::UNKNOWN || $paymentSource === TransactionPaymentSourceEnum::SBERBANK) {
		$vars = array(
			'userName'		=> $login,
			'password'		=> $password,
			'orderNumber'	=> is_null($type) ? $orderId : sprintf('%s-%s', $type, $orderId),
			'amount'		=> $amount * 100,
			'returnUrl'		=> $url_sber_success,
			'failUrl'		=> $url_sber_fail,
			'currency'		=> 643,
			'language'		=> 'ru',
			'description'	=> descriptionGet($orderId, $type, $description)
		);
		Logs::add($vars, 'payment-start-to-sber');
	
		$ch = curl_init($url_sber . http_build_query($vars));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		$res = curl_exec($ch);
		curl_close($ch);
		$res = json_decode($res, JSON_OBJECT_AS_ARRAY);

		Logs::add($res, 'payment-start-sber');

		if (empty($res['orderId'])) {
			Logs::add('Payment fail', 'payment-start-sber');
			header('Location: ' . $url_sber_fail, true);
		} else {
			$transactions = new TransactionsController($eo->db, 'transactions');
			$tranInfo = new transactionInfo();
			$tranInfo->externalId = $res['orderId'];
			if ($type === null) $transactions->update(baseInfo::create($tranInfo, array(baseConditionInfo::create('orderId', $orderId))));
			else {
				$tranInfo->clientId = $clientId;
				$tranInfo->amount = $amount;
				$tranInfo->description = descriptionGet($orderId, $type, $description);
				$tranInfo->paymentType = TransactionPaymentTypeEnum::ONLINE;
				$tranInfo->targetType = $targetType;
				$tranInfo->targetId = $targetId;
				$tranInfo->status = TransactionStatusEnum::ADD;
				$tranInfo->source = $paymentSource;
				$transactions->add(baseInfo::create($tranInfo));
			}
			header('Location: ' . $res['formUrl'], true);
		}
		exit;
	}

	if ($paymentSource === TransactionPaymentSourceEnum::TINKOFF) {
		date_default_timezone_set('Europe/Moscow');
		$vars = array(
			'TerminalKey'		=> $terminalId,
			'OrderId'			=> $orderId,
			'Amount'			=> $amount * 100,
			'Description'		=> descriptionGet($orderId, $type, $description),
			'RedirectDueDate'	=> date('c', strtotime("+20 minutes", time())),
			'Language'			=> 'ru'
		);
		if ($phone) {
			$vars['Recurrent'] = 'Y';
			$vars['CustomerKey'] = $phone;
		}
		Logs::add($vars, 'payment-start-to-tinkoff');
	
		$ch = curl_init();
		curl_setopt_array($ch, array(
			CURLOPT_URL => $url_tinkoff . 'Init',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => json_encode($vars),
			CURLOPT_HTTPHEADER => array('Content-Type: application/json')
		));
		$response = curl_exec($ch);
		curl_close($ch);
		Logs::add($res, 'payment-start-tinkoff');
	
		$res = json_decode($response, JSON_OBJECT_AS_ARRAY);
		if ($res['Success'] === true) {
			$transactions = new TransactionsController($eo->db, 'transactions');
			$tranInfo = new transactionInfo();
			$tranInfo->externalId = $res['PaymentId'];
			if ($type === null) $transactions->update(baseInfo::create($tranInfo, array(baseConditionInfo::create('orderId', $orderId))));
			else {
				$tranInfo->terminalId = $terminalId;
				$tranInfo->clientId = $clientId;
				$tranInfo->amount = $amount;
				$tranInfo->description = descriptionGet($orderId, $type, $description);
				$tranInfo->paymentType = TransactionPaymentTypeEnum::ONLINE;
				$tranInfo->targetType = $targetType;
				$tranInfo->targetId = $targetId;
				$tranInfo->status = TransactionStatusEnum::ADD;
				$tranInfo->source = $paymentSource;
				$transactions->add(baseInfo::create($tranInfo));
			}
			header('Location: ' . $res['PaymentURL'], true);
			exit;
		} else {
			Logs::add('Payment fail', 'payment-start-tinkoff');
			header('Location: ' . $url_tinkoff_fail, true);
		}
		exit;
	}

	if ($paymentSource === TransactionPaymentSourceEnum::CLOUDPAYMENTS) {
		$transactions = new TransactionsController($eo->db, 'transactions');
		$tranInfo = transactionInfo::create(0, $clientId, null, $amount, descriptionGet($orderId, $type, $description), TransactionPaymentTypeEnum::ONLINE, $targetType, $targetId, null, $paymentSource, null, TransactionStatusEnum::ADD);
		$transactions->add(baseInfo::create($tranInfo));
	}

}
catch(Exception $ex) {
	Logs::add($ex, 'payment/index.php');
	header('Location: /payment/fail');
	exit;
}

// db close
$eo->db = null;


// private functions

function descriptionGet($orderId, $type, $description) {
	switch ($type) {
		case 'fortunewheel':
			return 'Оплата "Колесо фортуны"';
		case 'status':
			return sprintf('Оплата статуса "%s"', $description);
		case 'lottery':
			return sprintf('Оплата розыгрыша "%s"', $description);
		case 'balance':
			return $description;
		default: return sprintf('Оплата заказа %s на %s', $orderId, $description);
	}
}

?>

<?php if ($paymentSource === TransactionPaymentSourceEnum::CLOUDPAYMENTS) { ?>

	<script src="https://widget.cloudpayments.ru/bundles/cloudpayments.js"></script>
	<script>
		function ready(fn) {
			if (document.readyState === 'complete' || document.readyState === 'interactive') setTimeout(fn, 1);
			else document.addEventListener('DOMContentLoaded', fn);
		}
		ready(function() {
			var pay = function () {
				var widget = new cp.CloudPayments();
				widget.pay('charge', {
						publicId:'<?=  __CP_PUBLIC_ID ?>',
						description:'<?= descriptionGet($orderId, $type, $description) ?>',
						amount:<?= $amount ?>,
						currency:'RUB',
						accountId:'<?= $phone ?>',
						invoiceId:<?= $orderId ?>,
						data: {type:'<?= $type ?>'},
						email:'',
						skin:'mini',
						autoClose:10
					},
					{
						onSuccess: function (options) {
							console.log('onSuccess', options);
							location.href = '/payment/success';
						},
						onFail: function (reason, options) {
							console.log('onFail', reason, options);
							location.href = '/payment/fail';
						},
						onComplete: function (paymentResult, options) {
							console.log('onComplete', paymentResult, options);
						}
					}
				);
			};
			pay();
		});
	</script>

<?php } ?>