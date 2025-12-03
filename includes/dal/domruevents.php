<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'domruevent.php';

	class DomrueventsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM domruevents' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'domrueventInfo');
		}

		public function add(domrueventInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO domruevents ( CallId, Phone, User, Diversion, Status, Incoming, DateCreate ) VALUES ( ' . parent::quote(isset($data->callId) ? $data->callId : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::quote(isset($data->user) ? $data->user : NULL) . ', ' . parent::quote(isset($data->diversion) ? $data->diversion : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::value(isset($data->incoming) ? $data->incoming : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(domrueventInfo $data, $conditions) {
			$this->conn->prepare('UPDATE domruevents SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM domruevents' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/domruevents.php';

?>