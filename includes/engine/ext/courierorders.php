<?php

	require_once __ENGINE			. 'events.php';
	require_once __ENGINE			. 'orders.php';
	require_once __ENGINE			. 'orderstatuses.php';
	require_once __ENGINE			. 'users.php';

	require_once __ENUMS			. 'commonstatus.php';
	require_once __ENUMS			. 'userstatus.php';
	require_once __ENUMS			. 'usertype.php';
	require_once __ENUMS			. 'eventtype.php';
	require_once __ENUMS			. 'orderstatus.php';

	class CourierordersController extends CourierordersBaseController {

		public function accept($data) {
			$this->statusUpdate($data, OrderStatusEnum::COURIER_IN_ROUTE, array(OrderStatusEnum::COURIER_DONE, OrderStatusEnum::FINISH, OrderStatusEnum::REFUND, OrderStatusEnum::CANCEL, OrderStatusEnum::HOLD, OrderStatusEnum::HIDE, OrderStatusEnum::ARCHIVE, OrderStatusEnum::ROBOT_PREPARE, OrderStatusEnum::KIOSK_PREPARE), false, 'CourierOrders.Accept');
		}

		public function oldFinish($data) {
			$this->statusUpdate($data, OrderStatusEnum::COURIER_DONE, array(OrderStatusEnum::REFUND, OrderStatusEnum::CANCEL, OrderStatusEnum::HOLD, OrderStatusEnum::HIDE, OrderStatusEnum::ROBOT_PREPARE, OrderStatusEnum::KIOSK_PREPARE), true, 'CourierOrders.OldFinish');
		}

		public function finish($data) {
			$this->statusUpdate($data, OrderStatusEnum::COURIER_DONE, array(OrderStatusEnum::COURIER_WAIT, OrderStatusEnum::COURIER_ACCEPTED, OrderStatusEnum::FINISH, OrderStatusEnum::REFUND, OrderStatusEnum::CANCEL, OrderStatusEnum::HOLD, OrderStatusEnum::HIDE, OrderStatusEnum::ARCHIVE, OrderStatusEnum::ROBOT_PREPARE, OrderStatusEnum::KIOSK_PREPARE), true, 'CourierOrders.Finish');
		}

		public function byCourierGet($id) {
			$res = $this->ordersGet($this->controller->byCourierGet($id));
			Logs::add(null);
			return $res;
		}

		public function byCourierGetAll($ids) {
			$orders = [];
			foreach ($ids as $id) {
				$res = $this->byCourierGet($id);
				if (!empty($res))
					$orders[$id]['data'][] = $res;
				else 
					$orders[$id]['data'][] = [];
			}
			Logs::add(null);
			return $orders;
		}

		public function historyGet($id) {
			$res = $this->ordersGet($this->controller->historyGet($id));
			Logs::add(null);
			return $res;
		}

		public function todayGet($id) {
			$res = $this->ordersGet($this->controller->todayGet($id));
			Logs::add(null);
			return $res;
		}

		// functions

		private function statusUpdate($data, $status, $statuses, $isselfupdate, $method) {
			$events = new EventsController($this->conn, 'events');
			$orderId = (int)$data['id'];
			$userId = (int)$data['userId'];
			$users = new UsersController($this->conn, 'users');
			$res = $users->get(array('conditions' => array(
					array('k' => 'id', 'v' => $userId),
					array('k' => 'type', 'v' => UserTypeEnum::COURIER),
					array('k' => 'status', 'v' => UserStatusEnum::ACTIVE))));
			if ($res === null || sizeof($res) === 0) {
				Logs::add(sprintf('%s. Courier not found for OrderId: %s, UserId: %s', $method, $orderId, $userId));
				$events->add(array('data' => array('message' => "Попытка смены статуса заказа курьером. Пользователь не найден. ID: $userId", 'type' => EventTypeEnum::ORDER)));
				return null;
			}
			$userInfo = $res[0];
			$orders = new OrdersController($this->conn, 'orders');
			$orderInfo = $orders->byIdGet($orderId);
			if ($orderInfo === null) {
				Logs::add(sprintf('%s. Order not found for OrderId: %s', $method, $orderId));
				$events->add(array('data' => array('userId' => $userInfo->id, 'message' => "Попытка смены статуса заказа курьером. Заказ не найден. ID: $orderId", 'type' => EventTypeEnum::ORDER)));
				return;
			}
			if ($isselfupdate) {
				$order = new courierorderInfo();
				$order->status = CommonStatusEnum::IN_ACTIVE;
				parent::update(baseInfo::create($order, array(baseConditionInfo::create('orderId', $orderInfo->id))));
			}
			$events->add(array('data' => array('userId' => $userInfo->id, 'message' => "Смена статуса заказа курьером на $status", 'type' => EventTypeEnum::ORDER)));
			if (in_array($orderInfo->status, $statuses)) {
				Logs::add(sprintf('%s. Wrong order status for OrderId: %s, Status: %s', $method, $orderId, $orderInfo->status));
				$events->add(array('data' => array('userId' => $userInfo->id, 'message' => "Попытка смены статуса заказа курьером. Статус заказа $orderInfo->status", 'type' => EventTypeEnum::ORDER)));
				return;	
			}
			$statusInfo = new orderStatuInfo();
			$statusInfo->orderId = $orderInfo->id;
			$statusInfo->userId = $userInfo->id;
			$statusInfo->userName = $userInfo->name;
			$statusInfo->status = $status;
			$orderstatuses = new OrderStatusesController($this->conn, 'orderstatuses');
			$orderstatuses->add(baseInfo::create($statusInfo));
			$order = new orderInfo();
			$order->status = $status;
			if ($orderInfo->status !== OrderStatusEnum::ARCHIVE || $orderInfo->status !== OrderStatusEnum::FINISH) {
				$orders->update(baseInfo::create($order, array(baseConditionInfo::create('id', $orderInfo->id))));
			}
		}

		private function ordersGet($courierOrders) {
			if ($courierOrders) {
				$orders = new OrdersController($this->conn, 'orders');
				for ($i = 0, $j = sizeof($courierOrders); $i < $j; $i++) {
					$courierOrders[$i]->order = $orders->byIdGet($courierOrders[$i]->orderId);
				}
			}
			return $courierOrders;
		}

	}

?>