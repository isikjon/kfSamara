<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientbalanc.php';

	class ClientbalancesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientbalances' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientbalancInfo');
		}

		public function add(clientbalancInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientbalances ( ClientId, Amount, Type, Description, CommentSystem, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->commentSystem) ? $data->commentSystem : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientbalancInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientbalances SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientbalances' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientbalances.php';

?>