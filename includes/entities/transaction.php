<?php

	class transactionInfo {

		public $id, $clientId, $orderId, $amount, $description, $paymentType, $targetType, $targetId, $externalId, $source, $terminalId, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->amount = isset($data['amount']) ? (int)$data['amount'] : 0;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->paymentType = isset($data['paymentType']) ? (int)$data['paymentType'] : 0;
					$this->targetType = isset($data['targetType']) ? (int)$data['targetType'] : 0;
					$this->targetId = isset($data['targetId']) ? (int)$data['targetId'] : 0;
					$this->externalId = isset($data['externalId']) ? $data['externalId'] : null;
					$this->source = isset($data['source']) ? (int)$data['source'] : 0;
					$this->terminalId = isset($data['terminalId']) ? $data['terminalId'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->clientId = (int)$data['ClientId'];
					$this->orderId = (int)$data['OrderId'];
					$this->amount = (int)$data['Amount'];
					$this->description = $data['Description'];
					$this->paymentType = (int)$data['PaymentType'];
					$this->targetType = (int)$data['TargetType'];
					$this->targetId = (int)$data['TargetId'];
					$this->externalId = $data['ExternalId'];
					$this->source = (int)$data['Source'];
					$this->terminalId = $data['TerminalId'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $clientId = null, $orderId = null, $amount = null, $description = null, $paymentType = null, $targetType = null, $targetId = null, $externalId = null, $source = null, $terminalId = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->clientId = $clientId;
			$instance->orderId = $orderId;
			$instance->amount = $amount;
			$instance->description = $description;
			$instance->paymentType = $paymentType;
			$instance->targetType = $targetType;
			$instance->targetId = $targetId;
			$instance->externalId = $externalId;
			$instance->source = $source;
			$instance->terminalId = $terminalId;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>