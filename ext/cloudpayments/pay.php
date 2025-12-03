<?php

	// $data = [
	// 	"AccountId"=>           "79111111111",
	// 	"Amount"=>              "1.00",
	// 	"TransactionId"=>       "1833983663",
	// 	"InvoiceId"=>           "505047",
	// 	"Status"=>              "Completed",
	// 	"CardFirstSix"=>        "510621",
	// 	"CardLastFour"=>        "2586",
	// 	"CardType"=>            "MasterCard",
	// 	"CardExpDate"=>         "06/22",
	// 	"Issuer"=>              "YooMoney, NBCO LLC",
	// 	"Description"=>         "Оплата заказа 505046 на kfsamara.ru",
	// 	"AuthCode"=>            "316427",
	// 	"Token"=>               "tk_6f6f3410961f372b4279306782537",
	// 	//"Data"=>				"{\"type\":\"status\"}"
	// ];

	require_once __ENGINE		. 'areas.php';
	require_once __ENGINE		. 'dayshifts.php';
	require_once __ENGINE		. 'events.php';
	require_once __ENGINE		. 'clientcards.php';
	require_once __ENGINE		. 'clientbalances.php';
	require_once __ENGINE		. 'clients.php';
	require_once __ENGINE		. 'clientranktypes.php';
	require_once __ENGINE		. 'clientranks.php';
	require_once __ENGINE		. 'fortunewheelclients.php';
	require_once __ENGINE		. 'lotteries.php';
	require_once __ENGINE		. 'lotteryclients.php';
	require_once __ENGINE		. 'orderitems.php';
	require_once __ENGINE		. 'orderprints.php';
	require_once __ENGINE		. 'orders.php';
	require_once __ENGINE		. 'orderstatuses.php';
	require_once __ENGINE		. 'pushes.php';
	require_once __ENGINE		. 'saybot.php';
	require_once __ENGINE		. 'settings.php';
	require_once __ENGINE		. 'tg.php';
	require_once __ENGINE		. 'transactions.php';

	require_once __ENUMS		. 'clientbalancetype.php';
	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'eventtype.php';
	require_once __ENUMS		. 'fortunewheelstatus.php';
	require_once __ENUMS		. 'orderpaymenttype.php';
	require_once __ENUMS		. 'orderpaid.php';
	include_once __ENUMS  		. 'orderstatus.php';
	require_once __ENUMS		. 'ordertransactionpaymenttype.php';
	require_once __ENUMS		. 'transactionstatus.php';
	require_once __ENUMS		. 'transactiontargettype.php';

	$data = $_POST;

	Logs::add($data, 'cloudpayments.pay');

	$orderId = isset($data['InvoiceId']) ? (int)$data['InvoiceId'] : 0;
	if ($orderId === 0) {
		Logs::add('OrderId not set', 'cloudpayments.pay');
		exit;
	}
	if (!isset($data['Status'])) {
		Logs::add(sprintf('Status not set in OrderId: %s', $orderId), 'cloudpayments.pay');
		exit;
	}
	if ($data['Status'] !== 'Completed') {
		Logs::add(sprintf('Status not Completed in OrderId: %s', $orderId), 'cloudpayments.pay');
		exit;
	}

	$t = isset($data['Data']) ? json_decode($data['Data']) : null;
	$type = null;
	if ($t !== null) {
		switch ($t->type) {
			case 'fortunewheel':
				$type = TransactionTargetTypeEnum::FORTUNE_WHEEL;
				break;
			case 'lottery':
				$type = TransactionTargetTypeEnum::LOTTERY;
				break;
			case 'balance':
				$type = TransactionTargetTypeEnum::BALANCE;
				break;
			case 'status':
				$type = TransactionTargetTypeEnum::STATUS;
				break;
			default:
				$type = null;
				break;
		}
	}
	if ($type === null) {
		if ($orderId < 499680) {
			Logs::add(sprintf('SKIP. OrderId less 499680 in OrderId: %s', $orderId), 'cloudpayments.pay');
			exit;
		}
	}

	$transactions = new TransactionsController($eo->db, 'transactions');
	$tranInfo = empty($type) ? $transactions->byOrderIdGet($orderId) : $transactions->byTargetIdGet($orderId, $type);
	if ($tranInfo) {
		if ($tranInfo->status === TransactionStatusEnum::ADD) {
			$info = new transactionInfo();
			$info->status = TransactionStatusEnum::FINISH;
			$info->externalId = $data['TransactionId'];
			$transactions->update(baseInfo::create($info, array(baseConditionInfo::create('id', $tranInfo->id))));

			$clients = new ClientsController($eo->db, 'clients');
			$clientInfo = $clients->byIdGet(array('id' => $tranInfo->clientId));

			$tg = new TgController();

			switch ($tranInfo->targetType) {

				case TransactionTargetTypeEnum::FORTUNE_WHEEL:
					$fortunewheelclients = new FortunewheelclientsController($eo->db, 'fortunewheelclients');
					$info = $fortunewheelclients->byIdGet($tranInfo->targetId);
					if ($info === null) {
						Logs::add(sprintf('FortuneWheel client not found. Id: %s', $tranInfo->targetId), 'cloudpayments.pay');
						exit;
					}
					$info = new fortunewheelclientInfo();
					$info->status = FortuneWheelStatusEnum::ACTIVE;
					$fortunewheelclients->update(baseInfo::create($info, array(baseConditionInfo::create('id', $tranInfo->targetId))));
					$message = 'Оплата попытки вращения колеса. Сумма: ' . $tranInfo->amount . '₽. Пользователь: ' . ($clientInfo->name??'-') . ' (телефон: +' . $clientInfo->phone . ')';
					$res_tg = $tg->customSend($message);
					Logs::add('Transaction finish. FortuneWheel was paid. ID:' . $orderId, 'cloudpayments.pay');
					break;
		
				case TransactionTargetTypeEnum::STATUS:
					$clientranks = new ClientRanksController($eo->db, 'clientranks');
					$info = $clientranks->byIdGet($tranInfo->targetId);
					if ($info === null) {
						Logs::add(sprintf('Client rank not found. Id: %s', $tranInfo->targetId), 'cloudpayments.pay');
						exit;
					}
					$clientrankInfo = new clientrankInfo();
					$clientrankInfo->status = CommonStatusEnum::IN_ACTIVE;
					$clientranks->update(baseInfo::create($clientrankInfo, array(baseConditionInfo::create('clientId', $tranInfo->clientId))));
					$clientrankInfo->status = CommonStatusEnum::ACTIVE;
					$clientranks->update(baseInfo::create($clientrankInfo, array(baseConditionInfo::create('id', $tranInfo->targetId))));
					$ci = new clientInfo();
					$ci->rankType = $info->rankType;
					$clients->update(baseInfo::create($ci, array(baseConditionInfo::create('id', $tranInfo->clientId))));
					Logs::add('Transaction finish. User status was paid. ID:' . $orderId, 'cloudpayments.pay');
					$clientranks = new ClientranktypesController($eo->db, 'clientranktypes');
					$rank = $clientranks->get(['conditions' => [['k' => 'id', 'v' => $info->rankType]]]);
					$message = 'Оплата клиентского статуса: ' . $rank[0]->name . '. Сумма: ' . $tranInfo->amount . '₽. Пользователь: ' . ($clientInfo->name??'-') . ' (телефон: +' . $clientInfo->phone . ')';
					$res_tg = $tg->customSend($message);
					break;
		
				case TransactionTargetTypeEnum::LOTTERY:
					$lotteryclients = new LotteryClientsController($eo->db, 'lotteryclients');
					$info = $lotteryclients->byIdGet($tranInfo->targetId);
					if ($info === null) {
						Logs::add(sprintf('Client lottery not found. Id: %s', $tranInfo->targetId), 'cloudpayments.pay');
						exit;
					}
					$lotteryclientInfo = new lotteryclientInfo();
					$lotteryclientInfo->status = CommonStatusEnum::ACTIVE;
					$lotteryclients->update(baseInfo::create($lotteryclientInfo, array(baseConditionInfo::create('id', $tranInfo->targetId))));
					$message = 'Оплата участия в розыгрыше призов. Сумма: ' . $tranInfo->amount . '₽. Пользователь: ' . ($clientInfo->name??'-') . ' (телефон: +' . $clientInfo->phone . ')';
					$res_tg = $tg->customSend($message);
					Logs::add('Transaction finish. Lottery was paid. ID:' . $orderId, 'cloudpayments.pay');
					break;
		
				case TransactionTargetTypeEnum::BALANCE:
					$clientbalances = new ClientBalancesController($eo->db, 'clientbalances');
					$info = $clientbalances->byIdGet($tranInfo->targetId);
					if ($info === null) {
						Logs::add(sprintf('Client balance not found. Id: %s', $tranInfo->targetId), 'cloudpayments.pay');
						exit;
					}
					$clientbalancInfo = new clientbalancInfo();
					$clientbalancInfo->status = CommonStatusEnum::ACTIVE;
					$clientbalances->update(baseInfo::create($clientbalancInfo, array(baseConditionInfo::create('id', $tranInfo->targetId))));
					$balance = $clientInfo->balance + $tranInfo->amount;
					$ci = new clientInfo();
					$ci->balance = $balance;
					$clients->update(baseInfo::create($ci, array(baseConditionInfo::create('id', $tranInfo->clientId))));
					$message = 'Пополнение баланса на ' . $tranInfo->amount . ' ₽. Пользователь: ' . ($clientInfo->name??'-') . ' (телефон: +' . $clientInfo->phone . ')';
					$res_tg = $tg->customSend($message);
					Logs::add('Transaction finish. User balance was updated. ID:' . $orderId, 'cloudpayments.pay');
					break;
		
				// order
				default:
					$settings = new SettingsController($eo->db, 'settings');
					$orderInfo = new orderInfo();
					$orderInfo->status = OrderStatusEnum::USER_PAID;
					$orderInfo->isPaid = OrderPaidEnum::PAID;
					$orderInfo->transactionPaymentType = OrderTransactionPaymentTypeEnum::ONLINE;
					$orderInfo->isQuickPay = true;
					$orders = new OrdersController($eo->db, 'orders');
					$orders->update(baseInfo::create($orderInfo, array(baseConditionInfo::create('id', $orderId))));

					$orderInfo = $orders->byIdGet($orderId);
					$latitude = $orderInfo->latitude;
					$longitude = $orderInfo->longitude;

					$orderstatuses = new OrderstatusesController($eo->db, 'orderstatuses');
					$statusinfo = orderstatuInfo::create(0, $orderInfo->id, null, $orderInfo->clientName, null, $orderInfo->status);
					$res = $orderstatuses->add(baseInfo::create($statusinfo));

					$events = new EventsController($eo->db, 'events');
					$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res['id'], $dataNew = json_encode($statusinfo))));

					// check next order status
					$info = new orderInfo();
					$info->status = nextStatusGet($eo->db);
					if ($info->status !== null) {
						$areas = new AreasController($eo->db, 'areas');
						$d = array('latitude' => $latitude, 'longitude' => $longitude);
						$activearea = $areas->byAreaGet($d);
						$res = $areas->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE)),'orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC))));
						$activearea = $activearea ? $activearea : $res[0];
						$info->areaId = $activearea->id;
						$dayshifts = new DayshiftsController($eo->db, 'dayshifts');
						$ds = $dayshifts->get(array('conditions' => array(array('k' => 'areaId', 'v' => $activearea->id), array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE))));
						$info->dayShiftId = $ds[0]->id;
						$orders->update(baseInfo::create($info, array(baseConditionInfo::create('id', $orderId))));
						$statusinfo = orderstatuInfo::create(0, $orderInfo->id, null, $orderInfo->clientName, null, $info->status);
						$res = $orderstatuses->add(baseInfo::create($statusinfo));
						$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res['id'], $dataNew = json_encode($statusinfo))));
						// order update
						$orderInfo->areaId = $info->areaId;
						$orderInfo->dayShiftId = $info->dayShiftId;

						// check if robot call is enabled
						$set = $settings->byCodeGet('robot-call');
						if ($set && $set->value === '1') {
							$orderitems = new OrderitemsController($eo->db, 'orderitems');
							$productsList = $orderitems->get(array('conditions' => array(array('k' => 'orderId', 'v' => $orderInfo->id))));
							$products = array();
							foreach ($productsList as $p) {
								array_push($products, sprintf('%s, %s шт', $p->productName, $p->quantity));
							}
							$saybot = new SayBotController();
							$saybot->send($orderInfo, $products, $settings);
							$info = new orderInfo();
							$info->status = orderStatusEnum::WAITING_USER_PAID;
							$orders->update(baseInfo::create($info, array(baseConditionInfo::create('id', $orderId))));
							$statusinfo = orderstatuInfo::create(0, $orderInfo->id, null, $orderInfo->clientName, null, $info->status);
							$res = $orderstatuses->add(baseInfo::create($statusinfo));
							$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res['id'], $dataNew = json_encode($statusinfo))));
						} else {
							pushCook($tranInfo->clientId);
							$printInfo = orderprintInfo::create(0, $info->areaId, $info->dayShiftId, $orderId, CommonStatusEnum::ACTIVE);
							$orderprints = new OrderPrintsController($eo->db, 'orderprints');
							$orderprints->add(baseInfo::create($printInfo));
						}
					} else pushCook($tranInfo->clientId);

					// send message to Telegram
					$res_tg = $tg->send($orderInfo, true);
					Logs::add($res_tg, 'cloudpayments.pay.tg');

					$fortunewheelclients = new FortunewheelclientsController($eo->db, 'fortunewheelclients');
					$bonuses = $fortunewheelclients->bonusesGet($tranInfo->clientId);
					if ($bonuses) {
						foreach ($bonuses as $b) {
							if ($b->freeDelivery || $b->productId) {
								$info = new fortunewheelclientInfo();
								$info->isUsed = 1;
								$fortunewheelclients->update(baseInfo::create($info, array(baseConditionInfo::create('id', $b->id))));
							}
						}
					}

					$balancePercent = $settings->byCodeGet('balance-percent');
					$balancePercent = $balancePercent ? (int)$balancePercent->value : 1;
					$amount = (int)($tranInfo->amount * $balancePercent / 100);
					$clientbalances = new ClientBalancesController($eo->db, 'clientbalances');
					$clientbalances->add(baseInfo::create(clientbalancInfo::create(0, $clientInfo->id, $amount, ClientBalanceTypeEnum::ORDER, 'Пополнение баланса с заказа', null, CommonStatusEnum::ACTIVE)));
					$balance = $clientInfo->balance + $amount;

					$clientInfo = new clientInfo();
					$clientInfo->balance = $balance;
					$clients->update(baseInfo::create($clientInfo, array(baseConditionInfo::create('id', $tranInfo->clientId))));

					Logs::add('Transaction finish. Order was paid. ID:' . $orderId, 'cloudpayments.pay');
					break;
			}

			// card store
			$info = new clientcardInfo();
			$info->accountId = $data['AccountId'];
			$info->cardFirstSix = $data['CardFirstSix'];
			$info->cardLastFour = $data['CardLastFour'];
			$info->cardType = $data['CardType'];
			$info->cardExpDate = $data['CardExpDate'];
			$info->issuer = $data['Issuer'];
			$info->token = $data['Token'];
			$info->status = CommonStatusEnum::ACTIVE;

			$cards = new ClientCardsController($eo->db, 'clientcards');
			$cardInfo = $cards->byClientIdGet($clientInfo->id);

			if ($cardInfo) $cards->update(baseInfo::create($info, array(baseConditionInfo::create('id', $cardInfo->id))));
			else {
				$info->clientId = $clientInfo->id;
				$cards->add(baseInfo::create($info));
			}
		}
	}

	// functions

	function pushCook($clientId) {
		$pushes = new PushesController();
		$pushes->cook($clientId);
	}

	function nextStatusGet($db) {
		if (!noDispatcherWork($db)) return null;
		$settings = new SettingsController($db, 'settings');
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

	function noDispatcherWork($db) {
		$settings = new SettingsController($db, 'settings');
		$s = $settings->byCodeGet('no-dispatcher-stop');
		date_default_timezone_set('Europe/Samara');
		$stop = new DateTime($s->value);
		$now = new DateTime();
		return $stop > $now;
	}

?>