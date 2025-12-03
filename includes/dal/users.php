<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'user.php';

	class UsersBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM users' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'userInfo');
		}

		public function add(userInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO users ( AreaId, Name, Password, Phone, Type, Online, Sections, Status, Description, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', MD5(' . parent::quote($data->password) . '), ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', ' . parent::value(isset($data->online) ? $data->online : NULL) . ', ' . parent::quote(isset($data->sections) ? $data->sections : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(userInfo $data, $conditions) {
			$this->conn->prepare('UPDATE users SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM users' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/users.php';

?>