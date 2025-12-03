<?php

	class fortunewheelclientInfo {

		public $id, $clientId, $clientName, $phone, $discount, $discountCode, $productId, $productName, $offline, $freeDelivery, $price, $isUsed, $status, $dateTill, $dateModify, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->clientName = isset($data['clientName']) ? $data['clientName'] : null;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->discountCode = isset($data['discountCode']) ? $data['discountCode'] : null;
					$this->productId = isset($data['productId']) ? (int)$data['productId'] : 0;
					$this->productName = isset($data['productName']) ? $data['productName'] : null;
					$this->offline = isset($data['offline']) ? $data['offline'] : null;
					$this->freeDelivery = isset($data['freeDelivery']) ? (int)$data['freeDelivery'] : 0;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->isUsed = isset($data['isUsed']) ? (int)$data['isUsed'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateTill = isset($data['dateTill']) ? (int)$data['dateTill'] : 0;
					$this->dateModify = isset($data['dateModify']) ? (int)$data['dateModify'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->clientId = (int)$data['ClientId'];
					$this->clientName = $data['ClientName'];
					$this->phone = $data['Phone'];
					$this->discount = (int)$data['Discount'];
					$this->discountCode = $data['DiscountCode'];
					$this->productId = (int)$data['ProductId'];
					$this->productName = $data['ProductName'];
					$this->offline = $data['Offline'];
					$this->freeDelivery = (int)$data['FreeDelivery'];
					$this->price = (int)$data['Price'];
					$this->isUsed = (int)$data['IsUsed'];
					$this->status = (int)$data['Status'];
					$this->dateTill = (int)$data['DateTill'];
					$this->dateModify = (int)$data['DateModify'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $clientId = null, $clientName = null, $phone = null, $discount = null, $discountCode = null, $productId = null, $productName = null, $offline = null, $freeDelivery = null, $price = null, $isUsed = null, $status = null, $dateTill = null, $dateModify = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->clientId = $clientId;
			$instance->clientName = $clientName;
			$instance->phone = $phone;
			$instance->discount = $discount;
			$instance->discountCode = $discountCode;
			$instance->productId = $productId;
			$instance->productName = $productName;
			$instance->offline = $offline;
			$instance->freeDelivery = $freeDelivery;
			$instance->price = $price;
			$instance->isUsed = $isUsed;
			$instance->status = $status;
			$instance->dateTill = $dateTill;
			$instance->dateModify = $dateModify;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>