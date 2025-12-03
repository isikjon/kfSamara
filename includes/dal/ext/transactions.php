<?php

	class Transactions extends TransactionsBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM transactions WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'transactionInfo');
		}

		public function byOrderIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM transactions WHERE OrderId = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'transactionInfo');
		}

		public function byExtIdGet($id) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM transactions WHERE ExternalId = "%s"', $id));
			$stmt->execute();
			return parent::set($stmt, false, 'transactionInfo');
		}

		public function byTargetIdGet($id, $type) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM transactions WHERE TargetId = %s AND TargetType = %s', $id, $type));
			$stmt->execute();
			return parent::set($stmt, false, 'transactionInfo');
		}

	}

?>