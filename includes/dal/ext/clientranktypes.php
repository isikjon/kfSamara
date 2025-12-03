<?php

	class Clientranktypes extends ClientranktypesBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM clientranktypes WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'clientranktypInfo');
		}

	}

?>