<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'courierorder.php';

	class CourierordersBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM courierorders' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'courierorderInfo');
		}

		public function add(courierorderInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO courierorders ( UserId, UserName, Phone, OrderId, Amount, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->userName) ? $data->userName : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(courierorderInfo $data, $conditions) {
			$this->conn->prepare('UPDATE courierorders SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM courierorders' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/courierorders.php';

?>