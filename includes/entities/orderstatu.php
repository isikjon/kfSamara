<?php

	class orderstatuInfo {

		public $id, $orderId, $userId, $userName, $description, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->userName = isset($data['userName']) ? $data['userName'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->orderId = (int)$data['OrderId'];
					$this->userId = (int)$data['UserId'];
					$this->userName = $data['UserName'];
					$this->description = $data['Description'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $orderId = null, $userId = null, $userName = null, $description = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->orderId = $orderId;
			$instance->userId = $userId;
			$instance->userName = $userName;
			$instance->description = $description;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>