<?php

	require_once __ENGINE		. 'couriermoneyreports.php';
	require_once __ENGINE		. 'ordermoneyreports.php';
	require_once __ENGINE		. 'orders.php';
	require_once __ENGINE		. 'dayshifts.php';
	require_once __ENGINE		. 'users.php';

	require_once __ENUMS		. 'userstatus.php';
	require_once __ENUMS		. 'usertype.php';


	class CouriermoneyreportsController extends CouriermoneyreportsBaseController {

		public function byCouriersGet($ids) {
			$output = array();
			for ($k = 0, $l = sizeof($ids); $k < $l; $k++) {
				$courierId = $ids[$k];
				$couriers = new UsersController($this->conn, 'users');
				$res = $couriers->byIdGet($courierId);
				if (is_null($res)) continue;
				if ($res->type !== UserTypeEnum::COURIER) continue;
				if ($res->status !== UserStatusEnum::ACTIVE) continue;
				$dayshifts = new DayshiftsController($this->conn, 'dayshifts');
				$ds = $dayshifts->activeGet();
				$dayShiftId = 0;
				for ($i = 0, $j = sizeof($ds); $i < $j; $i++) {
					if ($ds[$i]->areaId === $res->areaId) {
						$dayShiftId = $ds[$i]->id;
						break;
					}
				}
				$ordermoneyreports = new OrderMoneyReportsController($this->conn, 'ordermoneyreports');
				$orders = $ordermoneyreports->inWorkCourierGet($res->areaId, $dayShiftId, $res->id);
				$sum = 0;
				for ($i = 0, $j = sizeof($orders); $i < $j; $i++) {
					if (isset($orders[$i]->order))
						$sum += $orders[$i]->order->surrender ? $orders[$i]->order->surrender : $orders[$i]->order->priceFull;
				}
				$sumdate = 0;
				$orders = new OrdersController($this->conn, 'orders');
				$deferredOrders = $orders->deferredGet(null, null);
				if (sizeof($deferredOrders)) {
					for ($i = 0, $j = sizeof($deferredOrders); $i < $j; $i++) {
						if ($deferredOrders[$i]->isPaid === 0 && $deferredOrders[$i]->isTerminal === 0 && $deferredOrders[$i]->courierId === $courierId)
							$sumdate += $deferredOrders[$i]->surrender ? $deferredOrders[$i]->surrender : $deferredOrders[$i]->priceFull;
					}
				}
				$sum = $sum + $sumdate;
				$day = strtotime('today', time());
				$couriermoneyreports = new CourierMoneyReportsController($this->conn, 'couriermoneyreports');
				$reports = $couriermoneyreports->get(array('conditions' => array(array('k' => 'areaId', 'v' => $res->areaId), array('k' => 'courierId', 'v' => $res->id), array('k' => 'dateCreate', 'v' => $day, 'op' => BaseConditionOperationTypeEnum::MORE))));
				$sumold = 0;
				for ($i = 0, $j = sizeof($reports); $i < $j; $i++)
					$sumold += $reports[$i]->amount;
				if ($sum === 0) {
					array_push($output, array('id' => $courierId, 'amount' => 0));
					continue;
				}
				$sum = $sum - $sumold;
				if ($sum === 0) {
					array_push($output, array('id' => $courierId, 'amount' => 0));
					continue;
				}
				array_push($output, array('id' => $courierId, 'amount' => $sum));
			}
			return $output;
		}

	}

?>