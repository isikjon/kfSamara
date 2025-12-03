<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'dayshift.php';

	class DayshiftsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM dayshifts' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'dayshiftInfo');
		}

		public function add(dayshiftInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO dayshifts ( AreaId, UserId, Date, DateStart, DateEnd, Status ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::value(isset($data->date) ? $data->date : NULL) . ', ' . parent::value(isset($data->dateStart) ? $data->dateStart : NULL) . ', ' . parent::value(isset($data->dateEnd) ? $data->dateEnd : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(dayshiftInfo $data, $conditions) {
			$this->conn->prepare('UPDATE dayshifts SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM dayshifts' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/dayshifts.php';

?>