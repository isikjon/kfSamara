<?php

	require_once __ENUMS		. 'commonstatus.php';

	class Lotteryclients extends LotteryclientsBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM lotteryclients WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'lotteryclientInfo');
		}

		public function byClientIdGet($clientId, $lotteryId) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM lotteryclients WHERE ClientId = %s AND LotteryId = %s AND Status = %s', $clientId, $lotteryId, CommonStatusEnum::ACTIVE));
			$stmt->execute();
			return parent::set($stmt, true, 'lotteryclientInfo');
		}

		public function byLotteryIdGet($lotteryId) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM lotteryclients WHERE LotteryId = %s AND Status = %s', $lotteryId, CommonStatusEnum::ACTIVE));
			$stmt->execute();
			return parent::set($stmt, true, 'lotteryclientInfo');
		}

	}

?>