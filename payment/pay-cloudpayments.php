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

// data
$orderId =  (int)$_GET['id'];

// start
try {

	$eo->db = $database->getConnection();
	
	if ($orderId === 0) throw new Exception('Order number is zero');

	require_once __ENGINE	. 'orders.php';
	require_once __ENUMS	. 'orderpaymenttype.php';


	$orders = new OrdersController($eo->db, 'orders');
	$orderInfo = $orders->byIdGet($orderId);
	if ($orderInfo === null) throw new Exception("Order not found. ID: $orderId");
	if (($orderInfo->dateCreate + 3600) < time()) throw new Exception("Order expire. ID: $orderId");

	if ($orderInfo->paymentType === OrderPaymentTypeEnum::CASH) {
		dbClose($eo);
		header('Location: /payment/done');
		exit;
	}

}
catch(Exception $ex) {
	Logs::add($ex, 'payment/pay-cloudpayments.php');
	dbClose($eo);
	header('Location: /payment/fail');
	exit;
}

// private functions

function dbClose($eo) {
	$eo->db = null;
}

?>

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
					description:'Оплата заказа <?= $orderInfo->id ?> на kfsamara.ru',
					amount:<?= $orderInfo->priceFull ?>,
					currency:'RUB',
					accountId:'<?= $orderInfo->phone ?>',
					invoiceId:<?= $orderInfo->id ?>,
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