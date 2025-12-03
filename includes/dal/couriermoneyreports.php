<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'couriermoneyreport.php';

	class CouriermoneyreportsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM couriermoneyreports' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'couriermoneyreportInfo');
		}

		public function add(couriermoneyreportInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO couriermoneyreports ( AreaId, CourierId, CourierName, Amount, OperationId, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->courierId) ? $data->courierId : NULL) . ', ' . parent::quote(isset($data->courierName) ? $data->courierName : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', ' . parent::value(isset($data->operationId) ? $data->operationId : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(couriermoneyreportInfo $data, $conditions) {
			$this->conn->prepare('UPDATE couriermoneyreports SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM couriermoneyreports' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/couriermoneyreports.php';

?>