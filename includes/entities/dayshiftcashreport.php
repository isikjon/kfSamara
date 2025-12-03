<?php

	class dayshiftcashreportInfo {

		public $id, $areaId, $dayShiftId, $userId, $userName, $cashOrders, $cashLogist, $cashCard, $cashExchange, $amount, $final, $data, $isClose, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->userName = isset($data['userName']) ? $data['userName'] : null;
					$this->cashOrders = isset($data['cashOrders']) ? (int)$data['cashOrders'] : 0;
					$this->cashLogist = isset($data['cashLogist']) ? (int)$data['cashLogist'] : 0;
					$this->cashCard = isset($data['cashCard']) ? (int)$data['cashCard'] : 0;
					$this->cashExchange = isset($data['cashExchange']) ? (int)$data['cashExchange'] : 0;
					$this->amount = isset($data['amount']) ? (int)$data['amount'] : 0;
					$this->final = isset($data['final']) ? (int)$data['final'] : 0;
					$this->data = isset($data['data']) ? $data['data'] : null;
					$this->isClose = isset($data['isClose']) ? (int)$data['isClose'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->dayShiftId = (int)$data['DayShiftId'];
					$this->userId = (int)$data['UserId'];
					$this->userName = $data['UserName'];
					$this->cashOrders = (int)$data['CashOrders'];
					$this->cashLogist = (int)$data['CashLogist'];
					$this->cashCard = (int)$data['CashCard'];
					$this->cashExchange = (int)$data['CashExchange'];
					$this->amount = (int)$data['Amount'];
					$this->final = (int)$data['Final'];
					$this->data = $data['Data'];
					$this->isClose = (int)$data['IsClose'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $dayShiftId = null, $userId = null, $userName = null, $cashOrders = null, $cashLogist = null, $cashCard = null, $cashExchange = null, $amount = null, $final = null, $data = null, $isClose = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->dayShiftId = $dayShiftId;
			$instance->userId = $userId;
			$instance->userName = $userName;
			$instance->cashOrders = $cashOrders;
			$instance->cashLogist = $cashLogist;
			$instance->cashCard = $cashCard;
			$instance->cashExchange = $cashExchange;
			$instance->amount = $amount;
			$instance->final = $final;
			$instance->data = $data;
			$instance->isClose = $isClose;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>