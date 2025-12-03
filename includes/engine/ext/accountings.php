<?php

	require_once __ENGINE		. 'accountingdetails.php';
	require_once __ENGINE		. 'orders.php';

	require_once __ENUMS		. 'accountingdirection.php';
	require_once __ENUMS		. 'accountingtype.php';
	require_once __ENUMS		. 'commonstatus.php';

	class AccountingsController extends AccountingsBaseController {

		public function byOrderIdGet($orderId) {
			$res = $this->controller->byOrderIdGet($orderId);
			Logs::add(null);
			return $res;
		}

		public function byUserIdsGet($ids) {
			$ids = isset($ids) ? join($ids, ',') : null;
			$res = $ids === null ? array() : $this->controller->byUserIdsGet($ids);
			Logs::add(null);
			return $res;
		}

		public function finishGet($data) {
			$res = $this->reportGet($data, CommonStatusEnum::IN_ACTIVE);
			Logs::add(null);
			return $res;
		}

		public function inWorkGet($data) {
			$res = $this->reportGet($data, CommonStatusEnum::ACTIVE);
			Logs::add(null);
			return $res;
		}

		public function finishOldGet($data) {
			$res = $this->reportOldGet($data, CommonStatusEnum::IN_ACTIVE);
			Logs::add(null);
			return $res;
		}

		public function inWorkOldGet($data) {
			$res = $this->reportOldGet($data, CommonStatusEnum::ACTIVE);
			Logs::add(null);
			return $res;
		}

		public function logistClose($data) {
			$areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
			$dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
			if ($areaId === 0) throw new NotFoundException('Area empty');
			if ($dayShiftId === 0) throw new NotFoundException('DayShift empty');
			$conditions = array(
				array('k' => 'areaId', 'v' => $areaId),
				array('k' => 'direction', 'v' => AccountingDirectionEnum::CREDIT),
				array('k' => 'type', 'v' => AccountingTypeEnum::COURIER),
				array('k' => 'status', 'v' => CommonStatusEnum::IN_ACTIVE),
				array('k' => 'dayShiftId', 'v' => $dayShiftId),
				array('k' => 'dayShiftIdFinish', 'v' => $dayShiftId, 'con' => BaseConcatinationTypeEnum::CON_OR)
			);
			$res = parent::get(array('conditions' => $conditions));
			$total = 0;
			if (sizeof($res)) {
				for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
					if ($res[$i]->isManual)
						$total += $res[$i]->amountFull;
				}
			}
			Logs::add(null);
			return $total;
		}


		// private functions
		private function reportOldGet($data, $status) {
			$areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
			$dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
			if ($areaId === 0) throw new NotFoundException('Area empty');
			if ($dayShiftId === 0) throw new NotFoundException('DayShift empty');
			$conditions = array(
				array('k' => 'areaId', 'v' => $areaId),
				array('k' => 'dayShiftId', 'v' => $dayShiftId, 'op' => BaseConditionOperationTypeEnum::NOT_EQUAL),
				array('k' => 'direction', 'v' => AccountingDirectionEnum::CREDIT),
				array('k' => 'type', 'v' => AccountingTypeEnum::COURIER),
				array('k' => 'status', 'v' => $status)
			);
			if ($status === CommonStatusEnum::IN_ACTIVE)
			 	array_push($conditions, array('k' => 'dayShiftIdFinish', 'v' => $dayShiftId));
			$res = parent::get(array('conditions' => $conditions));
			$total = 0;
			if (sizeof($res)) {
				$orders = new OrdersController($this->conn, 'orders');
				$r = array();
				for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
					$order = $orders->byIdGet($res[$i]->orderId);
					if ($order === null) continue;
					// заказ на дату, когда другая смена
					// пример заказов: 655203,655126
					if ($order->date > 0) {
						// 655203
						// создан на дату в пределах смены
						$now = strtotime(date('Y-m-d 00:00:00'));
						if ($order->date > $now) continue;
					}
					array_push($r, $res[$i]);
				}
				//if (sizeof($r)) $res = $r;
				$res = $r;
				$accountingdetails = new AccountingdetailsController($this->conn, 'accountingdetails');
				for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
					if ($status === CommonStatusEnum::IN_ACTIVE) {
						if ($res[$i]->isManual) continue;
						$details = $accountingdetails->get(array('conditions' => array(array('k' => 'accountId', 'v' => $res[$i]->id))));
						if (sizeof($details)) {
							$sum = array_reduce($details, function($r, $a) {
								return $r + $a->amount;
							});
							$total += $sum;
							continue;
						}
					}
					if ($status === CommonStatusEnum::ACTIVE) {
						$total += $res[$i]->debt;
					}
				}
			}
			Logs::add(null);
			return $total;
		}
		private function reportGet($data, $status) {
			$areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
			$dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
			if ($areaId === 0) throw new NotFoundException('Area empty');
			if ($dayShiftId === 0) throw new NotFoundException('DayShift empty');
			$conditions = array(
				array('k' => 'areaId', 'v' => $areaId),
				array('k' => 'direction', 'v' => AccountingDirectionEnum::CREDIT),
				array('k' => 'type', 'v' => AccountingTypeEnum::COURIER)
			);
			if ($status === CommonStatusEnum::IN_ACTIVE) {
				array_push($conditions, array('k' => 'dayShiftId', 'v' => $dayShiftId));
				array_push($conditions, array('k' => 'dayShiftIdFinish', 'v' => $dayShiftId, 'con' => BaseConcatinationTypeEnum::CON_OR));
			}
			if ($status === CommonStatusEnum::ACTIVE)
				array_push($conditions, array('k' => 'status', 'v' => $status));
			$res = parent::get(array('conditions' => $conditions));
			$total = 0;
			if (sizeof($res)) {
				$accountingdetails = new AccountingdetailsController($this->conn, 'accountingdetails');
				for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
					if ($status === CommonStatusEnum::IN_ACTIVE) {
						if ($res[$i]->isManual) continue;
						$details = $accountingdetails->get(array('conditions' => array(array('k' => 'accountId', 'v' => $res[$i]->id))));
						if (sizeof($details)) {
							$sum = array_reduce($details, function($r, $a) {
								return $r + $a->amount;
							});
							if ($res[$i]->status === CommonStatusEnum::ACTIVE) {
								if ($res[$i]->debt > 0) $total += $sum;
								continue;
							}
							$total += $sum;
							continue;
						}
						continue;
					}
					$total += $res[$i]->debt;
				}
			}
			Logs::add(null);
			return $total;
		}
	
	}

?>