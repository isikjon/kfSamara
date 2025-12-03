<?php

	class refuserclientInfo {

		public $id, $refUserId, $clientId, $clientName, $clientPhone, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->refUserId = isset($data['refUserId']) ? (int)$data['refUserId'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->clientName = isset($data['clientName']) ? $data['clientName'] : null;
					$this->clientPhone = isset($data['clientPhone']) ? $data['clientPhone'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->refUserId = (int)$data['RefUserId'];
					$this->clientId = (int)$data['ClientId'];
					$this->clientName = $data['ClientName'];
					$this->clientPhone = $data['ClientPhone'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $refUserId = null, $clientId = null, $clientName = null, $clientPhone = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->refUserId = $refUserId;
			$instance->clientId = $clientId;
			$instance->clientName = $clientName;
			$instance->clientPhone = $clientPhone;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>