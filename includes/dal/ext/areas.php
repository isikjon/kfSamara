<?php

	class Areas extends AreasBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM areas WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'areaInfo');
		}

	}

?>