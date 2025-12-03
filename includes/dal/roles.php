<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'rol.php';

	class RolesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM roles' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'rolInfo');
		}

		public function add(rolInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO roles ( Code, Name ) VALUES ( ' . parent::quote(isset($data->code) ? $data->code : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(rolInfo $data, $conditions) {
			$this->conn->prepare('UPDATE roles SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM roles' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/roles.php';

?>