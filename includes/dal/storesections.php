<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'storesection.php';

	class StoresectionsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM storesections' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'storesectionInfo');
		}

		public function add(storesectionInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO storesections ( Name, Description ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(storesectionInfo $data, $conditions) {
			$this->conn->prepare('UPDATE storesections SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM storesections' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/storesections.php';

?>