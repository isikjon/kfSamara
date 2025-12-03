<?php

	class cashermoneyreportInfo {

		public $id, $areaId, $dayShiftId, $userId, $userName, $amount, $operationId, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->userName = isset($data['userName']) ? $data['userName'] : null;
					$this->amount = isset($data['amount']) ? (int)$data['amount'] : 0;
					$this->operationId = isset($data['operationId']) ? (int)$data['operationId'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->dayShiftId = (int)$data['DayShiftId'];
					$this->userId = (int)$data['UserId'];
					$this->userName = $data['UserName'];
					$this->amount = (int)$data['Amount'];
					$this->operationId = (int)$data['OperationId'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $dayShiftId = null, $userId = null, $userName = null, $amount = null, $operationId = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->dayShiftId = $dayShiftId;
			$instance->userId = $userId;
			$instance->userName = $userName;
			$instance->amount = $amount;
			$instance->operationId = $operationId;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>