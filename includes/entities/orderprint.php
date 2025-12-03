<?php

	class orderprintInfo {

		public $id, $areaId, $dayShiftId, $orderId, $status, $description, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->dayShiftId = (int)$data['DayShiftId'];
					$this->orderId = (int)$data['OrderId'];
					$this->status = (int)$data['Status'];
					$this->description = $data['Description'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $dayShiftId = null, $orderId = null, $status = null, $description = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->dayShiftId = $dayShiftId;
			$instance->orderId = $orderId;
			$instance->status = $status;
			$instance->description = $description;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>