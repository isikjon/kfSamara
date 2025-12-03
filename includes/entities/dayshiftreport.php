<?php

	class dayshiftreportInfo {

		public $id, $dayShiftId, $areaId, $date, $data, $dataFull, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->date = isset($data['date']) ? (int)$data['date'] : 0;
					$this->data = isset($data['data']) ? $data['data'] : null;
					$this->dataFull = isset($data['dataFull']) ? $data['dataFull'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->dayShiftId = (int)$data['DayShiftId'];
					$this->areaId = (int)$data['AreaId'];
					$this->date = (int)$data['Date'];
					$this->data = $data['Data'];
					$this->dataFull = $data['DataFull'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $dayShiftId = null, $areaId = null, $date = null, $data = null, $dataFull = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->dayShiftId = $dayShiftId;
			$instance->areaId = $areaId;
			$instance->date = $date;
			$instance->data = $data;
			$instance->dataFull = $dataFull;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>