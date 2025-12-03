<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'client.php';

	class ClientsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clients' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientInfo');
		}

		public function add(clientInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clients ( Phone, Name, Email, Status, Description, RefCode, Balance, RankType, BirthDay, Discount, DateCreate ) VALUES ( ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->email) ? $data->email : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->refCode) ? $data->refCode : NULL) . ', ' . parent::value(isset($data->balance) ? $data->balance : NULL) . ', ' . parent::value(isset($data->rankType) ? $data->rankType : NULL) . ', ' . parent::value(isset($data->birthDay) ? $data->birthDay : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clients SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clients' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clients.php';

?>