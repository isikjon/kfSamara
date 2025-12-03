<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'transactionaction.php';

	class TransactionactionsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM transactionactions' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'transactionactionInfo');
		}

		public function add(transactionactionInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO transactionactions ( ClientId, Amount, Description, Type, ExternalId, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', ' . parent::quote(isset($data->externalId) ? $data->externalId : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(transactionactionInfo $data, $conditions) {
			$this->conn->prepare('UPDATE transactionactions SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM transactionactions' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/transactionactions.php';

?>