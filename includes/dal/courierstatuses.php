<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'courierstatu.php';

	class CourierstatusesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM courierstatuses' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'courierstatuInfo');
		}

		public function add(courierstatuInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO courierstatuses ( AreaId, UserId, OrderId, Latitude, Longitude, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->latitude) ? $data->latitude : NULL) . ', ' . parent::value(isset($data->longitude) ? $data->longitude : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(courierstatuInfo $data, $conditions) {
			$this->conn->prepare('UPDATE courierstatuses SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM courierstatuses' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/courierstatuses.php';

?>