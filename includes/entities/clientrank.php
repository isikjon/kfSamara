<?php

	class clientrankInfo {

		public $id, $clientId, $rankType, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->rankType = isset($data['rankType']) ? (int)$data['rankType'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->clientId = (int)$data['ClientId'];
					$this->rankType = (int)$data['RankType'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $clientId = null, $rankType = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->clientId = $clientId;
			$instance->rankType = $rankType;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>