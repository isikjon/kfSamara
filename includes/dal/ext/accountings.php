<?php

	require_once __ENUMS	. 'commonstatus.php';

	class Accountings extends AccountingsBase {

		public function byOrderIdGet($orderId) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM accountings WHERE OrderId = %s', $orderId));
			$stmt->execute();
			return parent::set($stmt, false, 'accountingInfo');
		}

		public function byUserIdsGet($ids) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM accountings WHERE UserId IN (%s) AND Status = %s', $ids, CommonStatusEnum::ACTIVE));
			$stmt->execute();
			return parent::set($stmt, true, 'accountingInfo');
		}

	}

?>