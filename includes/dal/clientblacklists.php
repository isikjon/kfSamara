<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientblacklist.php';

	class ClientblacklistsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientblacklists' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientblacklistInfo');
		}

		public function add(clientblacklistInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientblacklists ( ClientId, Phone, Description, CommentSystem, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->commentSystem) ? $data->commentSystem : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientblacklistInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientblacklists SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientblacklists' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientblacklists.php';

?>