<?php

	class printerjobInfo {

		public $id, $areaId, $dayShiftId, $description, $data, $type, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->data = isset($data['data']) ? $data['data'] : null;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->dayShiftId = (int)$data['DayShiftId'];
					$this->description = $data['Description'];
					$this->data = $data['Data'];
					$this->type = (int)$data['Type'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $dayShiftId = null, $description = null, $data = null, $type = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->dayShiftId = $dayShiftId;
			$instance->description = $description;
			$instance->data = $data;
			$instance->type = $type;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>