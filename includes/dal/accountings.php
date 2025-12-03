<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'accounting.php';

	class AccountingsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM accountings' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'accountingInfo');
		}

		public function add(accountingInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO accountings ( AreaId, DayShiftId, DayShiftIdFinish, OrderId, Amount, AmountFull, Debt, Surrender, UserId, UserName, CreatorUserId, CreatorUserName, Description, Direction, Type, IsSurrender, IsManual, Status, FinishDate, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::value(isset($data->dayShiftIdFinish) ? $data->dayShiftIdFinish : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', ' . parent::value(isset($data->amountFull) ? $data->amountFull : NULL) . ', ' . parent::value(isset($data->debt) ? $data->debt : NULL) . ', ' . parent::value(isset($data->surrender) ? $data->surrender : NULL) . ', ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->userName) ? $data->userName : NULL) . ', ' . parent::value(isset($data->creatorUserId) ? $data->creatorUserId : NULL) . ', ' . parent::quote(isset($data->creatorUserName) ? $data->creatorUserName : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::value(isset($data->direction) ? $data->direction : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', ' . parent::value(isset($data->isSurrender) ? $data->isSurrender : NULL) . ', ' . parent::value(isset($data->isManual) ? $data->isManual : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::value(isset($data->finishDate) ? $data->finishDate : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(accountingInfo $data, $conditions) {
			$this->conn->prepare('UPDATE accountings SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM accountings' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/accountings.php';

?>