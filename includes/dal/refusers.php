<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'refuser.php';

	class RefusersBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM refusers' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'refuserInfo');
		}

		public function add(refuserInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO refusers ( Name, Phone, Email, Username, Password, Code, Status, DateCreate ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::quote(isset($data->email) ? $data->email : NULL) . ', ' . parent::quote(isset($data->username) ? $data->username : NULL) . ', MD5(' . parent::quote($data->password) . '), ' . parent::quote(isset($data->code) ? $data->code : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(refuserInfo $data, $conditions) {
			$this->conn->prepare('UPDATE refusers SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM refusers' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/refusers.php';

?>