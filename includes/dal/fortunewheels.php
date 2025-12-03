<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'fortunewheel.php';

	class FortunewheelsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM fortunewheels' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'fortunewheelInfo');
		}

		public function add(fortunewheelInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO fortunewheels ( Name, DateCreate ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(fortunewheelInfo $data, $conditions) {
			$this->conn->prepare('UPDATE fortunewheels SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM fortunewheels' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/fortunewheels.php';

?>