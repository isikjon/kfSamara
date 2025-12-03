<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'refuserclient.php';

	class RefuserclientsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM refuserclients' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'refuserclientInfo');
		}

		public function add(refuserclientInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO refuserclients ( RefUserId, ClientId, ClientName, ClientPhone, DateCreate ) VALUES ( ' . parent::value(isset($data->refUserId) ? $data->refUserId : NULL) . ', ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->clientName) ? $data->clientName : NULL) . ', ' . parent::quote(isset($data->clientPhone) ? $data->clientPhone : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(refuserclientInfo $data, $conditions) {
			$this->conn->prepare('UPDATE refuserclients SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM refuserclients' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/refuserclients.php';

?>