<?php

	function decline_days($daysout) {
		$mod10 = $daysout % 10;
		$mod100 = $daysout % 100;
		if ($mod10 === 1 && $mod100 !== 11) return $daysout . ' день';
		elseif (($mod10 >= 2 && $mod10 <= 4) && ($mod100 < 10 || $mod100 >= 20)) return $daysout . ' дня';
		else return $daysout . ' дней';
	}

	$path = isset($eo->uri->path[1]) ? $eo->uri->path[1] : null;
	if ($path === 'logout') {
		cookies::delete('user_id');
		helper::redirect();
		exit;
	}

	require_once __ENGINE	. 'clientpromocodes.php';
	require_once __ENGINE	. 'clientranktypes.php';
	require_once __ENGINE	. 'clientranks.php';
	require_once __ENGINE	. 'orders.php';

	require_once __ENUMS	. 'commonstatus.php';
	require_once __ENUMS	. 'clientbalancetype.php';
	require_once __ENUMS	. 'orderratingtype.php';

	$clientInfo = $clients->get(array('conditions' => array(array('k' => 'id', 'v' => $clientId))));
	if (sizeof($clientInfo) === 0) throw new AuthException(sprintf('User not found. ID: %s', $clientId));
	$clientInfo = $clientInfo[0];

	$clientRank = new ClientranksController($eo->db, 'clientranks');
	$clientRankTypes = new ClientranktypesController($eo->db, 'clientranktypes');
	$rank = null;
	$rankData = $clientRank->check($clientId);
	if ($rankData !== null) {
		$res = $clientRankTypes->get(['conditions' => [['k' => 'id', 'v' => $rankData->rankType]]]);
		if (count($res)) {
			$rank = $res[0]->name;
			$daysout = decline_days(floor(($rankData->dateCreate + 2592000 - time()) / 86400));
		}
	}

	if (isset($rankData) && isset($rankData->rankType))
		$rankType = $rankData->rankType;

	switch($path) {
		default:
			throw new NotFoundException(sprintf('Page %s not found', $path));
		case '':
			break;
		case 'balance':
			$clientbalances = new ClientBalancesController($eo->db, 'clientbalances');
			$transactions = $clientbalances->get(['conditions' => [['k' => 'clientId', 'v' => $clientId],['k' => 'status', 'v' => CommonStatusEnum::ACTIVE]], 'orders' => [['k' => 'dateCreate', 'isd' => 1]]]);
			$clients = new ClientsController($eo->db, 'clients');
			$bonuses = $clients->get(['conditions' => [['k' => 'id', 'v' => $clientId]]])[0]->balance ?? 0;
			break;
		case 'orders':
			$orders = new OrdersController($eo->db, 'orders');
			$date = strtotime('-3 month', time());
			$all = $orders->get(array('conditions' => array(array('k' => 'clientId', 'v' => $clientId),array('k' => 'dateCreate', 'v' => $date, 'op' => BaseConditionOperationTypeEnum::MORE)), 'orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC))));
			$statuses = array(
				OrderStatusEnum::USER_PAID,
				OrderStatusEnum::OPERATOR_WAIT,
				OrderStatusEnum::COOK_WAIT,
				OrderStatusEnum::COOK_ACCEPTED,
				OrderStatusEnum::COOK_DONE,
				OrderStatusEnum::COLLECTOR_WAIT,
				OrderStatusEnum::COLLECTOR_ACCEPTED,
				OrderStatusEnum::COLLECTOR_DONE,
				OrderStatusEnum::LOGIST_WAIT,
				OrderStatusEnum::LOGIST_ACCEPTED,
				OrderStatusEnum::LOGIST_DONE,
				OrderStatusEnum::COURIER_WAIT,
				OrderStatusEnum::COURIER_ACCEPTED,
				OrderStatusEnum::COURIER_IN_ROUTE,
				OrderStatusEnum::COURIER_DONE,
				OrderStatusEnum::REFUND,
				OrderStatusEnum::FINISH,
				OrderStatusEnum::ARCHIVE,
				OrderStatusEnum::WAITING_USER_PAID
			);
			$ordersAll = array();
			foreach ($all as $o) {
				if (in_array($o->status, $statuses)) {
					if ($o->status === OrderStatusEnum::ARCHIVE) $o->status = OrderStatusEnum::FINISH;
					if ($o->status === OrderStatusEnum::COURIER_DONE) $o->status = OrderStatusEnum::FINISH;
					array_push($ordersAll, $o);
				}
			}
			$productsAll = $products->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE),array('k' => 'siteHide', 'v' => CommonStatusEnum::IN_ACTIVE)),'orders' => array(array('k' => 'sortOrder', 'isd' => BaseOrderTypeEnum::DESC))));
			$productsListJSON = json_encode($productsAll);
			break;
		case 'user':
			break;
		case 'addresses':
			$clientAddressesAllFixed = array();
			foreach ($clientAddressesAll as $adr) {
				$address = array_filter($clientAddressesAllFixed, function($a) use ($adr) {
					return mb_strtolower($a->address) === mb_strtolower($adr->address);
				});
				if (sizeof($address) === 0) array_push($clientAddressesAllFixed, $adr);
			}
			break;
		case 'promocodes':
			$promocodes = new ClientpromocodesController($eo->db, 'clientpromocodes');
			$codes = $promocodes->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE),array('k' => 'clientId', 'v' => $clientId))));
			$promoCodesAll = array();
			foreach ($codes as $c) {
				if ($c->dateTill === 0 || $c->dateTill > time()) array_push($promoCodesAll, $c);
			}
			break;
	}

?>