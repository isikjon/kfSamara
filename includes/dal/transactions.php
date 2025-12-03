<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'transaction.php';

	class TransactionsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM transactions' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'transactionInfo');
		}

		public function add(transactionInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO transactions ( ClientId, OrderId, Amount, Description, PaymentType, TargetType, TargetId, ExternalId, Source, TerminalId, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::value(isset($data->paymentType) ? $data->paymentType : NULL) . ', ' . parent::value(isset($data->targetType) ? $data->targetType : NULL) . ', ' . parent::value(isset($data->targetId) ? $data->targetId : NULL) . ', ' . parent::quote(isset($data->externalId) ? $data->externalId : NULL) . ', ' . parent::value(isset($data->source) ? $data->source : NULL) . ', ' . parent::quote(isset($data->terminalId) ? $data->terminalId : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(transactionInfo $data, $conditions) {
			$this->conn->prepare('UPDATE transactions SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM transactions' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/transactions.php';

?>