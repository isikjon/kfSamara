<?php

	class accountingInfo {

		public $id, $areaId, $dayShiftId, $dayShiftIdFinish, $orderId, $amount, $amountFull, $debt, $surrender, $userId, $userName, $creatorUserId, $creatorUserName, $description, $direction, $type, $isSurrender, $isManual, $status, $finishDate, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
					$this->dayShiftIdFinish = isset($data['dayShiftIdFinish']) ? (int)$data['dayShiftIdFinish'] : 0;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->amount = isset($data['amount']) ? (int)$data['amount'] : 0;
					$this->amountFull = isset($data['amountFull']) ? (int)$data['amountFull'] : 0;
					$this->debt = isset($data['debt']) ? (int)$data['debt'] : 0;
					$this->surrender = isset($data['surrender']) ? (int)$data['surrender'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->userName = isset($data['userName']) ? $data['userName'] : null;
					$this->creatorUserId = isset($data['creatorUserId']) ? (int)$data['creatorUserId'] : 0;
					$this->creatorUserName = isset($data['creatorUserName']) ? $data['creatorUserName'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->direction = isset($data['direction']) ? (int)$data['direction'] : 0;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->isSurrender = isset($data['isSurrender']) ? (int)$data['isSurrender'] : 0;
					$this->isManual = isset($data['isManual']) ? (int)$data['isManual'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->finishDate = isset($data['finishDate']) ? (int)$data['finishDate'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->dayShiftId = (int)$data['DayShiftId'];
					$this->dayShiftIdFinish = (int)$data['DayShiftIdFinish'];
					$this->orderId = (int)$data['OrderId'];
					$this->amount = (int)$data['Amount'];
					$this->amountFull = (int)$data['AmountFull'];
					$this->debt = (int)$data['Debt'];
					$this->surrender = (int)$data['Surrender'];
					$this->userId = (int)$data['UserId'];
					$this->userName = $data['UserName'];
					$this->creatorUserId = (int)$data['CreatorUserId'];
					$this->creatorUserName = $data['CreatorUserName'];
					$this->description = $data['Description'];
					$this->direction = (int)$data['Direction'];
					$this->type = (int)$data['Type'];
					$this->isSurrender = (int)$data['IsSurrender'];
					$this->isManual = (int)$data['IsManual'];
					$this->status = (int)$data['Status'];
					$this->finishDate = (int)$data['FinishDate'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $dayShiftId = null, $dayShiftIdFinish = null, $orderId = null, $amount = null, $amountFull = null, $debt = null, $surrender = null, $userId = null, $userName = null, $creatorUserId = null, $creatorUserName = null, $description = null, $direction = null, $type = null, $isSurrender = null, $isManual = null, $status = null, $finishDate = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->dayShiftId = $dayShiftId;
			$instance->dayShiftIdFinish = $dayShiftIdFinish;
			$instance->orderId = $orderId;
			$instance->amount = $amount;
			$instance->amountFull = $amountFull;
			$instance->debt = $debt;
			$instance->surrender = $surrender;
			$instance->userId = $userId;
			$instance->userName = $userName;
			$instance->creatorUserId = $creatorUserId;
			$instance->creatorUserName = $creatorUserName;
			$instance->description = $description;
			$instance->direction = $direction;
			$instance->type = $type;
			$instance->isSurrender = $isSurrender;
			$instance->isManual = $isManual;
			$instance->status = $status;
			$instance->finishDate = $finishDate;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>