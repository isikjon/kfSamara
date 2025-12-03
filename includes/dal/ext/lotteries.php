<?php

	require_once __ENUMS		. 'lotterystatus.php';

	class Lotteries extends LotteriesBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM lotteries WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'lotteryInfo');
		}

		public function lastGet() {
			$dateTill = 60 * 60 * 24 * 7;
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM lotteries WHERE Status = %s AND UNIX_TIMESTAMP() < (DateTill + %s)', LotteryStatusEnum::FINISH, $dateTill));
			$stmt->execute();
			return parent::set($stmt, false, 'lotteryInfo');
		}

	}

?>