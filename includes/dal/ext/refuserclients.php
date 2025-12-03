<?php

	class Refuserclients extends RefuserclientsBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM refuserclients WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'refUserClientInfo');
		}

		public function byRefIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM refuserclients WHERE RefUserId = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'refUserClientInfo');
		}

	}

?>