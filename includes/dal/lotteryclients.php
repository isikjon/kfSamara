<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'lotteryclient.php';

	class LotteryclientsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM lotteryclients' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'lotteryclientInfo');
		}

		public function add(lotteryclientInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO lotteryclients ( LotteryId, ClientId, ClientName, Phone, IsWinner, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->lotteryId) ? $data->lotteryId : NULL) . ', ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->clientName) ? $data->clientName : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::value(isset($data->isWinner) ? $data->isWinner : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(lotteryclientInfo $data, $conditions) {
			$this->conn->prepare('UPDATE lotteryclients SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM lotteryclients' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/lotteryclients.php';

?>