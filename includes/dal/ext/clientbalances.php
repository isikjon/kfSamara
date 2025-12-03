<?php

	class Clientbalances extends ClientbalancesBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM clientbalances WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'clientbalancInfo');
		}

	}

?>