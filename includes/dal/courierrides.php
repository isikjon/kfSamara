<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'courierrid.php';

	class CourierridesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM courierrides' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'courierridInfo');
		}

		public function add(courierridInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO courierrides ( UserId, OrderId, Duration, DurationTraffic, Distance, ForecastTime, ForecastDelay, ForecastDate, Data, DateCreate ) VALUES ( ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->duration) ? $data->duration : NULL) . ', ' . parent::value(isset($data->durationTraffic) ? $data->durationTraffic : NULL) . ', ' . parent::value(isset($data->distance) ? $data->distance : NULL) . ', ' . parent::value(isset($data->forecastTime) ? $data->forecastTime : NULL) . ', ' . parent::value(isset($data->forecastDelay) ? $data->forecastDelay : NULL) . ', ' . parent::value(isset($data->forecastDate) ? $data->forecastDate : NULL) . ', ' . parent::quote(isset($data->data) ? $data->data : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(courierridInfo $data, $conditions) {
			$this->conn->prepare('UPDATE courierrides SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM courierrides' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/courierrides.php';

?>