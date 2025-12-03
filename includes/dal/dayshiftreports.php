<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'dayshiftreport.php';

	class DayshiftreportsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM dayshiftreports' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'dayshiftreportInfo');
		}

		public function add(dayshiftreportInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO dayshiftreports ( DayShiftId, AreaId, Date, Data, DataFull, DateCreate ) VALUES ( ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->date) ? $data->date : NULL) . ', ' . parent::quote(isset($data->data) ? $data->data : NULL) . ', ' . parent::quote(isset($data->dataFull) ? $data->dataFull : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(dayshiftreportInfo $data, $conditions) {
			$this->conn->prepare('UPDATE dayshiftreports SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM dayshiftreports' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/dayshiftreports.php';

?>