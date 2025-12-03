<?php

	require_once __ENGINE		. 'areas.php';
	require_once __ENGINE		. 'dayshifts.php';
	require_once __ENGINE		. 'clientcards.php';
	require_once __ENGINE		. 'clientbalances.php';
	require_once __ENGINE		. 'clients.php';
	require_once __ENGINE		. 'events.php';
	require_once __ENGINE		. 'orderitems.php';
	require_once __ENGINE		. 'orders.php';
	require_once __ENGINE		. 'orderstatuses.php';
	require_once __ENGINE		. 'orderprints.php';
	require_once __ENGINE		. 'pushes.php';
	require_once __ENGINE		. 'saybot.php';
	require_once __ENGINE		. 'settings.php';
	require_once __ENGINE		. 'tg.php';
	require_once __ENGINE		. 'transactions.php';

	require_once __ENUMS		. 'clientbalancetype.php';
	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'eventtype.php';
	require_once __ENUMS		. 'orderpaymenttype.php';
	require_once __ENUMS		. 'orderpaid.php';
	include_once __ENUMS  		. 'orderstatus.php';
	require_once __ENUMS		. 'ordertransactionpaymenttype.php';
	require_once __ENUMS		. 'transactionstatus.php';
	require_once __ENUMS		. 'transactiontargettype.php';

	class ClientcardsController extends ClientcardsBaseController {

		public function byClientIdGet($id) {
			$res = $this->controller->byClientIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function infoGet($id) {
			$res = $this->controller->byClientIdGet($id);
			if ($res) {
				return array(
					'cardFirstSix' => $res->cardFirstSix,
					'cardLastFour' => $res->cardLastFour,
					'cardType' => $res->cardType,
					'issuer' => $res->issuer
				);
			}
			Logs::add(null);
			return $res;
		}

		public function pay($data) {
			$orderId = isset($data['orderId']) ? $data['orderId'] : 0;
			$clientId = isset($data['clientId']) ? $data['clientId'] : 0;
			$amount = isset($data['amount']) ? $data['amount'] : 0;
			$phone = isset($data['phone']) ? $data['phone'] : '';
			$type = isset($data['type']) ? $data['type'] : '';

			$orders = new OrdersController($this->conn, 'orders');
			$orderInfo = $orders->byIdGet($orderId);
			if ($orderInfo === null) throw new NotFoundException('ClientCards.pay Order not found ID: ' . $orderId);
			if ($orderInfo->clientId !== $clientId) throw new ArgumentException(sprintf('ClientCards.pay Client order not found. OrderId: %s, ClientId: %s, Order ClientId: %s', $orderId, $clientId, $orderInfo->clientId));
			if ($orderInfo->priceFull !== $amount) throw new ArgumentException(sprintf('ClientCards.pay Wrong order amount. OrderId: %s, Amount: %s, Order Amount: %s', $orderId, $amount, $orderInfo->priceFull));

			$clientcardInfo = $this->byClientIdGet($clientId);
			if ($clientcardInfo === null) throw new NotFoundException('ClientCards.pay ClentCard not found. ClientId: ' . $clientId);
			if ($clientcardInfo->accountId !== $phone) throw new ArgumentException(sprintf('ClientCards.pay ClentCard wrong AccountId. ClientId: %s, Phone: %s, AccountId: %s', $clientId, $phone, $clientcardInfo->accountId));

			$transactions = new TransactionsController($this->conn, 'transactions');
			$tranInfo = $transactions->byOrderIdGet($orderId);
			if ($tranInfo === null) throw new NotFoundException(sprintf('ClientCards.pay Transaction not found. OrderId: %s', $orderId));
			if ($tranInfo->status !== TransactionStatusEnum::ADD) throw new ArgumentException('ClientCards.pay Wrong transaction status');

			$paymentInfo = $this->cloudPaymentsPay($amount, $clientcardInfo->accountId, $clientcardInfo->token);
			if (!$paymentInfo || !$paymentInfo->Success) {
				Logs::add($paymentInfo, 'cloudPaymentsPay');
				throw new ArgumentException(sprintf('ClientCards.pay ClentCard wrong AccountId. ClientId: %s, Phone: %s, AccountId: %s', $clientId, $phone, $clientcardInfo->accountId));
			}

			$info = new transactionInfo();
			$info->status = TransactionStatusEnum::FINISH;
			$info->externalId = $paymentInfo->Model->TransactionId;
			$transactions->update(baseInfo::create($info, array(baseConditionInfo::create('id', $tranInfo->id))));

			$clients = new ClientsController($this->conn, 'clients');
			$clientInfo = $clients->byIdGet(array('id' => $clientId));

			$info = new orderInfo();
			$info->status = OrderStatusEnum::USER_PAID;
			$info->isPaid = OrderPaidEnum::PAID;
			$info->transactionPaymentType = OrderTransactionPaymentTypeEnum::ONLINE;
			$orders = new OrdersController($this->conn, 'orders');
			$orders->update(baseInfo::create($info, array(baseConditionInfo::create('id', $orderId))));

			$orderInfo = $orders->byIdGet($orderId);
			$latitude = $orderInfo->latitude;
			$longitude = $orderInfo->longitude;

			$orderstatuses = new OrderstatusesController($this->conn, 'orderstatuses');
			$info = orderstatuInfo::create(0, $orderInfo->id, null, $orderInfo->clientName, null, $info->status);
			$res = $orderstatuses->add(baseInfo::create($info));

			$events = new EventsController($this->conn, 'events');
			$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res['id'], $dataNew = json_encode($info))));

			$settings = new SettingsController($this->conn, 'settings');

			// check next order status
			$info = new orderInfo();
			$info->status = $this->nextStatusGet();
			if ($info->status !== null) {
				$areas = new AreasController($this->conn, 'areas');
				$d = array('latitude' => $latitude, 'longitude' => $longitude);
				$activearea = $areas->byAreaGet($d);
				$res = $areas->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE)),'orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC))));
				$activearea = $activearea ? $activearea : $res[0];
				$info->areaId = $activearea->id;
				$dayshifts = new DayshiftsController($this->conn, 'dayshifts');
				$ds = $dayshifts->get(array('conditions' => array(array('k' => 'areaId', 'v' => $activearea->id), array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE))));
				$info->dayShiftId = $ds[0]->id;
				$orders->update(baseInfo::create($info, array(baseConditionInfo::create('id', $tranInfo->orderId))));
				$statusinfo = orderstatuInfo::create(0, $orderInfo->id, null, $orderInfo->clientName, null, $info->status);
				$res = $orderstatuses->add(baseInfo::create($statusinfo));
				$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res['id'], $dataNew = json_encode($statusinfo))));
				// order update
				$orderInfo->areaId = $info->areaId;
				$orderInfo->dayShiftId = $info->dayShiftId;

				// check if robot call is enabled
				$set = $settings->byCodeGet('robot-call');
				if ($set && $set->value === '1') {
					$orderitems = new OrderitemsController($this->conn, 'orderitems');
					$productsList = $orderitems->get(array('conditions' => array(array('k' => 'orderId', 'v' => $orderInfo->id))));
					$products = array();
					foreach ($productsList as $p) {
						array_push($products, sprintf('%s, %s шт', $p->productName, $p->quantity));
					}
					$saybot = new SayBotController();
					$saybot->send($orderInfo, $products, $settings);
					$info = new orderInfo();
					$info->status = orderStatusEnum::WAITING_USER_PAID;
					$orders->update(baseInfo::create($info, array(baseConditionInfo::create('id', $orderInfo->id))));
					$statusinfo = orderstatuInfo::create(0, $orderInfo->id, null, $orderInfo->clientName, null, $info->status);
					$res = $orderstatuses->add(baseInfo::create($statusinfo));
					$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res['id'], $dataNew = json_encode($statusinfo))));
				} else {
					$this->pushCook($tranInfo->clientId);
					$printInfo = orderprintInfo::create(0, $info->areaId, $info->dayShiftId, $orderInfo->id, CommonStatusEnum::ACTIVE);
					$orderprints = new OrderPrintsController($this->conn, 'orderprints');
					$orderprints->add(baseInfo::create($printInfo));
				}
			} else $this->pushCook($tranInfo->clientId);

			$tg = new TgController();
			$res_tg = $tg->send($orderInfo, true);
			Logs::add($res_tg, 'cloudPaymentsPay.tg');

			$balancePercent = $settings->byCodeGet('balance-percent');
			$balancePercent = $balancePercent ? (int)$balancePercent->value : 1;
			$amount = (int)($tranInfo->amount * $balancePercent / 100);
			$clientbalances = new ClientBalancesController($this->conn, 'clientbalances');
			$clientbalances->add(baseInfo::create(clientbalancInfo::create(0, $clientInfo->id, $amount, ClientBalanceTypeEnum::ORDER, 'Пополнение баланса с заказа', null, CommonStatusEnum::ACTIVE)));
			$balance = $clientInfo->balance + $amount;

			$clientInfo = new clientInfo();
			$clientInfo->balance = $balance;
			$clients->update(baseInfo::create($clientInfo, array(baseConditionInfo::create('id', $clientId))));

			Logs::add('Transaction finish. Order was paid. ID:' . $orderId, 'cloudPaymentsPay.pay');

			return $paymentInfo;
		}

		// private function

		private function cloudPaymentsPay($amount, $accountId, $token) {
			$auth = base64_encode(sprintf('%s:%s', __CP_PUBLIC_ID, __CP_PASSWORD));
			$curl = curl_init();
			curl_setopt_array($curl, array(
				CURLOPT_URL => __CP_URL_CHARGE,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => json_encode(array('Amount' => $amount, 'AccountId' => $accountId, 'Token' => $token)),
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					"Authorization: Basic $auth"
				)));
			$response = curl_exec($curl);
			curl_close($curl);
			Logs::add($response, 'cloudPaymentsPay');
			return json_decode($response);
		}

		private function nextStatusGet() {
			if (!$this->noDispatcherWork()) return null;
			$settings = new SettingsController($this->conn, 'settings');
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

		private function noDispatcherWork() {
			$settings = new SettingsController($this->conn, 'settings');
			$s = $settings->byCodeGet('no-dispatcher-stop');
			date_default_timezone_set('Europe/Samara');
			$stop = new DateTime($s->value);
			$now = new DateTime();
			return $stop > $now;
		}

		private function pushCook($clientId) {
			$pushes = new PushesController();
			$pushes->cook($clientId);
		}

	}

?>