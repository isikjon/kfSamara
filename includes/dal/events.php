<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'event.php';

	class EventsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM events' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'eventInfo');
		}

		public function add(eventInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO events ( UserId, ObjectId, Type, Message, DataOld, DataNew, DateCreate ) VALUES ( ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::value(isset($data->objectId) ? $data->objectId : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', ' . parent::quote(isset($data->message) ? $data->message : NULL) . ', ' . parent::quote(isset($data->dataOld) ? $data->dataOld : NULL) . ', ' . parent::quote(isset($data->dataNew) ? $data->dataNew : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(eventInfo $data, $conditions) {
			$this->conn->prepare('UPDATE events SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM events' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/events.php';

?>