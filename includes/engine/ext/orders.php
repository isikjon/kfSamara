<?php

	require_once __ENGINE		. 'areas.php';
	require_once __ENGINE		. 'dayshifts.php';
	require_once __ENGINE		. 'events.php';
	require_once __ENGINE		. 'clientblacklists.php';
	require_once __ENGINE		. 'clients.php';
	require_once __ENGINE		. 'clientpromocodes.php';
	require_once __ENGINE		. 'clientbalances.php';
	require_once __ENGINE		. 'clientranktypes.php';
	require_once __ENGINE		. 'clientranks.php';
	require_once __ENGINE		. 'clientscripts.php';
	require_once __ENGINE		. 'clientscriptitems.php';
	require_once __ENGINE		. 'clientscriptproducts.php';
	require_once __ENGINE		. 'clientscriptproductsitems.php';
	require_once __ENGINE		. 'dayshifts.php';
	require_once __ENGINE		. 'deliveryareas.php';
	require_once __ENGINE		. 'discounts.php';
	require_once __ENGINE		. 'discountclients.php';
	require_once __ENGINE		. 'fortunewheelclients.php';
	require_once __ENGINE		. 'orderstatuses.php';
	require_once __ENGINE		. 'orderitems.php';
	require_once __ENGINE		. 'orderprints.php';
	require_once __ENGINE		. 'promocodes.php';
	require_once __ENGINE		. 'promocodeclients.php';
	require_once __ENGINE		. 'products.php';
	require_once __ENGINE		. 'pushes.php';
	require_once __ENGINE		. 'saybot.php';
	require_once __ENGINE		. 'sections.php';
	require_once __ENGINE		. 'settings.php';
	require_once __ENGINE		. 'tg.php';
	require_once __ENGINE		. 'transactions.php';

	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'eventtype.php';
	require_once __ENUMS		. 'ordertargettype.php';
	require_once __ENUMS		. 'orderpaymenttype.php';
	require_once __ENUMS		. 'orderstatus.php';
	require_once __ENUMS		. 'orderpickup.php';
	require_once __ENUMS		. 'transactionstatus.php';
	require_once __ENUMS		. 'transactionpaymenttype.php';

	class OrdersController extends OrdersBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function dispatcherActiveGet() {
			$res = $this->controller->dispatcherActiveGet();
			Logs::add(null);
			return $res;
		}

		public function delayGet($dayShiftId) {
			$res = $this->controller->delayGet($dayShiftId);
			Logs::add(null);
			return $res;
		}

		public function finishByDayShift($dayShiftId) {
			$res = $this->controller->finishByDayShift($dayShiftId);
			Logs::add(null);
			return $res;
		}

		public function lastMonth() {
			$dt = new DateTime('today');
			$end = $dt->modify('-1 second')->getTimestamp();
			$start = $dt->modify('-1 month')->modify('-1 day')->getTimestamp();
			$statuses = array(
				OrderStatusEnum::FINISH,
				OrderStatusEnum::ARCHIVE
			);
			$res = $this->controller->byDatesAndStatusGet($start, $end, $statuses);
			Logs::add(null);
			return $res;
		}

		public function ordersInMonth($clientId) {
			$start = strtotime(sprintf('%s-%s-01', date('Y'), date('m')));
			$end = time();
			$statuses = array(
				OrderStatusEnum::FINISH,
				OrderStatusEnum::ARCHIVE
			);
			$res = $this->controller->byDatesAndStatusClientGet($start, $end, $statuses, $clientId);
			Logs::add(null);
			return $res;
		}

		public function find($data) {
			$text = isset($data['text']) ? $data['text'] : null;
			$dateStart = isset($data['dateStart']) ? $data['dateStart'] : null;
			$dateEnd = isset($data['dateEnd']) ? $data['dateEnd'] : null;
			$status = isset($data['status']) ? (int)$data['status'] : null;
			$areaId = isset($data['areaId']) ? (int)$data['areaId'] : null;
			$dayShift = isset($data['dayShift']) ? (int)$data['dayShift'] : null;
			$date = isset($data['date']) ? (int)$data['date'] : null;
			$orderDate = null;
			$clientPhone = isset($data['clientPhone']) ? (int)$data['clientPhone'] : null;
			if ($date) {
				date_default_timezone_set('Europe/Samara');
				$dt = new DateTime('today');
				$orderDate = $dt->getTimestamp();
			}
			$dayShiftIds = null;
			if ($dayShift) {
				$dayshifts = new DayshiftsController($this->conn, 'dayshifts');
				$ds = $dayshifts->activeGet();
				if (sizeof($ds)) {
					$dayShiftIds = array_map(function($item) use($areaId) {
						if ($areaId) {
							if ($item->areaId === $areaId) return $item->id;
						} else return $item->id;
					}, $ds);
					$dayShiftIds = array_filter($dayShiftIds, function($item) {
						return !empty($item);
					});
				}
			}
			return $this->controller->find($text, $dateStart, $dateEnd, $status, $areaId, $dayShiftIds, $orderDate, $clientPhone);
		}

		public function create($data) {
			Logs::add(array('ORDER START. ALL RAW DATA', $data), 'order.raw');
			$settings = new SettingsController($this->conn, 'settings');
			$set = $settings->byCodeGet('work-time');
			date_default_timezone_set('Europe/Samara');
			if ($set) {
				list($begin, $end) = explode(',', $set->value);
				$now = new DateTime();
				$begin = new DateTime($begin);
				$end = new DateTime($end);
				if (!($now >= $begin && $now <= $end)) throw new ForbiddenException('Order.create Time is out');
			} else throw new NotFoundException('Order.create Settings data not found');
			$order = $data['data'];
			$productsList = array_map(function($item) {
				$item = common::arrayToObject($item, 'orderitemInfo');
				if (!isset($item->id)) throw new ArgumentException('productsList ID empty');
				if (!isset($item->name)) throw new ArgumentException('productsList Name empty');
				if (!isset($item->price)) throw new ArgumentException('productsList Price empty');
				if (!isset($item->sectionId)) throw new ArgumentException('productsList SectionId empty');
				if (!isset($item->sectionName)) throw new ArgumentException('productsList SectionName empty');
				return $item;
			}, $data['cart']);
			Logs::add(array('ORDER START. PRODUCTS', $productsList), 'order');
			$phone = isset($order['phone']) ? helper::phoneNormalize($order['phone']) : null;
			if ($phone === null) throw new ArgumentException('Order.create Phone empty');
			if (!isset($order['address'])) throw new ArgumentException('Order.create Address empty');
			if (!isset($order['latitude'])) throw new ArgumentException('Order.create Latitude empty');
			if (!isset($order['longitude'])) throw new ArgumentException('Order.create Longitude empty');
			if (!isset($order['price'])) throw new ArgumentException('Order.create Price empty');
			if (!isset($order['priceFull'])) throw new ArgumentException('Order.create PriceFull empty');
			if (!isset($order['products']) || empty($order['products'])) throw new ArgumentException('Order.create Products empty');
			$order['address'] = str_replace(array("\r", "\n", "\"", "'"), '', $order['address']);
			//$order['status'] = OrderStatusEnum::USER_ADDED;
			if (!isset($order['isRobotOrder']) && !isset($order['isKioskOrder'])) $order['status'] = OrderStatusEnum::USER_ADDED;
			$events = new EventsController($this->conn, 'events');
			$products = new ProductsController($this->conn, 'products');
			$orderProducts = $products->byIdsGet(array_map(function($item) {
				return $item->id;
			}, $productsList));
			$price = array_reduce($orderProducts, function($res, $a) use($productsList)  {
				return $res + (($a->priceDiscount ? $a->priceDiscount : $a->price) * $this->quantityGet($a->id, $productsList));
			});
			if (sizeof($orderProducts) === 0) throw new ArgumentException('Order.create orderProducts empty');
			if ($price <= 0) throw new ArgumentException('Order.create price is ZERO');
			$order['price'] = (int)$price;
			$rankTypeInfo = null;
			if (isset($order['clientId'])) {
				$clientranks = new ClientranksController($this->conn, 'clientranks');
				$clientranktypes = new ClientranktypesController($this->conn, 'clientranktypes');
				$clientRankInfo = $clientranks->check($order['clientId']);
				if ($clientRankInfo !== null) {
					$rankTypeInfo = $clientranktypes->get(['conditions' => [['k' => 'id', 'v' => $clientRankInfo->rankType]]]);
					if (sizeof($rankTypeInfo) !== 0)
						$rankTypeInfo = $rankTypeInfo[0];
				}
			}
			$deliveryareas = new DeliveryareasController($this->conn, 'deliveryareas');
			$delivery = $deliveryareas->byAreaDefaultGet(array('latitude' => isset($order['latitude']) ? $order['latitude'] : 0, 'longitude' => isset($order['longitude']) ? $order['longitude'] : 0));
			$deliveryIsFree = $delivery->alwaysPaid ? 0 : ($delivery->priceFree > $order['price'] ? 0 : 1);
			if ($rankTypeInfo && $rankTypeInfo->deliveryFree) $deliveryIsFree = 1;
			$isPickup = isset($order['isPickup']) ? (int)$order['isPickup'] : OrderPickupEnum::DELIVERY;
			if ($isPickup === OrderPickupEnum::DELIVERY) {
				if ($rankTypeInfo === null) {
					if (isset($delivery->minimumAmount)) {
						if ($delivery->minimumAmount > $order['price']) throw new ArgumentException(sprintf('Order.create minimumAmount. MinimumAmount: %s, Price: %s', $delivery->minimumAmount, $order['price']));
					}
				}
			}
			$order['isPickup'] = $isPickup;
			$order['deliveryIsFree'] = $deliveryIsFree;
			$order['deliveryCost'] = $delivery->price;
			$priceFullOld = (int)$order['priceFull'];
			if ($rankTypeInfo) {
				$discount = (int)ceil(($order['price'] * $rankTypeInfo->discount) / 100);
				$order['discount'] = $discount;
				$order['priceDiscount'] = $order['price'] - $discount;
				$order['discountPercent'] = $rankTypeInfo->discount;
			}
			$promoCodeId = isset($order['promoCode']) && isset($order['promoCodeId']) ? (int)$order['promoCodeId'] : 0;
			$priceInfo = $this->priceCalc(array('price' => $order['price'], 'code' => isset($order['promoCode']) ? $order['promoCode'] : null, 'clientId' => isset($order['clientId']) ? $order['clientId'] : null));
			if ($promoCodeId !== 0) {
				$promocodes = new PromoCodesController($this->conn, 'promocodes');
				$info = $promocodes->byIdGet($promoCodeId);
				if ($info === null) {
					$order['promoCode'] = null;
					$order['promoCodeDiscount'] = null;
					$order['promoCodeDiscountPercent'] = null;
					$promocodes = new ClientpromocodesController($this->conn, 'clientpromocodes');
					$info = $promocodes->byIdGet($promoCodeId);
					if ($info !== null) {
						if (gettype($priceInfo) === 'object') {
							if ($info->type === 1) {
								$order['promoCode'] = $info->code;
								$order['promoCodeDiscount'] = $priceInfo->discount;
								$order['priceDiscount'] = $priceInfo->priceDiscount;
								$order['promoCodeDiscountPercent'] = $priceInfo->priceDiscountPercent;
								$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
							} else {
								$order['promoCode'] = $info->code;
								$order['promoCodeDiscount'] = $priceInfo->discount;
								$order['priceDiscount'] = $priceInfo->priceDiscount;
								$order['promoCodeDiscountPercent'] = $priceInfo->priceDiscountPercent;
								$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
							}
						}
						else {
							if ($priceInfo !== null && $priceInfo['priceDiscount'] !== 0) {
								$order['promoCode'] = $info->code;
								$order['promoCodeDiscount'] = $priceInfo['discount'];
								$order['priceDiscount'] = $priceInfo['priceDiscount'];
								$order['promoCodeDiscountPercent'] = $priceInfo['priceDiscountPercent'];
								$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
								if ($info->status === 1) {
									$promocodInfo = new clientpromocodInfo();
									$promocodInfo->status = 0;
									$promocodes->update(baseInfo::create($promocodInfo, array(baseConditionInfo::create('id', $promoCodeId))));
								}
							}
						}
					}
				} else {
					if (gettype($priceInfo) === 'object') {
						$order['promoCodeDiscount'] = $priceInfo->discount;
						$order['priceDiscount'] = $priceInfo->priceDiscount;
						$order['promoCodeDiscountPercent'] = $priceInfo->priceDiscountPercent;
						$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
					}
					else {
						if ($priceInfo !== null && $priceInfo['priceDiscount'] !== 0) {
							$order['promoCodeDiscount'] = $priceInfo['discount'];
							$order['priceDiscount'] = $priceInfo['priceDiscount'];
							$order['promoCodeDiscountPercent'] = $priceInfo['priceDiscountPercent'];
							$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
							if ($info->count > 0) {
								$promocodInfo = new promocodInfo();
								$promocodInfo->total = $info->total + 1;
								$promocodes->update(baseInfo::create($promocodInfo, array(baseConditionInfo::create('id', $promoCodeId))));
							}
						}
					}
				}
			} else {
				if (isset($order['promoCode'])) {
					if ($priceInfo !== null && $priceInfo['priceDiscount'] !== 0) {
						$order['promoCodeDiscount'] = $priceInfo['discount'];
						$order['priceDiscount'] = $priceInfo['priceDiscount'];
						$order['promoCodeDiscountPercent'] = $priceInfo['priceDiscountPercent'];
						$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
						if (isset($order['clientId'])) {
							$clientpromocodes = new ClientPromoCodesController($this->conn, 'clientpromocodes');
							$clientpromocodInfo = new ClientPromoCodInfo();
							$clientpromocodInfo->status = CommonStatusEnum::IN_ACTIVE;
							$clientpromocodes->update(baseInfo::create($clientpromocodInfo, array(baseConditionInfo::create('clientId', $order['clientId']),baseConditionInfo::create('code', $order['promoCode']),baseConditionInfo::create('count', 1))));
						}
					}
				}
			}
			if (isset($priceInfo) && isset($priceInfo->discountId)) {
				$order['discountId'] = $priceInfo->discountId;
				$order['discount'] = $priceInfo->discount;
				$order['priceDiscount'] = $priceInfo->priceDiscount;
				$order['discountPercent'] = $priceInfo->priceDiscountPercent;
			}
			$bonuses = null;
			$fortunewheelclients = new FortuneWheelClientsController($this->conn, 'fortunewheelclients');
			if (isset($order['clientId'])) {
				$bonuses = $fortunewheelclients->bonusesGet($order['clientId']);
				if ($bonuses) {
					for ($i = 0, $j = sizeof($bonuses); $i < $j; $i++) {
						if ($bonuses[$i]->freeDelivery) {
							$order['deliveryIsFree'] = 1;
							break;
						}
					}
				}
			}
			$priceFull = $order['price'];
			if ((int)(isset($order['priceDiscount']) && $order['priceDiscount'] !== 0))
				$priceFull = $order['priceDiscount'];
			$priceFull = $priceFull + ($isPickup === OrderPickupEnum::PICKUP ? 0 : (isset($order['deliveryIsFree']) && $order['deliveryIsFree'] === 0  ? $delivery->price : 0));
			if (isset($order['useBalance']))
				$priceFull = $priceFull - $order['useBalance'];
			$priceFull = (int)$priceFull;
			if ($priceFull !== $priceFullOld) throw new ArgumentException(sprintf('Order.create differents priceFull. PriceFull Old: %s, PriceFull Calc: %s', $priceFullOld, $priceFull));
			$order['priceFull'] = $priceFull;
			Logs::add(array('ORDER START. ORDER', $order), 'order');
			$res = parent::add(array('data' => (array)$order));
			$order = new orderInfo($order, true);
			$order->paymentType = $order->paymentType === 2 ? OrderPaymentTypeEnum::CASH : $order->paymentType;
			$order->id = (int)$res['id'];
			$events->add(array('data' => array('message' => 'Заказ создан через ' . OrderTargetTypeEnum::get($order->target), 'type' => EventTypeEnum::ORDER, 'objectId' => $order->id, 'dataNew' => json_encode($order))));
			$transactions = new TransactionsController($this->conn, 'transactions');
			$info = transactionInfo::create(0, $order->clientId ? $order->clientId : null, $order->id, $order->priceFull, null, $order->paymentType === OrderPaymentTypeEnum::CARD ? TransactionPaymentTypeEnum::ONLINE : TransactionPaymentTypeEnum::OFFLINE, null, null, null, $order->transactionPaymentSource, null, TransactionStatusEnum::ADD);
			$res2 = $transactions->add(baseInfo::create($info));
			$events->add(array('data' => array('message' => 'Транзакция создана', 'type' => EventTypeEnum::TRANSACTIOIN, 'objectId' => $res2['id'], 'dataNew' => json_encode($info))));
			$orderstatuses = new OrderstatusesController($this->conn, 'orderstatuses');
			$info = orderstatuInfo::create(0, $order->id, null, $order->clientName, null, $order->status);
			$res2 = $orderstatuses->add(baseInfo::create($info));
			$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res2['id'], 'dataNew' => json_encode($info))));
			if ($order->discountId !== 0) {
				$discounts = new DiscountClientsController($this->conn, 'discountclients');
				$info = discountclientInfo::create(0, $order->discountId, $order->clientId ? $order->clientId : null, $order->clientName, $order->id, $order->discount, $order->discountPercent);
				$res2 = $discounts->add(baseInfo::create($info));
				$events->add(array('data' => array('message' => 'Клиентская скидка создана', 'type' => EventTypeEnum::CLIENT_DISCOUNT, 'objectId' => $res2['id'], 'dataNew' => json_encode($info))));
			}
			if ($promoCodeId !== 0) {
				$promocodeclients = new PromocodeclientsController($this->conn, 'promocodeclients');
				$info = promocodeclientInfo::create(0, $promoCodeId, $order->promoCode, $order->clientId ? $order->clientId : null, $order->clientName, $order->id, $order->promoCodeDiscount, $order->promoCodeDiscountPercent);
				$res2 = $promocodeclients->add(baseInfo::create($info));
				$events->add(array('data' => array('message' => 'Клиентский промокод создан', 'type' => EventTypeEnum::CLIENT_PROMOCODE, 'objectId' => $res2['id'], 'dataNew' => json_encode($info))));
			}
			if ($order->useBalance) {
				$clients = new ClientsController($this->conn, 'clients');
				$clientbalances = new ClientbalancesController($this->conn, 'clientbalances');
				$clientInfo = new clientInfo();
				$clientInfo->balance = 0;//$order->useBalance;
				$clients->update(baseInfo::create($clientInfo, array(baseConditionInfo::create('id', $order->clientId))));
				$info = clientBalancInfo::create(0, $order->clientId, $order->useBalance, 0, 'Списание бонусов', $order->id, 1);
				$res2 = $clientbalances->add(baseInfo::create($info));
				$events->add(array('data' => array('message' => 'С внутреннего баланса клиента было списано ' . $order->useBalance . ' руб.', 'type' => EventTypeEnum::CLIENT_BALANCE, 'objectId' => $res2['id'], 'dataNew' => json_encode($info))));
			}
			$orderitems = new OrderitemsController($this->conn, 'orderitems');
			foreach ($productsList as $p) {
				$info = orderitemInfo::create(0, $order->id, $p->sectionId, $p->sectionName, $p->id, $p->name, $p->price, $p->priceDiscount, $p->discount, $p->discountPercent, $p->measure, $p->measureType, isset($p->quantity) ? $p->quantity : 1);
				$orderitems->add(baseInfo::create($info));
			}
			/*
			if ($bonuses) {
				foreach ($bonuses as $b) {
					$info = new fortunewheelclientInfo();
					$info->isUsed = 1;
					$fortunewheelclients->update(baseInfo::create($info, array(baseConditionInfo::create('id', $b->id))));
				}
			}
			*/

			if ($order->isRobotOrder) {
				Logs::add(array('ORDER PREPARE FOR ROBOT FINISH', $res), 'order');
				return $res;
			}

			if ($order->status === OrderStatusEnum::KIOSK_PREPARE) {
				Logs::add(array('ORDER PREPARE FOR KIOSK FINISH', $res), 'order');
				return $res;
			}

			if ((int)$order->paymentType === OrderPaymentTypeEnum::CASH) {
				// check scoring
				if ($this->scoringCheck($order)) {
					// check next order status
					$info = new orderInfo();
					$info->status = $this->nextStatusGet();
					if ($info->status !== null) {
						$areas = new AreasController($this->conn, 'areas');
						$d = array('latitude' => $order->latitude, 'longitude' => $order->longitude);
						$activearea = $areas->byAreaGet($d);
						$res_area = $areas->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE)),'orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC))));
						$activearea = $activearea ? $activearea : $res_area[0];
						$info->areaId = $activearea->id;
						$dayshifts = new DayshiftsController($this->conn, 'dayshifts');
						$ds = $dayshifts->get(array('conditions' => array(array('k' => 'areaId', 'v' => $activearea->id), array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE))));
						$info->dayShiftId = $ds[0]->id;
						parent::update(array('data' => (array)$info, 'conditions' => array(array('k' => 'id', 'v' => $order->id))));
						// order update
						$order->areaId = $info->areaId;
						$order->dayShiftId = $info->dayShiftId;
						$statusinfo = orderstatuInfo::create(0, $order->id, null, $order->clientName, null, $info->status);
						$res_status = $orderstatuses->add(baseInfo::create($statusinfo));
						$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res_status['id'], $dataNew = json_encode($statusinfo))));
						// check if robot call is enabled
						$set = $settings->byCodeGet('robot-call');
						if ($set && $set->value === '1') {
							$products = array();
							foreach ($productsList as $p) {
								array_push($products, sprintf('%s, %s шт', $p->name, $p->quantity));
							}
							$saybot = new SayBotController();
							$saybot->send($order, $products, $settings);
							$info = new orderInfo();
							$info->status = orderStatusEnum::WAITING_USER_ADDED;
							parent::update(array('data' => (array)$info, 'conditions' => array(array('k' => 'id', 'v' => $order->id))));
							$statusinfo = orderstatuInfo::create(0, $order->id, null, $order->clientName, null, $info->status);
							$res_status = $orderstatuses->add(baseInfo::create($statusinfo));
							$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res_status['id'], $dataNew = json_encode($statusinfo))));
						} else {
							$printInfo = orderprintInfo::create(0, $info->areaId, $info->dayShiftId, $order->id, CommonStatusEnum::ACTIVE);
							$orderprints = new OrderPrintsController($this->conn, 'orderprints');
							$orderprints->add(baseInfo::create($printInfo));
							$this->pushCook($order->clientId);
						}
					} else $this->pushCook($order->clientId);
				} else $this->pushCook($order->clientId);

				if ($bonuses) {
					foreach ($bonuses as $b) {
						if ($b->freeDelivery || $b->productId) {
							$info = new fortunewheelclientInfo();
							$info->isUsed = 1;
							$fortunewheelclients->update(baseInfo::create($info, array(baseConditionInfo::create('id', $b->id))));
						}
					}
				}

				// send message to Telegram
				$tg = new TgController();
				$res_tg = $tg->send($order, false);
				Logs::add($res_tg, 'order.tg');
			}
			Logs::add(array('ORDER FINISH', $res), 'order');
			return $res;
		}

		public function priceCheck($data) {
			$order = $data['data'];
			$priceFullOld = (int)$order['priceFull'];
			$order = $this->priceGet($data);
			$priceFull = $order['priceFull'];
			if ($priceFull !== $priceFullOld) throw new ArgumentException(sprintf('Order.priceCheck differents priceFull. PriceFull Old: %s, PriceFull Calc: %s', $priceFullOld, $priceFull));
			return $order;
		}

		public function priceGet($data) {
			Logs::add(array('PRICE GET START. ALL RAW DATA', $data), 'order.raw');
			$settings = new SettingsController($this->conn, 'settings');
			$order = $data['data'];
			$productsList = array_map(function($item) {
				$item = common::arrayToObject($item, 'orderitemInfo');
				if (!isset($item->id)) throw new ArgumentException('productsList ID empty');
				if (!isset($item->name)) throw new ArgumentException('productsList Name empty');
				if (!isset($item->price)) throw new ArgumentException('productsList Price empty');
				if (!isset($item->sectionId)) throw new ArgumentException('productsList SectionId empty');
				if (!isset($item->sectionName)) throw new ArgumentException('productsList SectionName empty');
				return $item;
			}, $data['cart']);
			Logs::add(array('PRICE GET START. PRODUCTS', $productsList), 'order');
			if (!isset($order['address'])) throw new ArgumentException('Order.priceGet Address empty');
			if (!isset($order['latitude'])) throw new ArgumentException('Order.priceGet Latitude empty');
			if (!isset($order['longitude'])) throw new ArgumentException('Order.priceGet Longitude empty');
			if (!isset($order['price'])) throw new ArgumentException('Order.priceGet Price empty');
			if (!isset($order['priceFull'])) throw new ArgumentException('Order.priceGet PriceFull empty');
			if (!isset($order['products']) || empty($order['products'])) throw new ArgumentException('Order.priceGet Products empty');
			$products = new ProductsController($this->conn, 'products');
			$orderProducts = $products->byIdsGet(array_map(function($item) {
				return $item->id;
			}, $productsList));
			$price = array_reduce($orderProducts, function($res, $a) use($productsList)  {
				return $res + (($a->priceDiscount ? $a->priceDiscount : $a->price) * $this->quantityGet($a->id, $productsList));
			});
			if (sizeof($orderProducts) === 0) throw new ArgumentException('Order.priceGet orderProducts empty');
			if ($price <= 0) throw new ArgumentException('Order.priceGet price is ZERO');
			$order['price'] = (int)$price;
			$rankTypeInfo = null;
			if (isset($order['clientId'])) {
				$clientranks = new ClientranksController($this->conn, 'clientranks');
				$clientranktypes = new ClientranktypesController($this->conn, 'clientranktypes');
				$clientRankInfo = $clientranks->check($order['clientId']);
				if ($clientRankInfo !== null) {
					$rankTypeInfo = $clientranktypes->get(['conditions' => [['k' => 'id', 'v' => $clientRankInfo->rankType]]]);
					if (sizeof($rankTypeInfo) !== 0)
						$rankTypeInfo = $rankTypeInfo[0];
				}
			}
			$deliveryareas = new DeliveryareasController($this->conn, 'deliveryareas');
			$delivery = $deliveryareas->byAreaDefaultGet(array('latitude' => isset($order['latitude']) ? $order['latitude'] : 0, 'longitude' => isset($order['longitude']) ? $order['longitude'] : 0));
			$deliveryIsFree = $delivery->alwaysPaid ? 0 : ($delivery->priceFree > $order['price'] ? 0 : 1);
			if ($rankTypeInfo && $rankTypeInfo->deliveryFree) $deliveryIsFree = 1;
			$isPickup = isset($order['isPickup']) ? (int)$order['isPickup'] : OrderPickupEnum::DELIVERY;
			if ($isPickup === OrderPickupEnum::DELIVERY) {
				if ($rankTypeInfo === null) {
					if (isset($delivery->minimumAmount)) {
						if ($delivery->minimumAmount > $order['price']) throw new ArgumentException(sprintf('Order.priceGet minimumAmount. MinimumAmount: %s, Price: %s', $delivery->minimumAmount, $order['price']));
					}
				}
			}
			$order['deliveryIsFree'] = $deliveryIsFree;
			$order['deliveryCost'] = $delivery->price;
			
			if ($rankTypeInfo) {
				$discount = (int)ceil(($order['price'] * $rankTypeInfo->discount) / 100);
				$order['discount'] = $discount;
				$order['priceDiscount'] = $order['price'] - $discount;
				$order['discountPercent'] = $rankTypeInfo->discount;
			}
			$promoCodeId = isset($order['promoCode']) && isset($order['promoCodeId']) ? (int)$order['promoCodeId'] : 0;
			$priceInfo = $this->priceCalc(array('price' => $order['price'], 'code' => isset($order['promoCode']) ? $order['promoCode'] : null, 'clientId' => isset($order['clientId']) ? $order['clientId'] : null));
			if ($promoCodeId !== 0) {
				$promocodes = new PromoCodesController($this->conn, 'promocodes');
				$info = $promocodes->byIdGet($promoCodeId);
				if ($info === null) {
					$order['promoCode'] = null;
					$order['promoCodeDiscount'] = null;
					$order['promoCodeDiscountPercent'] = null;
					$promocodes = new ClientpromocodesController($this->conn, 'clientpromocodes');
					$info = $promocodes->byIdGet($promoCodeId);
					if ($info !== null) {
						if (gettype($priceInfo) === 'object') {
							if ($info->type === 1) {
								$order['promoCode'] = $info->code;
								$order['promoCodeDiscount'] = $priceInfo->discount;
								$order['priceDiscount'] = $priceInfo->priceDiscount;
								$order['promoCodeDiscountPercent'] = $priceInfo->priceDiscountPercent;
								$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
							} else {
								$order['promoCode'] = $info->code;
								$order['promoCodeDiscount'] = $priceInfo->discount;
								$order['priceDiscount'] = $priceInfo->priceDiscount;
								$order['promoCodeDiscountPercent'] = $priceInfo->priceDiscountPercent;
								$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
							}
						}
						else {
							if ($priceInfo !== null && $priceInfo['priceDiscount'] !== 0) {
								$order['promoCode'] = $info->code;
								$order['promoCodeDiscount'] = $priceInfo['discount'];
								$order['priceDiscount'] = $priceInfo['priceDiscount'];
								$order['promoCodeDiscountPercent'] = $priceInfo['priceDiscountPercent'];
								$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
							}
						}
					}
				} else {
					if (gettype($priceInfo) === 'object') {
						$order['promoCodeDiscount'] = $priceInfo->discount;
						$order['priceDiscount'] = $priceInfo->priceDiscount;
						$order['promoCodeDiscountPercent'] = $priceInfo->priceDiscountPercent;
						$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
					}
					else {
						if ($priceInfo !== null && $priceInfo['priceDiscount'] !== 0) {
							$order['promoCodeDiscount'] = $priceInfo['discount'];
							$order['priceDiscount'] = $priceInfo['priceDiscount'];
							$order['promoCodeDiscountPercent'] = $priceInfo['priceDiscountPercent'];
							$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
						}
					}
				}
			} else {
				if (isset($order['promoCode'])) {
					if ($priceInfo !== null && $priceInfo['priceDiscount'] !== 0) {
						$order['promoCodeDiscount'] = $priceInfo['discount'];
						$order['priceDiscount'] = $priceInfo['priceDiscount'];
						$order['promoCodeDiscountPercent'] = $priceInfo['priceDiscountPercent'];
						$order['priceFull'] = $order['priceDiscount'] + ($order['deliveryIsFree'] ? 0 : $order['deliveryCost']);
					}
				}
			}
			if (isset($priceInfo) && isset($priceInfo->discountId)) {
				$order['discountId'] = $priceInfo->discountId;
				$order['discount'] = $priceInfo->discount;
				$order['priceDiscount'] = $priceInfo->priceDiscount;
				$order['discountPercent'] = $priceInfo->priceDiscountPercent;
			}
			$bonuses = null;
			$fortunewheelclients = new FortuneWheelClientsController($this->conn, 'fortunewheelclients');
			if (isset($order['clientId'])) {
				$bonuses = $fortunewheelclients->bonusesGet($order['clientId']);
				if ($bonuses) {
					for ($i = 0, $j = sizeof($bonuses); $i < $j; $i++) {
						if ($bonuses[$i]->freeDelivery) {
							$order['deliveryIsFree'] = 1;
							break;
						}
					}
				}
			}
			$priceFull = $order['price'];
			if ((int)(isset($order['priceDiscount']) && $order['priceDiscount'] !== 0))
				$priceFull = $order['priceDiscount'];
			$priceFull = $priceFull + ($isPickup === OrderPickupEnum::PICKUP ? 0 : (isset($order['deliveryIsFree']) && $order['deliveryIsFree'] === 0  ? $delivery->price : 0));
			if (isset($order['useBalance']))
				$priceFull = $priceFull - $order['useBalance'];
			$order['priceFull'] = (int)$priceFull;

			Logs::add(array('PRICE GET FINISH', $order), 'order');
			return $order;
		}

		public function updateItems($data) {
            Logs::add(array('ORDER UPDATE ITEMS START', $data['data']['items']), 'order');
            $orderitems = new OrderitemsController($this->conn, 'orderitems');
            $items = [];
            foreach ($data['data']['items'] as $item) {
                $id = $item['productId'];
                if (!isset($items[$id])) {
                    $items[$id] = $item;
                } else {
                    $items[$id]['quantity'] += $item['quantity'];
                }
            }
            $res = [];
            foreach ($items as $item) {
                $res[] = $orderitems->add(baseInfo::create(new orderitemInfo($item, true)));
            }
            Logs::add(array('ORDER UPDATE ITEMS FINISH', $res), 'order');
            return $res;
        }

		public function statusUpdate($data) {
			$orderId = isset($data['id']) ? (int)$data['id'] : 0;
			$status = isset($data['status']) ? (int)$data['status'] : 0;
			$orderInfo = new orderInfo();
			$orderInfo->status = $status;
			parent::update(array('data' => (array)$orderInfo, 'conditions' => array(array('k' => 'id', 'v' => $orderId))));
			$orderstatuses = new OrderstatusesController($this->conn, 'orderstatuses');
			$statusinfo = orderstatuInfo::create(0, $orderId, null, null, null, $status);
			$res = $orderstatuses->add(baseInfo::create($statusinfo));
			$events = new EventsController($this->conn, 'events');
			$events->add(array('data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res['id'], $dataNew = json_encode($statusinfo))));
		}

		public function addFull($data) {
			try {
				Logs::add(array('ORDER ADD FULL START', $data), 'order.raw');
				$d = $data['data'];
				$order = $d['order'];
				$items = array();
				foreach ($d['items'] as $i) array_push($items, new orderitemInfo($i, true));
				$order['isPickup'] = isset($order['isPickup']) ? (int)$order['isPickup'] : OrderPickupEnum::DELIVERY;
				$res = parent::add(array('data' => (array)$order));
				$events = new EventsController($this->conn, 'events');
				$order = new orderInfo($order, true);
				$order->id = (int)$res['id'];
				$events->add(array('userId' => $order->userId, 'data' => array('message' => 'Заказ в ручном режиме создан', 'type' => EventTypeEnum::ORDER, 'objectId' => $order->id, 'dataNew' => json_encode($order))));
				$orderstatuses = new OrderstatusesController($this->conn, 'orderstatuses');
				$info = orderstatuInfo::create(0, $order->id, null, $order->clientName, null, $order->status);
				$res2 = $orderstatuses->add(baseInfo::create($info));
				$events->add(array('userId' => $order->userId, 'data' => array('message' => 'Статус для заказа создан', 'type' => EventTypeEnum::ORDER_STATUS, 'objectId' => $res2['id'], 'dataNew' => json_encode($info))));
				if ($order->discountId !== 0) {
					$discounts = new DiscountClientsController($this->conn, 'discountclients');
					$info = discountclientInfo::create(0, $order->discountId, $order->clientId ? $order->clientId : null, $order->clientName, $order->id, $order->discount, $order->discountPercent);
					$res2 = $discounts->add(baseInfo::create($info));
					$events->add(array('userId' => $order->userId, 'data' => array('message' => 'Клиентская скидка создана', 'type' => EventTypeEnum::CLIENT_DISCOUNT, 'objectId' => $res2['id'], 'dataNew' => json_encode($info))));
				}
				$promoCodeId = isset($order->promoCode) && isset(['order']['promoCodeId']) ? (int)$d['order']['promoCodeId'] : 0;
				if ($promoCodeId !== 0) {
					$promocodeclients = new PromocodeclientsController($this->conn, 'promocodeclients');
					$info = promocodeclientInfo::create(0, $promoCodeId, $order->promoCode, $order->clientId ? $order->clientId : null, $order->clientName, $order->id, $order->promoCodeDiscount, $order->promoCodeDiscountPercent);
					$res2 = $promocodeclients->add(baseInfo::create($info));
					$events->add(array('userId' => $order->userId, 'data' => array('message' => 'Клиентский промокод создан', 'type' => EventTypeEnum::CLIENT_PROMOCODE, 'objectId' => $res2['id'], 'dataNew' => json_encode($info))));
				}
				$orderitems = new OrderitemsController($this->conn, 'orderitems');
				foreach ($items as $i) {
					$i->orderId = $order->id;
					$orderitems->add(baseInfo::create($i));
				}
				$transactions = new TransactionsController($this->conn, 'transactions');
				$info = transactionInfo::create(0, $order->clientId ? $order->clientId : null, $order->id, $order->priceFull, null, TransactionPaymentTypeEnum::OFFLINE, null, null, null, null, null, TransactionStatusEnum::ADD);
				$res2 = $transactions->add(baseInfo::create($info));
				$events->add(array('userId' => $order->userId, 'data' => array('message' => 'Транзакция создана', 'type' => EventTypeEnum::TRANSACTIOIN, 'objectId' => $res2['id'], 'dataNew' => json_encode($info))));
				Logs::add(array('ORDER ADD FULL FINISH', $res), 'order');
				return $res;
			} catch (Exception $e) {
				return $e->getMessage();
			}
		}

		//

		public function feedbackUpdate($data) {
			$orderId = isset($data['id']) ? (int)$data['id'] : 0;
			$feedback = isset($data['feedback']) ? $data['feedback'] : null;
			if ($orderId === 0) throw new ArgumentException('Order.feedbackUpdate OrderId empty');
			if ($feedback === null) throw new ArgumentException('Order.feedbackUpdate Feedback empty');
			$orderInfo = $this->byIdGet($orderId);
			if ($orderInfo === null) throw new NotFoundException(sprintf('Order.feedbackUpdate Order not found. ID: %s', $orderId));
			parent::update(array('data' => array('feedback' => $feedback), 'conditions' => array(array('k' => 'id', 'v' => $orderId))));
		}

		public function ratingUpdate($data) {
			$orderId = isset($data['id']) ? (int)$data['id'] : 0;
			$rating = isset($data['rating']) ? (int)$data['rating'] : null;
			if ($orderId === 0) throw new ArgumentException('Order.ratingUpdate OrderId empty');
			$orderInfo = $this->byIdGet($orderId);
			if ($orderInfo === null) throw new NotFoundException(sprintf('Order.ratingUpdate Order not found. ID: %s', $orderId));
			parent::update(array('data' => array('rating' => $rating), 'conditions' => array(array('k' => 'id', 'v' => $orderId))));
		}

		public function holidays($clientId) {
			date_default_timezone_set('Europe/Samara');
			$isbirthday = false;
			$clients = new ClientsController($this->conn, 'clients');
			$clientInfo = $clients->byIdGet(array('id' => $clientId));
			if ($clientInfo) {
				$birthday = $clientInfo->birthDay;
				$isbirthday = (int)date('d', $birthday) === (int)date('d') && (int)date('m', $birthday) === (int)date('m');
			}
			$clientscripts = new ClientScriptsController($this->conn, 'clientscripts');
			$res = $clientscripts->get();
			$weekday = date('N');
			$hour = (int)date('H');
			$day = date('d');
			$month = date('m');
			$currentscripts = array();
			if (sizeof($res) > 1) {
				// holidays
				for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
					if ($res[$i]->dates && $res[$i]->timeStart === 0 && $res[$i]->timeEnd === 0) {
						$isin = strrpos($res[$i]->dates, sprintf('%s.%s', $day, $month));
						if ($isin !== false) array_push($currentscripts, $res[$i]);
					}
				}
				// holidays dunner
				$isholiday = false;
				for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
					if ($res[$i]->dates && $res[$i]->timeStart !== 0 && $res[$i]->timeEnd !== 0) {
						$isin = strrpos($res[$i]->dates, sprintf('%s.%s', $day, $month));
						if ($isin !== false) {
							if ($hour >= $res[$i]->timeStart && $hour < $res[$i]->timeEnd) {
								$isholiday = true;
								array_push($currentscripts, $res[$i]);
							}
						}
					}
				}
				if (!$isholiday) {
					// weekday
					for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
						if ($res[$i]->weekDays && $res[$i]->timeStart === 0 && $res[$i]->timeEnd === 0) {
							$isin = strrpos($res[$i]->weekDays, sprintf('%s', $weekday));
							if ($isin !== false) array_push($currentscripts, $res[$i]);
						}
					}
					// weekday dunner
					for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
						if ($res[$i]->weekDays && $res[$i]->timeStart !== 0 && $res[$i]->timeEnd !== 0) {
							$isin = strrpos($res[$i]->weekDays, sprintf('%s', $weekday));
							if ($isin !== false) {
								if ($hour >= $res[$i]->timeStart && $hour < $res[$i]->timeEnd) array_push($currentscripts, $res[$i]);
							}
						}
					}
				}
				usort($currentscripts, function($a, $b) {
					return $a->priority < $b->priority;
				});
				$products = new ProductsController($this->conn, 'products');
				$productsList = $products->get();
				$clientscriptitems = new ClientScriptItemsController($this->conn, 'clientscriptitems');
				for ($i = 0, $j = sizeof($currentscripts); $i < $j; $i++) {
					$items = $clientscriptitems->byIdGetAll($currentscripts[$i]->id);
					for ($k = 0, $l = sizeof($items); $k < $l; $k++) {
						$clientscriptproducts = new ClientScriptProductsController($this->conn, 'clientscriptproducts');
						$complect = $clientscriptproducts->byIdGet($items[$k]->clientScriptProductId);
						$clientscriptproductsitems = new ClientscriptproductsitemsController($this->conn, 'clientscriptproductsitems');
						$products = $clientscriptproductsitems->byIdGetAll($complect->id);
						for ($x = 0, $y = sizeof($products); $x < $y; $x++) {
							$productId = $products[$x]->productId;
							$product = array_reduce($productsList, function ($carry, $item) use($productId) {
								return $carry === false && $item->id === $productId ? $item : $carry;
							}, false);
							$products[$x]->details = $product;
						}
						$complect->products = $products;
						$items[$k]->complect = $complect;
					}
					$currentscripts[$i]->items = $items;
				}
			}
			return $currentscripts;
		}

		public function offers($clientId) {
			$res = parent::get(array('conditions' => array(array('k' => 'clientId', 'v' => $clientId),array('k' => 'status', 'v' => OrderStatusEnum::ARCHIVE)), 'orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC)), 'limits' => array(11)));
			$lastorder = isset($res[0]) ? $res[0] : array();
			$orderitems = new OrderitemsController($this->conn, 'orderitems');
			$arr = array();
			$offers = array();
			if (sizeof($res) > 1) {
				$products = new ProductsController($this->conn, 'products');
				$productsList = $products->get();
				$sections = new SectionsController($this->conn, 'sections');
				$sectionsList = $sections->get();
				for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
					$items = $orderitems->get(array('conditions' => array(array('k' => 'orderId', 'v' => $res[$i]->id))));
					for ($k = 0, $m = sizeof($items); $k < $m; $k++) {
						if ($items[$k]->price === 0) continue;
						$sectionId = $items[$k]->sectionId;
						$productId = $items[$k]->productId;
						$price = $items[$k]->price * ($items[$k]->quantity || 1);
						if (isset($arr[$sectionId])) {
							if (isset($arr[$sectionId][$productId])) {
								$arr[$sectionId][$productId] = $arr[$sectionId][$productId] + $price;
								continue;
							}
						}
						$arr[$sectionId][$productId] = $price;
					}
				}
				foreach ($arr as $k => $v) {
					arsort($v);
					$arr[$k] = $v;
				}
				foreach ($arr as $k => $v) {
					$arr = array();
					foreach ($v as $productId => $total) {
						$product = array_reduce($productsList, function ($carry, $item) use($productId) {
							return $carry === false && $item->id === $productId && !$item->additive ? $item : $carry;
						}, false);
						if ($product && $product->status === CommonStatusEnum::ACTIVE) {
							$product->total = $total;
							if (isset($product->image2)) {
								if ($product->imageMain === 2) {
									$img = $product->image;
									$product->image = $product->image2;
									$product->image2 = $img;
								}
							}
							array_push($arr, $product);
						}
					}
					$sectionId = $k;
					$section = array_reduce($sectionsList, function ($carry, $item) use($sectionId) {
						return $carry === false && $item->id === $sectionId ? $item : $carry;
					}, false);
					if ($section && sizeof($arr)) {
						$section->products = $arr;
						array_push($offers, $section);
					}
				}
			}
			return $offers;
			//return array('lastorder' => $lastorder, 'orders' => $arr);
		}

		public function reportOnline($data) {
			$amount = $this->controller->reportOnline($data['areaId'], $data['dayShiftId']);
			Logs::add(null);
			return $amount;
		}

		public function deferredGet($data) {
			$start = isset($data['start']) ? $data['start'] : null;
			$end = isset($data['end']) ? $data['end'] : null;
			$amount = $this->controller->deferredGet($start, $end);
			Logs::add(null);
			return $amount;
		}

		// statistics

		public function statisticGet($data) {
			$start = isset($data['start']) ? $data['start'] : strtotime('today', time());
			$end = isset($data['end']) ? $data['end'] : time();
			$res = $this->controller->statisticGet($start, $end);
			Logs::add(null);
			return $res;
		}

		public function popularProductsGet($data) {
			$start = isset($data['start']) ? strtotime('today', time()) : strtotime('-1 months', time());
			$res = $this->controller->popularProductsGet($start);
			Logs::add(null);
			return $res;
		}

		public function popularProductsAllGet($data) {
			$res = $this->controller->popularProductsAllGet($data['areaId'], $data['dayShiftId']);
			Logs::add(null);
			return $res;
		}

		public function popularProductsOldGet($data) {
			$areaId =  $data['areaId'];
			$start = isset($data['start']) ? $data['start'] : null;
			$end = isset($data['end']) ? $data['end'] : null;
			$res = $this->controller->popularProductsOldGet($areaId, $start, $end);
			Logs::add(null);
			return $res;
		}

		// competitions

		public function leadersGet() {
			$count = $this->controller->leadersCountGet();
			$amount = $this->controller->leadersAmountGet();
			Logs::add(null);
			return array('count' => $count, 'amount' => $amount);
		}

		// functions

		private function priceCalc($data) {
			$price = isset($data['price']) ? $data['price'] : null;
			if (is_null($price)) return null;
			$clientId = isset($data['clientId']) ? $data['clientId'] : 0;
			$promoCode = isset($data['code']) ? $data['code'] : null;
			$promocodes = new PromoCodesController($this->conn, 'promocodes');
			$promo = $promocodes->check($data);
			$discount = 0;
			$priceDiscount = 0;
			$priceDiscountPercent = 0;
			$prefix = '';
			$discountName = '';
			if ($promo) {
				if (isset($promo->discount) && $promo->discount < $price) {
					$discount = $promo->discount;
					$priceDiscount = $price - $discount;
					$prefix = " -$promo->discount ₽";
				}
				else if (isset($promo->discountPercent)) {
					$discount = ceil(($price * $promo->discountPercent) / 100);
					$priceDiscount = $price - $discount;
					$priceDiscountPercent = $promo->discountPercent;
					$prefix = " -$priceDiscountPercent% ($discount ₽)";
				}
				if ($discount !== 0) {
					$discountName = "промокод $prefix";
					return array('discount' => $discount, 'priceDiscount' => $priceDiscount, 'discountName' => $discountName, 'priceDiscountPercent' => $priceDiscountPercent);
				}
			} else {
				$clientpromocodes = new ClientPromoCodesController($this->conn, 'clientpromocodes');
				$promo = $clientpromocodes->checkPersonal($data);
				if ($promo) {
					$discount = $promo->discount;
					$type = $promo->type;
					if ($type === 1) {
						$d = ceil(($price * $promo->discount) / 100);
						$discountName = "промокод -" . $discount . "% (" . $d . "₽)";
						$priceDiscountPercent = $discount;
						$discount = $d;
					} else {
						$discountName = "промокод -" . $discount . "₽";
						$priceDiscountPercent = $discount;
					}
					$priceDiscount = $price - $discount;
					$res = [
						'discountName' => $discountName,
						'discount' => $discount,
						'priceDiscount' => $priceDiscount,
						'priceDiscountPercent' => $priceDiscountPercent
					];
					if ($discount !== 0) {
						return $res;
					}
				}
			}
			$discounts = new DiscountsController($this->conn, 'discounts');
			$disc = $discounts->get();
			foreach ($disc as $v) {
				$pd = 0;
				$d = 0;
				if ($v->conditionTimeStart && $v->conditionTimeEnd && ($v->conditionAmount !== 0 && $price >= $v->conditionAmount)) {
					if ($this->timeCheck($v)) {
						$pd = $this->priceDiscountGet($v, $price);
						$d = $this->discountGet($v, $price);
					}
				}
				else if ($v->conditionAmount !== 0 && $price >= $v->conditionAmount) {
					$pd = $this->priceDiscountGet($v, $price);
					$d = $this->discountGet($v, $price);
				}
				else if ($v->conditionTimeStart && $v->conditionTimeEnd) {
					if ($this->timeCheck($v)) {
						$pd = $this->priceDiscountGet($v, $price);
						$d = $this->discountGet($v, $price);
					}
				}
				if (($priceDiscount === 0 && $pd > $priceDiscount) || ($pd > 0 && $pd < $priceDiscount)) {
					$priceDiscount = $pd;
					$discount = $d;
					$discountId = $v->id;
					$discountName = $v->name;
				}
			}
 			return json_decode(json_encode(array('discount' => $discount, 'priceDiscount' => $priceDiscount, 'discountName' => $discountName, 'discountId' => isset($discountId) ? $discountId : null, 'priceDiscountPercent' => $priceDiscountPercent)), FALSE);
		}

		private function discountGet($discount, $price) {
			if ($discount->discount) return $discount->discount;
			else if ($discount->discountPercent) return ceil(($price * $discount->discountPercent) / 100);
			return 0;
		}
		private function priceDiscountGet($discount, $price) {
			if ($discount->discount) return $price - $discount->discount;
			else if ($discount->discountPercent) return $price - $this->discountGet($discount, $price);
			return 0;
		}
		private function timeCheck($discount) {
			date_default_timezone_set('Europe/Samara');
			$start = str_replace(':', '', $discount->conditionTimeStart);
			$end = str_replace(':', '', $discount->conditionTimeEnd);
			$time = (int)date('H') * 100 + (int)date('i');
			return $time >= $start && $time < $end;
		}

		private function quantityGet($id, $arr) {
			for ($i = 0, $j = sizeof($arr); $i < $j; $i++) {
				if ($arr[$i]->id === $id) return isset($arr[$i]->quantity) ? $arr[$i]->quantity : 1;
			}
			return 1;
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

		private function scoringCheck($order) {
			$clients = new ClientsController($this->conn, 'clients');
			$clientInfo = $clients->byIdGet(array('id' => $order->clientId));
			if ($clientInfo === null) return false;
			if ($order->priceFull >= 3000) return false;
			$blacklist = new ClientblacklistsController($this->conn, 'clientblacklists');
			$blacklistInfo = $blacklist->get(array('conditions' => array(array('k' => 'phone', 'v' => $order->phone),array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE))));
			if ($blacklistInfo === null || sizeof($blacklistInfo)) return false;
			return true;
		}

	}

?>