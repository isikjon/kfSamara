<?php

	class clientblacklistInfo {

		public $id, $clientId, $phone, $description, $commentSystem, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->commentSystem = isset($data['commentSystem']) ? $data['commentSystem'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->clientId = (int)$data['ClientId'];
					$this->phone = $data['Phone'];
					$this->description = $data['Description'];
					$this->commentSystem = $data['CommentSystem'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $clientId = null, $phone = null, $description = null, $commentSystem = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->clientId = $clientId;
			$instance->phone = $phone;
			$instance->description = $description;
			$instance->commentSystem = $commentSystem;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>