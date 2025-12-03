<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'moneytransfer.php';

	class MoneytransfersBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM moneytransfers' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'moneytransferInfo');
		}

		public function add(moneytransferInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO moneytransfers ( AreaId, DayShiftId, UserId, UserName, Amount, Type, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->userName) ? $data->userName : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(moneytransferInfo $data, $conditions) {
			$this->conn->prepare('UPDATE moneytransfers SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM moneytransfers' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/moneytransfers.php';

?>