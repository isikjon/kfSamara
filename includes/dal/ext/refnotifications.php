<?php

	class Refnotifications extends RefnotificationsBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM refnotifications WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'refnotificationInfo');
		}

	}

?>