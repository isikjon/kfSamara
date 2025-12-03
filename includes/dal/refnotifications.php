<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'refnotification.php';

	class RefnotificationsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM refnotifications' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'refnotificationInfo');
		}

		public function add(refnotificationInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO refnotifications ( RefUserId, Message, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->refUserId) ? $data->refUserId : NULL) . ', ' . parent::quote(isset($data->message) ? $data->message : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(refnotificationInfo $data, $conditions) {
			$this->conn->prepare('UPDATE refnotifications SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM refnotifications' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/refnotifications.php';

?>