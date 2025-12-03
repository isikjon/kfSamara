<?php

	class courierorderInfo {

		public $id, $userId, $userName, $phone, $orderId, $amount, $status, $dateModify, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->userName = isset($data['userName']) ? $data['userName'] : null;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->amount = isset($data['amount']) ? (int)$data['amount'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateModify = isset($data['dateModify']) ? (int)$data['dateModify'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->userId = (int)$data['UserId'];
					$this->userName = $data['UserName'];
					$this->phone = $data['Phone'];
					$this->orderId = (int)$data['OrderId'];
					$this->amount = (int)$data['Amount'];
					$this->status = (int)$data['Status'];
					$this->dateModify = (int)$data['DateModify'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $userId = null, $userName = null, $phone = null, $orderId = null, $amount = null, $status = null, $dateModify = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->userId = $userId;
			$instance->userName = $userName;
			$instance->phone = $phone;
			$instance->orderId = $orderId;
			$instance->amount = $amount;
			$instance->status = $status;
			$instance->dateModify = $dateModify;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>