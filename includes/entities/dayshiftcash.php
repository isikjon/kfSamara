<?php

	class dayshiftcashInfo {

		public $id, $areaId, $dayShiftId, $userId, $userName, $cashPaper, $cashCoin, $type, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->userName = isset($data['userName']) ? $data['userName'] : null;
					$this->cashPaper = isset($data['cashPaper']) ? (int)$data['cashPaper'] : 0;
					$this->cashCoin = isset($data['cashCoin']) ? (int)$data['cashCoin'] : 0;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->dayShiftId = (int)$data['DayShiftId'];
					$this->userId = (int)$data['UserId'];
					$this->userName = $data['UserName'];
					$this->cashPaper = (int)$data['CashPaper'];
					$this->cashCoin = (int)$data['CashCoin'];
					$this->type = (int)$data['Type'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $dayShiftId = null, $userId = null, $userName = null, $cashPaper = null, $cashCoin = null, $type = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->dayShiftId = $dayShiftId;
			$instance->userId = $userId;
			$instance->userName = $userName;
			$instance->cashPaper = $cashPaper;
			$instance->cashCoin = $cashCoin;
			$instance->type = $type;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>