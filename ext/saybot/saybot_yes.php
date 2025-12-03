<?php

	require_once __ENGINE		. 'events.php';
	require_once __ENGINE		. 'orderprints.php';
	require_once __ENGINE		. 'orders.php';
	require_once __ENGINE		. 'orderstatuses.php';
	require_once __ENGINE		. 'pushes.php';
	require_once __ENGINE		. 'settings.php';

	require_once __ENUMS		. 'eventtype.php';
	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'orderstatus.php';


	$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
	if ($orderId === 0) {
		Logs::add('OrderId not set', 'ext.saybot.yes');
		exit;
	}

	Logs::add($_GET, 'ext.saybot.yes');

	$orders = new OrdersController($eo->db, 'orders');
	$orderInfo = $orders->byIdGet($orderId);
	if (is_null($orderInfo)) {
	 	Logs::add(sprintf('Order not found. ID: %s', $orderId), 'ext.saybot.yes');
	 	echo 'ERROR. ORDER NOT FOUND';
	 	exit;
	}

	if ($orderInfo->status !== OrderStatusEnum::WAITING_USER_ADDED && $orderInfo->status !== OrderStatusEnum::WAITING_USER_PAID) {
		Logs::add(sprintf('Order status is not WAITING_USER_ADDED / WAITING_USER_PAID. ID: %s, Status: %s', $orderId, $orderInfo->status), 'ext.saybot.yes');
	 	echo 'ERROR. WRONG ORDER STATUS';
	 	exit;
	}

	$info = new orderInfo();
	$info->status = nextStatusGet($eo->db);
	$orders->update(baseInfo::create($info, array(baseConditionInfo::create('id', $orderId))));

	$orderstatuses = new OrderstatusesController($eo->db, 'orderstatuses');
	$info = orderstatuInfo::create(0, $orderInfo->id, null, 'SayBot', 'Смена статуса роботом YES', $info->status);
	$res = $orderstatuses->add(baseInfo::create($info));
	$events = new EventsController($eo->db, 'events');
	$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res['id'], 'dataNew' => json_encode($info))));

	Logs::add(sprintf('Order status update. ID: %s, Status: %s', $orderId, $info->status), 'ext.saybot.yes');

	$printInfo = orderprintInfo::create(0, $orderInfo->areaId, $orderInfo->dayShiftId, $orderId, CommonStatusEnum::ACTIVE);
	$orderprints = new OrderPrintsController($eo->db, 'orderprints');
	$orderprints->add(baseInfo::create($printInfo));

	pushCook($orderInfo->clientId);

    $token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiMmViN2YxMDE0YmFjNzNiZmMyMzM1MGMwN2IyOTQ3M2ZjNTM2NzQzZTVmNjI5NGM1NWFjYWI5ZGYyMjNmZTFkODI1NjllODYyZjJkZmRiZGIiLCJpYXQiOjE3MzkxNzY2MzYuNzk0NzU1LCJuYmYiOjE3MzkxNzY2MzYuNzk0NzU2LCJleHAiOjE3NzA3MTI2MzYuNzg5ODg4LCJzdWIiOiIxIiwic2NvcGVzIjpbXX0.oZ2spyPW7JoIpGDRq3LSjLbjY2djWsRD4-Oax4eYmDsmo8tqqOI6bvNV-XIOA6ZJBRcUsB9Pr4FYcMtra8tKg_G-ePFUejMmm6__TeiJxP8VXJEKWy_jM1ESam9xIAGsg_pwL0GBFTDD3w8sm7yrw_n3_2UQJwDEIeonsabDPnYvBZIKSVNFqZjP4LZ5egXjqIrza6Xfwfu1tN1ARN4TpHBz0Ej0Xkwi8539QkDIqUB1PmXllUOEQljDuLzFvlYsYizmoCaie-YnBpAyjQFFCWn2lq1mLgzHuNdjIVK1ou_xb7q-lDk2a264WYSYkIakDd3s_0Lq2Agi7RyQEwFkHjdY2SZGRvr9IjXPSyvgfz7utA14d9xZPk8hf0YRYvP7I2MFX6eIOrNFMvNbfFFgAMVRgjxHi34F9bsm0D7VnWhwdck2p0XHMY4_pHldKVtXTUKe313EOVPc8z6qPnY9Jw1OKPXEvlNUqsI-bnFe1rtXLYC_sfWLXTk-oYsXHAvNBMEDFFC-RhUQyRo_paP_aekyGw6oM4eHSdEetmESr_-Isuxs3UfFKnc2QepDMRonOTP3qw-_jTvBnktMDYr85sp3ChVqH4PbulfNqRoeVquoTR1x2qGGISP3tyqNr-4EIzUaUHHtRsiCpUcITQKA9pcJRq0maiVv3z1wKuAStEA";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.kfdostavka.ru/apiExt/sayBot/order-confirmation");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Accept: application/json',
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_TIMEOUT_MS, 4000);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'orderId' => $orderId,
        'action' => "confirm",
    ]));

    $response = curl_exec($ch);
    curl_close($ch);
	echo 'OK';


	// functions

	function nextStatusGet($db) {
		$settings = new SettingsController($db, 'settings');
		$s = $settings->byCodeGet('no-cook');
		$isNoCook = $s->value === '1';
		$s = $settings->byCodeGet('no-collector');
		$isNoCollector = $s->value === '1';
		$s = $settings->byCodeGet('no-logist');
		$isNoLogist = $s->value === '1';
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

	function pushCook($clientId) {
		$pushes = new PushesController();
		$pushes->cook($clientId);
	}

?>