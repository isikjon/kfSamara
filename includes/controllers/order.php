<?php

	date_default_timezone_set('Europe/Samara');
	list($begin, $end) = explode(',', settingGet('work-time', $settingsAll));

	$now = new DateTime();
	$begin = new DateTime($begin);
	$end = new DateTime($end);
	if (!($now >= $begin && $now <= $end)) {
		header('Location: /orderout');
		exit;
	}

	require_once __ENGINE	. 'areas.php';
	require_once __ENGINE	. 'clientcards.php';
	require_once __ENGINE	. 'clientranktypes.php';
	require_once __ENGINE	. 'clientranks.php';
	require_once __ENGINE	. 'fortunewheelclients.php';
	require_once __ENGINE	. 'products.php';

	require_once __ENUMS	. 'commonstatus.php';
	require_once __ENUMS	. 'transactionpaymentsource.php';
	
	$clientId = (int)cookies::get('user_id');

	$rankTypeInfoJSON = null;
	$rankTypeInfo = null;

	$freeproducts = [];
	$bonusIsDeliveryFree = false;
	$cardInfo = null;
	$paymentSourceType = TransactionPaymentSourceEnum::UNKNOWN;

	$isNoDispatcher = false;

	$systemPaymentType = (int)settingGet('system-payment-type', $settingsAll);
	switch ($systemPaymentType) {
		case 0: $paymentSourceType = TransactionPaymentSourceEnum::SBERBANK; break;
		case 1: $paymentSourceType = TransactionPaymentSourceEnum::CLOUDPAYMENTS; break;
		case 2: $paymentSourceType = TransactionPaymentSourceEnum::TINKOFF; break;
		default: $paymentSourceType = TransactionPaymentSourceEnum::TINKOFF; break;
	}

	$isNoDispatcher = settingGet('no-dispatcher', $settingsAll) === '1';
	$isOderOnDateAllow = settingGet('orders-on-date', $settingsAll) === '1';

	$areas = new AreasController($eo->db, 'areas');
	$areasList = $areas->get(['conditions' => [['k' => 'status', 'v' => CommonStatusEnum::ACTIVE]]]);
	$areasListJSON = json_encode($areasList);

	if ($clientId) {
		$clientInfo = $clients->get(array('conditions' => array(array('k' => 'id', 'v' => $clientId))));
		if (sizeof($clientInfo)) {
			$clientInfo = $clientInfo[0];
			$clientranks = new ClientranksController($eo->db, 'clientranks');
			$clientranktypes = new ClientranktypesController($eo->db, 'clientranktypes');
			$clientRankInfo = $clientranks->check($clientId);
			if ($clientRankInfo) {
				$rankTypeInfo = $clientranktypes->get(['conditions' => [['k' => 'id', 'v' => $clientRankInfo->rankType]]]);
				if (sizeof($rankTypeInfo)) {
					$rankTypeInfo = $rankTypeInfo[0];
					$rankTypeInfoJSON = json_encode($rankTypeInfo);
				}
			}

			$fortunewheelclients = new FortunewheelclientsController($eo->db, 'fortunewheelclients');
			$bonuses = $fortunewheelclients->bonusesGet($clientId);
			$products = new ProductsController($eo->db, 'products');
			$productsZero = $products->get(['conditions' => [['k' => 'status', 'v' => CommonStatusEnum::ACTIVE], ['k' => 'price', 'v' => 0]]]);
			if ($bonuses && $productsZero) {
				foreach ($bonuses as $b) {
					$p = productZeroGet($productsZero, $b->productId);
					if ($p) {
						$p->quantity = 1;
						$p->name = $b->productName;
						array_push($freeproducts, $p);
					}
				}
			}
			if ($bonuses) {
				foreach ($bonuses as $b) {
					if ($b->freeDelivery) {
						$bonusIsDeliveryFree = true;
						break;
					}
				}
			}

			if ($paymentSourceType === TransactionPaymentSourceEnum::CLOUDPAYMENTS) {
				$clientcards = new ClientcardsController($eo->db, 'clientcards');
				$cardInfo = $clientcards->infoGet($clientId);
			}
		}
	}
	$freeproductsJSON = json_encode($freeproducts);

	// private

	function productZeroGet($products, $id) {
		foreach ($products as $p) {
			if ($p->id === $id) return $p;
		}
		return null;
	}

?>