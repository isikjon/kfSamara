<?php

	class Courierstatuses extends CourierstatusesBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM courierstatuses WHERE UserId = %s ORDER BY Id DESC LIMIT 1', $id));
			$stmt->execute();
			return parent::set($stmt, false, 'courierstatuInfo');
		}

	}

?>