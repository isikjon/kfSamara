<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'ordermoneyreport.php';

	class OrdermoneyreportsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM ordermoneyreports' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'ordermoneyreportInfo');
		}

		public function add(ordermoneyreportInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO ordermoneyreports ( AreaId, DayShiftId, CourierId, CourierName, UserId, UserName, OrderId, OrderAmount, OrderAmountFinal, IsOnline, IsPaid, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::value(isset($data->courierId) ? $data->courierId : NULL) . ', ' . parent::quote(isset($data->courierName) ? $data->courierName : NULL) . ', ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->userName) ? $data->userName : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->orderAmount) ? $data->orderAmount : NULL) . ', ' . parent::value(isset($data->orderAmountFinal) ? $data->orderAmountFinal : NULL) . ', ' . parent::value(isset($data->isOnline) ? $data->isOnline : NULL) . ', ' . parent::value(isset($data->isPaid) ? $data->isPaid : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(ordermoneyreportInfo $data, $conditions) {
			$this->conn->prepare('UPDATE ordermoneyreports SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM ordermoneyreports' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/ordermoneyreports.php';

?>