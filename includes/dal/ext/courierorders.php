<?php

	require_once __ENUMS		. 'commonstatus.php';

	class Courierorders extends CourierordersBase {

		public function byCourierGet($id) {
			list($start, $end) = helper::dayStartEndGet();
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM courierorders WHERE DateCreate > %s AND DateCreate < %s AND UserId = %s', $start, $end, $id));
			$stmt->execute();
			return parent::set($stmt, true, 'courierorderInfo');
		}

		public function historyGet($id) {
			// last 4 months
			$start = strtotime('-4 months', time());
			$end = time();
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM courierorders WHERE UserId = %s AND Status = %s AND DateCreate >= %s AND DateCreate <= %s ORDER BY Id DESC', $id, CommonStatusEnum::IN_ACTIVE, $start, $end));
			// all
			//$stmt = $this->conn->prepare(sprintf('SELECT * FROM courierorders WHERE UserId = %s AND Status = %s ORDER BY Id DESC', $id, CommonStatusEnum::IN_ACTIVE));
			$stmt->execute();
			return parent::set($stmt, true, 'courierorderInfo');
		}

		public function todayGet($id) {
			$start = strtotime('today', time());
			$end = time();
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM courierorders WHERE UserId = %s AND Status = %s AND DateCreate >= %s AND DateCreate <= %s ORDER BY Id DESC', $id, CommonStatusEnum::IN_ACTIVE, $start, $end));
			$stmt->execute();
			return parent::set($stmt, true, 'courierorderInfo');
		}

	}

?>