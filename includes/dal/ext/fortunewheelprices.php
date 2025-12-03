<?php

	class Fortunewheelprices extends FortunewheelpricesBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM fortunewheelprices WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'fortunewheelpricInfo');
		}

	}

?>