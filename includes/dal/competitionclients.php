<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'competitionclient.php';

	class CompetitionclientsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM competitionclients' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'competitionclientInfo');
		}

		public function add(competitionclientInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO competitionclients ( CompetitionId, ClientId, ClientName, Phone, DateCreate ) VALUES ( ' . parent::value(isset($data->competitionId) ? $data->competitionId : NULL) . ', ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->clientName) ? $data->clientName : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(competitionclientInfo $data, $conditions) {
			$this->conn->prepare('UPDATE competitionclients SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM competitionclients' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/competitionclients.php';

?>