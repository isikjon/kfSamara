<?php

	require_once __ENUMS	. 'fortunewheelstatus.php';

	class Fortunewheelclients extends FortunewheelclientsBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM fortunewheelclients WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'fortunewheelclientInfo');
		}

		public function attemptsGet($clientId) {
			list($start, $end) = helper::dayStartEndGet();
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM fortunewheelclients WHERE ClientId = %s AND DateCreate > %s AND DateCreate < %s AND Status <> %s', $clientId, $start, $end, FortuneWheelStatusEnum::IN_ACTIVE));
			$stmt->execute();
			return parent::set($stmt, true, 'fortunewheelclientInfo');
		}

		public function bonusesGet($clientId) {
			$now = time();
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM fortunewheelclients WHERE ClientId = %s AND DateTill > %s AND Status = %s AND (IsUsed <> 1 OR IsUsed IS NULL)', $clientId, $now, FortuneWheelStatusEnum::WIN));
			$stmt->execute();
			return parent::set($stmt, true, 'fortunewheelclientInfo');
		}

	}

?>