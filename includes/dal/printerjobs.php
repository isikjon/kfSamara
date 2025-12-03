<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'printerjob.php';

	class PrinterjobsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM printerjobs' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'printerjobInfo');
		}

		public function add(printerjobInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO printerjobs ( AreaId, DayShiftId, Description, Data, Type, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->data) ? $data->data : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(printerjobInfo $data, $conditions) {
			$this->conn->prepare('UPDATE printerjobs SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM printerjobs' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/printerjobs.php';

?>