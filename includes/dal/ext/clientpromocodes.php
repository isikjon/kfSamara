<?php

	require_once __ENUMS	. 'commonstatus.php';

	class Clientpromocodes extends ClientpromocodesBase {

		public function check($clientId, $code) {
			$now = time();
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM clientpromocodes WHERE ClientId = %s AND Code = "%s" AND Status = %s AND (DateTill = 0 OR DateTill IS NULL OR DateTill > %s)', $clientId, $code, CommonStatusEnum::ACTIVE, $now));
			$stmt->execute();
			return parent::set($stmt, false, 'clientpromocodInfo');
		}

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM clientpromocodes WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'clientpromocodInfo');
		}

		public function getByClientId($clientId) {
			$now = time();
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM clientpromocodes WHERE ClientId = %s AND Status = %s AND (DateTill = 0 OR DateTill IS NULL OR DateTill > %s)', $clientId, CommonStatusEnum::ACTIVE, $now));
			$stmt->execute();
			return parent::set($stmt, true, 'clientpromocodInfo');
		}

	}

?>