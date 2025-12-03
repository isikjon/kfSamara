<?php

	class lotteryclientInfo {

		public $id, $lotteryId, $clientId, $clientName, $phone, $isWinner, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->lotteryId = isset($data['lotteryId']) ? (int)$data['lotteryId'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->clientName = isset($data['clientName']) ? $data['clientName'] : null;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->isWinner = isset($data['isWinner']) ? (int)$data['isWinner'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->lotteryId = (int)$data['LotteryId'];
					$this->clientId = (int)$data['ClientId'];
					$this->clientName = $data['ClientName'];
					$this->phone = $data['Phone'];
					$this->isWinner = (int)$data['IsWinner'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $lotteryId = null, $clientId = null, $clientName = null, $phone = null, $isWinner = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->lotteryId = $lotteryId;
			$instance->clientId = $clientId;
			$instance->clientName = $clientName;
			$instance->phone = $phone;
			$instance->isWinner = $isWinner;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>