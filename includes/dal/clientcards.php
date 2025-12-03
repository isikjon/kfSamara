<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientcard.php';

	class ClientcardsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientcards' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientcardInfo');
		}

		public function add(clientcardInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientcards ( ClientId, AccountId, CardFirstSix, CardLastFour, CardType, CardExpDate, Issuer, Token, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->accountId) ? $data->accountId : NULL) . ', ' . parent::quote(isset($data->cardFirstSix) ? $data->cardFirstSix : NULL) . ', ' . parent::quote(isset($data->cardLastFour) ? $data->cardLastFour : NULL) . ', ' . parent::quote(isset($data->cardType) ? $data->cardType : NULL) . ', ' . parent::quote(isset($data->cardExpDate) ? $data->cardExpDate : NULL) . ', ' . parent::quote(isset($data->issuer) ? $data->issuer : NULL) . ', ' . parent::quote(isset($data->token) ? $data->token : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientcardInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientcards SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientcards' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientcards.php';

?>