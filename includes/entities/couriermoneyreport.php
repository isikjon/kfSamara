<?php

	class couriermoneyreportInfo {

		public $id, $areaId, $courierId, $courierName, $amount, $operationId, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->courierId = isset($data['courierId']) ? (int)$data['courierId'] : 0;
					$this->courierName = isset($data['courierName']) ? $data['courierName'] : null;
					$this->amount = isset($data['amount']) ? (int)$data['amount'] : 0;
					$this->operationId = isset($data['operationId']) ? (int)$data['operationId'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->courierId = (int)$data['CourierId'];
					$this->courierName = $data['CourierName'];
					$this->amount = (int)$data['Amount'];
					$this->operationId = (int)$data['OperationId'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $courierId = null, $courierName = null, $amount = null, $operationId = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->courierId = $courierId;
			$instance->courierName = $courierName;
			$instance->amount = $amount;
			$instance->operationId = $operationId;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>