<?php

	class competitionclientInfo {

		public $id, $competitionId, $clientId, $clientName, $phone, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->competitionId = isset($data['competitionId']) ? (int)$data['competitionId'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->clientName = isset($data['clientName']) ? $data['clientName'] : null;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->competitionId = (int)$data['CompetitionId'];
					$this->clientId = (int)$data['ClientId'];
					$this->clientName = $data['ClientName'];
					$this->phone = $data['Phone'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $competitionId = null, $clientId = null, $clientName = null, $phone = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->competitionId = $competitionId;
			$instance->clientId = $clientId;
			$instance->clientName = $clientName;
			$instance->phone = $phone;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>