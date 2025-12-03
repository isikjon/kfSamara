<?php

	require_once __ENGINE		. 'areas.php';
	require_once __ENGINE		. 'dayshifts.php';
	require_once __ENGINE		. 'pushes.php';
	require_once __ENGINE		. 'orderprints.php';
	require_once __ENGINE		. 'orders.php';
	require_once __ENGINE		. 'settings.php';
	require_once __ENGINE		. 'tg.php';

	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'orderstatus.php';


	$id = isset($_GET['orderId']) ? (int)$_GET['orderId'] : 0;
	if ($id === 0) {
		Logs::add('Order ID not set', 'ext.saybot.saybot_api_order_confirm');
		throw new NotFoundException('Order not found');
	}

	Logs::add($_GET, 'ext.saybot.saybot_api_order_confirm');
	Logs::add($postData, 'ext.saybot.saybot_api_create_order');

	$surrender = isset($postData['surrender']) ? $postData['surrender'] : null;

	$orders = new OrdersController($eo->db, 'orders');
	$orderInfo = $orders->byIdGet($id);
	if (is_null($orderInfo)) {
		Logs::add(sprintf('Order not found. ID: %s', $id), 'ext.saybot.saybot_api_order_confirm');
		throw new NotFoundException('Order not found');
	}
	if ($orderInfo->status !== OrderStatusEnum::ROBOT_PREPARE) {
		Logs::add(sprintf('Order status is not ROBOT_PREPARE. ID: %s, Status: %s', $id, $orderInfo->status), 'ext.saybot.saybot_api_order_confirm');
		throw new Exception('Order wrong status');
	}

	$info = new orderInfo();
	$areas = new AreasController($eo->db, 'areas');
	$d = array('latitude' => $orderInfo->latitude, 'longitude' => $orderInfo->longitude);
	$activearea = $areas->byAreaGet($d);
	$res_area = $areas->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE)),'orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC))));
	$activearea = $activearea ? $activearea : $res_area[0];
	$info->areaId = $activearea->id;
	$dayshifts = new DayshiftsController($eo->db, 'dayshifts');
	$ds = $dayshifts->get(array('conditions' => array(array('k' => 'areaId', 'v' => $activearea->id), array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE))));
	$info->dayShiftId = $ds[0]->id;
	if ($surrender) $info->surrender = $surrender;
	$orders->update(array('data' => (array)$info, 'conditions' => array(array('k' => 'id', 'v' => $id))));

	$status = nextStatusGet($eo);
	$status = $status ? $status : OrderStatusEnum::USER_ADDED;

	$orders->statusUpdate(array('id' => $id, 'status' => $status));

	// send message to Telegram
	$tg = new TgController();
	$res_tg = $tg->send($orderInfo, false);
	Logs::add($res_tg, 'ext.saybot.saybot_api_order_confirm.tg');

	$printInfo = orderprintInfo::create(0, $info->areaId, $info->dayShiftId, $id, CommonStatusEnum::ACTIVE);
	$orderprints = new OrderPrintsController($eo->db, 'orderprints');
	$orderprints->add(baseInfo::create($printInfo));

	pushCook($orderInfo->clientId);

	$output = array('code' => 0, 'id' => $id, 'status' => $status);

	Logs::add($output, 'ext.saybot.saybot_api_order_confirm.success');


	// private functions
	function nextStatusGet($eo) {
		if (!noDispatcherWork($eo)) return null;
		$settings = new SettingsController($eo->db, 'settings');
		$s = $settings->byCodeGet('no-dispatcher');
		$isNoDispatcher = $s->value === '1';
		$s = $settings->byCodeGet('no-cook');
		$isNoCook = $s->value === '1';
		$s = $settings->byCodeGet('no-collector');
		$isNoCollector = $s->value === '1';
		$s = $settings->byCodeGet('no-logist');
		$isNoLogist = $s->value === '1';
		if ($isNoDispatcher) {
			$status = OrderStatusEnum::COOK_WAIT;
			if ($isNoCook) {
				$status = OrderStatusEnum::COLLECTOR_WAIT;
				if ($isNoCollector) {
					$status = OrderStatusEnum::LOGIST_WAIT;
					if ($isNoLogist) $status = OrderStatusEnum::COURIER_WAIT;
				}
			}
			return $status;
		}
		return null;
	}
	function noDispatcherWork($eo) {
		$settings = new SettingsController($eo->db, 'settings');
		$s = $settings->byCodeGet('no-dispatcher-stop');
		date_default_timezone_set('Europe/Samara');
		$stop = new DateTime($s->value);
		$now = new DateTime();
		return $stop > $now;
	}
	function pushCook($clientId) {
		$pushes = new PushesController();
		$pushes->cook($clientId);
	}

?>