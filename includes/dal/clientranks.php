<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientrank.php';

	class ClientranksBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientranks' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientrankInfo');
		}

		public function add(clientrankInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientranks ( ClientId, RankType, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::value(isset($data->rankType) ? $data->rankType : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientrankInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientranks SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientranks' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientranks.php';

?>