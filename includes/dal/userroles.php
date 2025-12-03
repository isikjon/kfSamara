<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'userrol.php';

	class UserrolesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM userroles' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'userrolInfo');
		}

		public function add(userrolInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO userroles ( UserId, RoleId ) VALUES ( ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::value(isset($data->roleId) ? $data->roleId : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(userrolInfo $data, $conditions) {
			$this->conn->prepare('UPDATE userroles SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM userroles' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/userroles.php';

?>