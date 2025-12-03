<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'courierrout.php';

	class CourierroutesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM courierroutes' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'courierroutInfo');
		}

		public function add(courierroutInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO courierroutes ( UserId, OrderId, Latitude, Longitude, DateCreate ) VALUES ( ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->latitude) ? $data->latitude : NULL) . ', ' . parent::value(isset($data->longitude) ? $data->longitude : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(courierroutInfo $data, $conditions) {
			$this->conn->prepare('UPDATE courierroutes SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM courierroutes' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/courierroutes.php';

?>