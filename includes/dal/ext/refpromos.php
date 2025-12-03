<?php

	class Refpromos extends RefpromosBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM refpromos WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'refPromosInfo');
		}

	}

?>