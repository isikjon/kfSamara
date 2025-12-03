<?php

	class Refcalls extends RefcallsBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM refcalls WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'refCallsInfo');
		}

	}

?>