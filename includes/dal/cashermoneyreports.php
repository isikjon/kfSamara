<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'cashermoneyreport.php';

	class CashermoneyreportsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM cashermoneyreports' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'cashermoneyreportInfo');
		}

		public function add(cashermoneyreportInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO cashermoneyreports ( AreaId, DayShiftId, UserId, UserName, Amount, OperationId, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->userName) ? $data->userName : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', ' . parent::value(isset($data->operationId) ? $data->operationId : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(cashermoneyreportInfo $data, $conditions) {
			$this->conn->prepare('UPDATE cashermoneyreports SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM cashermoneyreports' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/cashermoneyreports.php';

?>