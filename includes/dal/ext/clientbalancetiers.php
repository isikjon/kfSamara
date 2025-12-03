<?php

	class Clientbalancetiers extends ClientbalancetiersBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM clientbalancetiers WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'clientbalancetierInfo');
		}

	}

?>