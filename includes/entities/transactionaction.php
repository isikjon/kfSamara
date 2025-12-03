<?php

	class transactionactionInfo {

		public $id, $clientId, $amount, $description, $type, $externalId, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->amount = isset($data['amount']) ? (int)$data['amount'] : 0;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->externalId = isset($data['externalId']) ? $data['externalId'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->clientId = (int)$data['ClientId'];
					$this->amount = (int)$data['Amount'];
					$this->description = $data['Description'];
					$this->type = (int)$data['Type'];
					$this->externalId = $data['ExternalId'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $clientId = null, $amount = null, $description = null, $type = null, $externalId = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->clientId = $clientId;
			$instance->amount = $amount;
			$instance->description = $description;
			$instance->type = $type;
			$instance->externalId = $externalId;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>