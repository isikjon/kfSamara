<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'orderprint.php';

	class OrderprintsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM orderprints' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'orderprintInfo');
		}

		public function add(orderprintInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO orderprints ( AreaId, DayShiftId, OrderId, Status, Description, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(orderprintInfo $data, $conditions) {
			$this->conn->prepare('UPDATE orderprints SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM orderprints' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/orderprints.php';

?>