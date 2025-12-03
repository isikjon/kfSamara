<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'storeprovisor.php';

	class StoreprovisorsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM storeprovisors' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'storeprovisorInfo');
		}

		public function add(storeprovisorInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO storeprovisors ( Name, Description, Phone, Email, Inn, Dogovor, Address ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::quote(isset($data->email) ? $data->email : NULL) . ', ' . parent::quote(isset($data->inn) ? $data->inn : NULL) . ', ' . parent::quote(isset($data->dogovor) ? $data->dogovor : NULL) . ', ' . parent::quote(isset($data->address) ? $data->address : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(storeprovisorInfo $data, $conditions) {
			$this->conn->prepare('UPDATE storeprovisors SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM storeprovisors' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/storeprovisors.php';

?>