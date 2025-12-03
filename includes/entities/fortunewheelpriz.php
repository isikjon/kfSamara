<?php

	class fortunewheelprizInfo {

		public $id, $discount, $productId, $productName, $offline, $freeDelivery, $isEmpty, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->productId = isset($data['productId']) ? (int)$data['productId'] : 0;
					$this->productName = isset($data['productName']) ? $data['productName'] : null;
					$this->offline = isset($data['offline']) ? $data['offline'] : null;
					$this->freeDelivery = isset($data['freeDelivery']) ? (int)$data['freeDelivery'] : 0;
					$this->isEmpty = isset($data['isEmpty']) ? (int)$data['isEmpty'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->discount = (int)$data['Discount'];
					$this->productId = (int)$data['ProductId'];
					$this->productName = $data['ProductName'];
					$this->offline = $data['Offline'];
					$this->freeDelivery = (int)$data['FreeDelivery'];
					$this->isEmpty = (int)$data['IsEmpty'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $discount = null, $productId = null, $productName = null, $offline = null, $freeDelivery = null, $isEmpty = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->discount = $discount;
			$instance->productId = $productId;
			$instance->productName = $productName;
			$instance->offline = $offline;
			$instance->freeDelivery = $freeDelivery;
			$instance->isEmpty = $isEmpty;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>