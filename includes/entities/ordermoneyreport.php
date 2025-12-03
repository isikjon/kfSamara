<?php

	class ordermoneyreportInfo {

		public $id, $areaId, $dayShiftId, $courierId, $courierName, $userId, $userName, $orderId, $orderAmount, $orderAmountFinal, $isOnline, $isPaid, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
					$this->courierId = isset($data['courierId']) ? (int)$data['courierId'] : 0;
					$this->courierName = isset($data['courierName']) ? $data['courierName'] : null;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->userName = isset($data['userName']) ? $data['userName'] : null;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->orderAmount = isset($data['orderAmount']) ? (int)$data['orderAmount'] : 0;
					$this->orderAmountFinal = isset($data['orderAmountFinal']) ? (int)$data['orderAmountFinal'] : 0;
					$this->isOnline = isset($data['isOnline']) ? (int)$data['isOnline'] : 0;
					$this->isPaid = isset($data['isPaid']) ? (int)$data['isPaid'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->dayShiftId = (int)$data['DayShiftId'];
					$this->courierId = (int)$data['CourierId'];
					$this->courierName = $data['CourierName'];
					$this->userId = (int)$data['UserId'];
					$this->userName = $data['UserName'];
					$this->orderId = (int)$data['OrderId'];
					$this->orderAmount = (int)$data['OrderAmount'];
					$this->orderAmountFinal = (int)$data['OrderAmountFinal'];
					$this->isOnline = (int)$data['IsOnline'];
					$this->isPaid = (int)$data['IsPaid'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $dayShiftId = null, $courierId = null, $courierName = null, $userId = null, $userName = null, $orderId = null, $orderAmount = null, $orderAmountFinal = null, $isOnline = null, $isPaid = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->dayShiftId = $dayShiftId;
			$instance->courierId = $courierId;
			$instance->courierName = $courierName;
			$instance->userId = $userId;
			$instance->userName = $userName;
			$instance->orderId = $orderId;
			$instance->orderAmount = $orderAmount;
			$instance->orderAmountFinal = $orderAmountFinal;
			$instance->isOnline = $isOnline;
			$instance->isPaid = $isPaid;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>