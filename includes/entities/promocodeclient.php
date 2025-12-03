<?php

	class promocodeclientInfo {

		public $id, $promoCodeId, $code, $clientId, $clientName, $orderId, $discount, $discountPercent, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->promoCodeId = isset($data['promoCodeId']) ? (int)$data['promoCodeId'] : 0;
					$this->code = isset($data['code']) ? $data['code'] : null;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->clientName = isset($data['clientName']) ? $data['clientName'] : null;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->discountPercent = isset($data['discountPercent']) ? (int)$data['discountPercent'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->promoCodeId = (int)$data['PromoCodeId'];
					$this->code = $data['Code'];
					$this->clientId = (int)$data['ClientId'];
					$this->clientName = $data['ClientName'];
					$this->orderId = (int)$data['OrderId'];
					$this->discount = (int)$data['Discount'];
					$this->discountPercent = (int)$data['DiscountPercent'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $promoCodeId = null, $code = null, $clientId = null, $clientName = null, $orderId = null, $discount = null, $discountPercent = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->promoCodeId = $promoCodeId;
			$instance->code = $code;
			$instance->clientId = $clientId;
			$instance->clientName = $clientName;
			$instance->orderId = $orderId;
			$instance->discount = $discount;
			$instance->discountPercent = $discountPercent;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>