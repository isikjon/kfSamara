<?php

	class storerequestInfo {

		public $id, $storeId, $userId, $sectionId, $sectionName, $provisorId, $provisorName, $userName, $type, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->storeId = isset($data['storeId']) ? (int)$data['storeId'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->sectionId = isset($data['sectionId']) ? (int)$data['sectionId'] : 0;
					$this->sectionName = isset($data['sectionName']) ? $data['sectionName'] : null;
					$this->provisorId = isset($data['provisorId']) ? (int)$data['provisorId'] : 0;
					$this->provisorName = isset($data['provisorName']) ? $data['provisorName'] : null;
					$this->userName = isset($data['userName']) ? $data['userName'] : null;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->storeId = (int)$data['StoreId'];
					$this->userId = (int)$data['UserId'];
					$this->sectionId = (int)$data['SectionId'];
					$this->sectionName = $data['SectionName'];
					$this->provisorId = (int)$data['ProvisorId'];
					$this->provisorName = $data['ProvisorName'];
					$this->userName = $data['UserName'];
					$this->type = (int)$data['Type'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $storeId = null, $userId = null, $sectionId = null, $sectionName = null, $provisorId = null, $provisorName = null, $userName = null, $type = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->storeId = $storeId;
			$instance->userId = $userId;
			$instance->sectionId = $sectionId;
			$instance->sectionName = $sectionName;
			$instance->provisorId = $provisorId;
			$instance->provisorName = $provisorName;
			$instance->userName = $userName;
			$instance->type = $type;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>