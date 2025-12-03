<?php

	require_once __ENGINE		. 'orders.php';

	require_once __ENUMS		. 'ordermoneyreportsstatus.php';
	require_once __ENUMS		. 'orderpaid.php';

	class OrdermoneyreportsController extends OrdermoneyreportsBaseController {

		public function inWorkGet($areaId) {
			$res = parent::get(array('conditions' => array(array('k' => 'areaId', 'v' => $areaId), array('k' => 'status', 'v' => OrderMoneyReportsStatusEnum::IN_WORK)), 'orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC))));
			$orders = new OrdersController($this->conn, 'orders');
			for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
				$o = $orders->byIdGet($res[$i]->orderId);
				$res[$i]->order = $o;
			}
			Logs::add(null);
			return $res;
		}

		public function inWorkCourierGet($areaId, $dayShiftId, $courierId) {
			$res = parent::get(array('conditions' => array(array('k' => 'areaId', 'v' => $areaId), array('k' => 'courierId', 'v' => $courierId), array('k' => 'dayShiftId', 'v' => $dayShiftId), array('k' => 'isPaid', 'v' => OrderPaidEnum::NOT_PAID))));
			$orders = new OrdersController($this->conn, 'orders');
			for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
				if ($res[$i]->isOnline === 0) {
					$o = $orders->byIdGet($res[$i]->orderId);
					$res[$i]->order = $o;
				}
			}
			Logs::add(null);
			return $res;
		}

		public function byOrderId($orderId) {
			$res = parent::get(array('conditions' => array(array('k' => 'orderId', 'v' => $orderId))));
			Logs::add(null);
			return $res;
		}

	}

?>