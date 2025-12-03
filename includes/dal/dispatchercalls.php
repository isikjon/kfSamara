<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'dispatchercall.php';

	class DispatchercallsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM dispatchercalls' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'dispatchercallInfo');
		}

		public function add(dispatchercallInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO dispatchercalls ( UserId, Phone, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(dispatchercallInfo $data, $conditions) {
			$this->conn->prepare('UPDATE dispatchercalls SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM dispatchercalls' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/dispatchercalls.php';

?>