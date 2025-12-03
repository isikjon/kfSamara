<?php

	class clientpromocodInfo {

		public $id, $clientId, $orderId, $code, $discount, $type, $status, $count, $target, $description, $dateTill, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->code = isset($data['code']) ? $data['code'] : null;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->count = isset($data['count']) ? (int)$data['count'] : 0;
					$this->target = isset($data['target']) ? (int)$data['target'] : 0;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->dateTill = isset($data['dateTill']) ? (int)$data['dateTill'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->clientId = (int)$data['ClientId'];
					$this->orderId = (int)$data['OrderId'];
					$this->code = $data['Code'];
					$this->discount = (int)$data['Discount'];
					$this->type = (int)$data['Type'];
					$this->status = (int)$data['Status'];
					$this->count = (int)$data['Count'];
					$this->target = (int)$data['Target'];
					$this->description = $data['Description'];
					$this->dateTill = (int)$data['DateTill'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $clientId = null, $orderId = null, $code = null, $discount = null, $type = null, $status = null, $count = null, $target = null, $description = null, $dateTill = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->clientId = $clientId;
			$instance->orderId = $orderId;
			$instance->code = $code;
			$instance->discount = $discount;
			$instance->type = $type;
			$instance->status = $status;
			$instance->count = $count;
			$instance->target = $target;
			$instance->description = $description;
			$instance->dateTill = $dateTill;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>