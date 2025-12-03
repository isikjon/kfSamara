<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'storestor.php';

	class StorestoresBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM storestores' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'storestorInfo');
		}

		public function add(storestorInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO storestores ( AreaId, Name, Description ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(storestorInfo $data, $conditions) {
			$this->conn->prepare('UPDATE storestores SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM storestores' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/storestores.php';

?>