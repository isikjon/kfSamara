<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientaddres.php';

	class ClientaddressesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientaddresses' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientaddresInfo');
		}

		public function add(clientaddresInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientaddresses ( ClientId, Address, Room, Entrance, Intercom, Floor, Latitude, Longitude, Comment, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->address) ? $data->address : NULL) . ', ' . parent::quote(isset($data->room) ? $data->room : NULL) . ', ' . parent::quote(isset($data->entrance) ? $data->entrance : NULL) . ', ' . parent::quote(isset($data->intercom) ? $data->intercom : NULL) . ', ' . parent::quote(isset($data->floor) ? $data->floor : NULL) . ', ' . parent::value(isset($data->latitude) ? $data->latitude : NULL) . ', ' . parent::value(isset($data->longitude) ? $data->longitude : NULL) . ', ' . parent::quote(isset($data->comment) ? $data->comment : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientaddresInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientaddresses SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientaddresses' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientaddresses.php';

?>