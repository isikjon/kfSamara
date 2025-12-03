<?php

	class dayshiftInfo {

		public $id, $areaId, $userId, $date, $dateStart, $dateEnd, $status;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->date = isset($data['date']) ? (int)$data['date'] : 0;
					$this->dateStart = isset($data['dateStart']) ? (int)$data['dateStart'] : 0;
					$this->dateEnd = isset($data['dateEnd']) ? (int)$data['dateEnd'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->userId = (int)$data['UserId'];
					$this->date = (int)$data['Date'];
					$this->dateStart = (int)$data['DateStart'];
					$this->dateEnd = (int)$data['DateEnd'];
					$this->status = (int)$data['Status'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $userId = null, $date = null, $dateStart = null, $dateEnd = null, $status = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->userId = $userId;
			$instance->date = $date;
			$instance->dateStart = $dateStart;
			$instance->dateEnd = $dateEnd;
			$instance->status = $status;
			return $instance;
		}

	}

?>