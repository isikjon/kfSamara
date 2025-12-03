<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'mailingclient.php';

	class MailingclientsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM mailingclients' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'mailingclientInfo');
		}

		public function add(mailingclientInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO mailingclients ( MailingId, ClientId, DateCreate ) VALUES ( ' . parent::value(isset($data->mailingId) ? $data->mailingId : NULL) . ', ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(mailingclientInfo $data, $conditions) {
			$this->conn->prepare('UPDATE mailingclients SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM mailingclients' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/mailingclients.php';

?>