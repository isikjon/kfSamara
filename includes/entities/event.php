<?php

	class eventInfo {

		public $id, $userId, $objectId, $type, $message, $dataOld, $dataNew, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->objectId = isset($data['objectId']) ? (int)$data['objectId'] : 0;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->message = isset($data['message']) ? $data['message'] : null;
					$this->dataOld = isset($data['dataOld']) ? $data['dataOld'] : null;
					$this->dataNew = isset($data['dataNew']) ? $data['dataNew'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->userId = (int)$data['UserId'];
					$this->objectId = (int)$data['ObjectId'];
					$this->type = (int)$data['Type'];
					$this->message = $data['Message'];
					$this->dataOld = $data['DataOld'];
					$this->dataNew = $data['DataNew'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $userId = null, $objectId = null, $type = null, $message = null, $dataOld = null, $dataNew = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->userId = $userId;
			$instance->objectId = $objectId;
			$instance->type = $type;
			$instance->message = $message;
			$instance->dataOld = $dataOld;
			$instance->dataNew = $dataNew;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>