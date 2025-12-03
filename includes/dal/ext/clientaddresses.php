<?php

	class Clientaddresses extends ClientaddressesBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM clientaddresses WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'clientaddresInfo');
		}

	}

?>