<?php

	class accountingdetailInfo {

		public $id, $accountId, $amount, $direction, $description, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->accountId = isset($data['accountId']) ? (int)$data['accountId'] : 0;
					$this->amount = isset($data['amount']) ? (int)$data['amount'] : 0;
					$this->direction = isset($data['direction']) ? (int)$data['direction'] : 0;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->accountId = (int)$data['AccountId'];
					$this->amount = (int)$data['Amount'];
					$this->direction = (int)$data['Direction'];
					$this->description = $data['Description'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $accountId = null, $amount = null, $direction = null, $description = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->accountId = $accountId;
			$instance->amount = $amount;
			$instance->direction = $direction;
			$instance->description = $description;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>