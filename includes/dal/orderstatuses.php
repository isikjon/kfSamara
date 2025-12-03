<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'orderstatu.php';

	class OrderstatusesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM orderstatuses' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'orderstatuInfo');
		}

		public function add(orderstatuInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO orderstatuses ( OrderId, UserId, UserName, Description, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->userName) ? $data->userName : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(orderstatuInfo $data, $conditions) {
			$this->conn->prepare('UPDATE orderstatuses SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM orderstatuses' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/orderstatuses.php';

?>