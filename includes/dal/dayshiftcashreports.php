<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'dayshiftcashreport.php';

	class DayshiftcashreportsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM dayshiftcashreports' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'dayshiftcashreportInfo');
		}

		public function add(dayshiftcashreportInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO dayshiftcashreports ( AreaId, DayShiftId, UserId, UserName, CashOrders, CashLogist, CashCard, CashExchange, Amount, Final, Data, IsClose, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->userName) ? $data->userName : NULL) . ', ' . parent::value(isset($data->cashOrders) ? $data->cashOrders : NULL) . ', ' . parent::value(isset($data->cashLogist) ? $data->cashLogist : NULL) . ', ' . parent::value(isset($data->cashCard) ? $data->cashCard : NULL) . ', ' . parent::value(isset($data->cashExchange) ? $data->cashExchange : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', ' . parent::value(isset($data->final) ? $data->final : NULL) . ', ' . parent::quote(isset($data->data) ? $data->data : NULL) . ', ' . parent::value(isset($data->isClose) ? $data->isClose : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(dayshiftcashreportInfo $data, $conditions) {
			$this->conn->prepare('UPDATE dayshiftcashreports SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM dayshiftcashreports' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/dayshiftcashreports.php';

?>