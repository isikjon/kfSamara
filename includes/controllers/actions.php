<?php

	$path = isset($eo->uri->path[1]) ? $eo->uri->path[1] : null;

	require_once __ENGINE	. 'clientranktypes.php';
	require_once __ENGINE	. 'lotteries.php';
	require_once __ENGINE	. 'lotteryclients.php';
	require_once __ENGINE	. 'settings.php';

	require_once __ENUMS	. 'commonstatus.php';
	require_once __ENUMS	. 'clientbalancetype.php';
	require_once __ENUMS	. 'orderratingtype.php';
	require_once __ENUMS	. 'transactionpaymentsource.php';

	$clientId = (int)cookies::get('user_id');
	$paymentSourceType = TransactionPaymentSourceEnum::UNKNOWN;

	$clientInfo = $clients->get(array('conditions' => array(array('k' => 'id', 'v' => $clientId))));
	if (sizeof($clientInfo) === 0) throw new AuthException(sprintf('User not found. ID: %s', $clientId));
	$clientInfo = $clientInfo[0];

	$settings = new SettingsController($eo->db, 'settings');
	$setInfo = $settings->byCodeGet('system-payment-type');
	if ($setInfo) {
		$val = (int)$setInfo->value;
		switch ($val) {
			case 0: $paymentSourceType = TransactionPaymentSourceEnum::SBERBANK; break;
			case 1: $paymentSourceType = TransactionPaymentSourceEnum::CLOUDPAYMENTS; break;
			case 2: $paymentSourceType = TransactionPaymentSourceEnum::TINKOFF; break;
			default: $paymentSourceType = TransactionPaymentSourceEnum::TINKOFF; break;
		}
	}

	switch($path) {
		default:
			throw new NotFoundException(sprintf('Page %s not found', $path));
			break;
		case 'status':
			$clientRankTypes = new ClientranktypesController($eo->db, 'clientranktypes');
			$rankTypesAll = $clientRankTypes->get();
			break;
		case 'prize':
			$clientRankTypes = new ClientranktypesController($eo->db, 'clientranktypes');
			$rankTypesAll = $clientRankTypes->get();
			$lotteries = new LotteriesController($eo->db, 'lotteries');
			$res = $lotteries->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE))));
			$lotteryClients = new LotteryclientsController($eo->db, 'lotteryclients');
			for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
				$res[$i]->tickets = $lotteryClients->byClientIdGet(array('clientId' => $clientInfo->id, 'lotteryId' => $res[$i]->id));
				$res[$i]->users = $lotteryClients->byLotteryIdGet($res[$i]->id);
			}
			$lotteriesAll = $res;
			break;
	}

?>