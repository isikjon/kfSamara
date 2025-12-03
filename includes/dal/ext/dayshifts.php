<?php

	require_once __ENUMS		. 'commonstatus.php';

	class Dayshifts extends DayshiftsBase {

		public function activeGet() {
			$stmt = $this->conn->prepare('SELECT * FROM dayshifts WHERE Status = ' . CommonStatusEnum::ACTIVE);
			$stmt->execute();
			return parent::set($stmt, true, 'dayshiftInfo');
		}

		public function lastInActiveGet($areaId) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM dayshifts WHERE AreaId = %s AND Status = %s ORDER BY Id DESC LIMIT 1', $areaId, CommonStatusEnum::IN_ACTIVE));
			$stmt->execute();
			return parent::set($stmt, false, 'dayshiftInfo');
		}

	}

?>