<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'refcall.php';

	class RefcallsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM refcalls' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'refcallInfo');
		}

		public function add(refcallInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO refcalls ( Name, Phone, Email, Status, DateCreate ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::quote(isset($data->email) ? $data->email : NULL) . ', ' . parent::quote(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(refcallInfo $data, $conditions) {
			$this->conn->prepare('UPDATE refcalls SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM refcalls' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/refcalls.php';

?>