<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'refuserorder.php';

	class RefuserordersBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM refuserorders' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'refuserorderInfo');
		}

		public function add(refuserorderInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO refuserorders ( RefUserId, ClientId, ClientName, OrderId, Price, Percent, Amount, DateCreate ) VALUES ( ' . parent::value(isset($data->refUserId) ? $data->refUserId : NULL) . ', ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->clientName) ? $data->clientName : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', ' . parent::value(isset($data->percent) ? $data->percent : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(refuserorderInfo $data, $conditions) {
			$this->conn->prepare('UPDATE refuserorders SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM refuserorders' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/refuserorders.php';

?>