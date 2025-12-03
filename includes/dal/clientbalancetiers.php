<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientbalancetier.php';

	class ClientbalancetiersBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientbalancetiers' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientbalancetierInfo');
		}

		public function add(clientbalancetierInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientbalancetiers ( Name, Amount ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientbalancetierInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientbalancetiers SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientbalancetiers' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientbalancetiers.php';

?>