<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'accountingdetail.php';

	class AccountingdetailsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM accountingdetails' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'accountingdetailInfo');
		}

		public function add(accountingdetailInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO accountingdetails ( AccountId, Amount, Direction, Description, DateCreate ) VALUES ( ' . parent::value(isset($data->accountId) ? $data->accountId : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', ' . parent::value(isset($data->direction) ? $data->direction : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(accountingdetailInfo $data, $conditions) {
			$this->conn->prepare('UPDATE accountingdetails SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM accountingdetails' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/accountingdetails.php';

?>