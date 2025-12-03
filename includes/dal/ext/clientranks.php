<?php

	class Clientranks extends ClientranksBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM clientranks WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'clientrankInfo');
		}

	}

?>