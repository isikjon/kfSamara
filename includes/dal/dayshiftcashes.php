<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'dayshiftcash.php';

	class DayshiftcashesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM dayshiftcashes' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'dayshiftcashInfo');
		}

		public function add(dayshiftcashInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO dayshiftcashes ( AreaId, DayShiftId, UserId, UserName, CashPaper, CashCoin, Type, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->userName) ? $data->userName : NULL) . ', ' . parent::value(isset($data->cashPaper) ? $data->cashPaper : NULL) . ', ' . parent::value(isset($data->cashCoin) ? $data->cashCoin : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(dayshiftcashInfo $data, $conditions) {
			$this->conn->prepare('UPDATE dayshiftcashes SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM dayshiftcashes' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/dayshiftcashes.php';

?>