<?php

	class refuserorderInfo {

		public $id, $refUserId, $clientId, $clientName, $orderId, $price, $percent, $amount, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->refUserId = isset($data['refUserId']) ? (int)$data['refUserId'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->clientName = isset($data['clientName']) ? $data['clientName'] : null;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->percent = isset($data['percent']) ? (int)$data['percent'] : 0;
					$this->amount = isset($data['amount']) ? (int)$data['amount'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->refUserId = (int)$data['RefUserId'];
					$this->clientId = (int)$data['ClientId'];
					$this->clientName = $data['ClientName'];
					$this->orderId = (int)$data['OrderId'];
					$this->price = (int)$data['Price'];
					$this->percent = (int)$data['Percent'];
					$this->amount = (int)$data['Amount'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $refUserId = null, $clientId = null, $clientName = null, $orderId = null, $price = null, $percent = null, $amount = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->refUserId = $refUserId;
			$instance->clientId = $clientId;
			$instance->clientName = $clientName;
			$instance->orderId = $orderId;
			$instance->price = $price;
			$instance->percent = $percent;
			$instance->amount = $amount;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>