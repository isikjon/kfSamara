<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'area.php';

	class AreasBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM areas' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'areaInfo');
		}

		public function add(areaInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO areas ( id, Name, Description, Address, Latitude, Longitude, Phone, WorkTime, DeliveryTime, PickupTime, Area, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->id) ? $data->id : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->address) ? $data->address : NULL) . ', ' . parent::value(isset($data->latitude) ? $data->latitude : NULL) . ', ' . parent::value(isset($data->longitude) ? $data->longitude : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::quote(isset($data->workTime) ? $data->workTime : NULL) . ', ' . parent::quote(isset($data->deliveryTime) ? $data->deliveryTime : NULL) . ', ' . parent::quote(isset($data->pickupTime) ? $data->pickupTime : NULL) . ', ' . parent::quote(isset($data->area) ? $data->area : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(areaInfo $data, $conditions) {
			$this->conn->prepare('UPDATE areas SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM areas' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/areas.php';

?>