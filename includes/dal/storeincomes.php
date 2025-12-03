<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'storeincom.php';

	class StoreincomesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM storeincomes' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'storeincomInfo');
		}

		public function add(storeincomInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO storeincomes ( RequestId, StoreId, UserId, UserName, DateCreate ) VALUES ( ' . parent::value(isset($data->requestId) ? $data->requestId : NULL) . ', ' . parent::value(isset($data->storeId) ? $data->storeId : NULL) . ', ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->userName) ? $data->userName : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(storeincomInfo $data, $conditions) {
			$this->conn->prepare('UPDATE storeincomes SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM storeincomes' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/storeincomes.php';

?>