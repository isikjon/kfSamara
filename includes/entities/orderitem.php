<?php

	class orderitemInfo {

		public $id, $orderId, $sectionId, $sectionName, $productId, $productName, $price, $priceDiscount, $discount, $discountPercent, $measure, $measureType, $quantity, $status, $statusCollect, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->sectionId = isset($data['sectionId']) ? (int)$data['sectionId'] : 0;
					$this->sectionName = isset($data['sectionName']) ? $data['sectionName'] : null;
					$this->productId = isset($data['productId']) ? (int)$data['productId'] : 0;
					$this->productName = isset($data['productName']) ? $data['productName'] : null;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->priceDiscount = isset($data['priceDiscount']) ? (int)$data['priceDiscount'] : 0;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->discountPercent = isset($data['discountPercent']) ? (int)$data['discountPercent'] : 0;
					$this->measure = isset($data['measure']) ? $data['measure'] : null;
					$this->measureType = isset($data['measureType']) ? $data['measureType'] : null;
					$this->quantity = isset($data['quantity']) ? (int)$data['quantity'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->statusCollect = isset($data['statusCollect']) ? (int)$data['statusCollect'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->orderId = (int)$data['OrderId'];
					$this->sectionId = (int)$data['SectionId'];
					$this->sectionName = $data['SectionName'];
					$this->productId = (int)$data['ProductId'];
					$this->productName = $data['ProductName'];
					$this->price = (int)$data['Price'];
					$this->priceDiscount = (int)$data['PriceDiscount'];
					$this->discount = (int)$data['Discount'];
					$this->discountPercent = (int)$data['DiscountPercent'];
					$this->measure = $data['Measure'];
					$this->measureType = $data['MeasureType'];
					$this->quantity = (int)$data['Quantity'];
					$this->status = (int)$data['Status'];
					$this->statusCollect = (int)$data['StatusCollect'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $orderId = null, $sectionId = null, $sectionName = null, $productId = null, $productName = null, $price = null, $priceDiscount = null, $discount = null, $discountPercent = null, $measure = null, $measureType = null, $quantity = null, $status = null, $statusCollect = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->orderId = $orderId;
			$instance->sectionId = $sectionId;
			$instance->sectionName = $sectionName;
			$instance->productId = $productId;
			$instance->productName = $productName;
			$instance->price = $price;
			$instance->priceDiscount = $priceDiscount;
			$instance->discount = $discount;
			$instance->discountPercent = $discountPercent;
			$instance->measure = $measure;
			$instance->measureType = $measureType;
			$instance->quantity = $quantity;
			$instance->status = $status;
			$instance->statusCollect = $statusCollect;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>