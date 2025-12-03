<?php

	class Promocodes extends PromocodesBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM promocodes WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'promocodInfo');
		}

	}

?>