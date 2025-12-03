<?php

	require_once __ENTITIES		. 'clientnew.php';

	class Clients extends ClientsBase {

		public function byIdsGet($ids) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM clients WHERE Id IN (%s)', $ids));
			$stmt->execute();
			return parent::set($stmt, true, 'clientInfo');
		}

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM clients WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'clientInfo');
		}

		public function byPhoneGet($phone) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM clients WHERE Phone = "%s"', $phone));
			$stmt->execute();
			return parent::set($stmt, false, 'clientInfo');
		}

		public function find($search, $status) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM clients WHERE (Phone LIKE "%%%s%%" OR Name LIKE "%%%s%%") AND Status = %s', $search, $search, $status));
			$stmt->execute();
			return parent::set($stmt, true, 'clientInfo');
		}

		public function newGet() {
			$this->conn->prepare('SET @csum := 0')->execute();
			$stmt = $this->conn->prepare('SELECT Date, NewUsers, (@csum := @csum + NewUsers) AS TotalUsers FROM (SELECT DATE(FROM_UNIXTIME(datecreate)) AS Date, count(id) AS NewUsers FROM clients GROUP BY DATE(FROM_UNIXTIME(datecreate))) AS temp ORDER BY Date;');
			$stmt->execute();
			return $this->set($stmt, true, 'clientNewInfo');
		}

		public function newTodayGet() {
			$date = strtotime('today', time());
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM clients WHERE DateCreate > %s', $date));
			$stmt->execute();
			return $this->set($stmt, true, 'clientInfo');
		}

	}

?>