<?php

	class Orderstatuses extends OrderstatusesBase {

		public function byStatusesGet($id, $statuses) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM orderstatuses WHERE OrderId = %s AND Status IN (%s) ORDER BY Id ASC', $id, implode(',', $statuses)));
			$stmt->execute();
			return parent::set($stmt, true, 'orderstatuInfo');
		}

	}

?>