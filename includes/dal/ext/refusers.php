<?php

	class Refusers extends RefusersBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM refusers WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'refUserInfo');
		}

	}

?>