<?php

	class clientranktypInfo {

		public $id, $name, $price, $discount, $deliveryFree, $isFirst, $count, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->deliveryFree = isset($data['deliveryFree']) ? (int)$data['deliveryFree'] : 0;
					$this->isFirst = isset($data['isFirst']) ? (int)$data['isFirst'] : 0;
					$this->count = isset($data['count']) ? (int)$data['count'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->price = (int)$data['Price'];
					$this->discount = (int)$data['Discount'];
					$this->deliveryFree = (int)$data['DeliveryFree'];
					$this->isFirst = (int)$data['IsFirst'];
					$this->count = (int)$data['Count'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $price = null, $discount = null, $deliveryFree = null, $isFirst = null, $count = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->price = $price;
			$instance->discount = $discount;
			$instance->deliveryFree = $deliveryFree;
			$instance->isFirst = $isFirst;
			$instance->count = $count;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>