<?php

	class orderItemCountInfo {

		public $count, $productName, $sectionId, $sectionName, $price, $priceDiscount, $productId;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->count = isset($data['count']) ? (int)$data['count'] : 0;
					$this->name = isset($data['productName']) ? $data['productName'] : null;
					$this->sectionId = isset($data['sectionId']) ? (int)$data['sectionId'] : 0;
					$this->sectionName = isset($data['sectionName']) ? $data['sectionName'] : null;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->priceDiscount = isset($data['priceDiscount']) ? (int)$data['priceDiscount'] : 0;
					$this->productId = isset($data['productId']) ? (int)$data['productId'] : 0;
				}
				else {
					$this->count = (int)$data['Count'];
					$this->productName = $data['ProductName'];
					$this->sectionId = (int)$data['SectionId'];
					$this->sectionName = $data['SectionName'];
					$this->price = (int)$data['Price'];
					$this->priceDiscount = (int)$data['PriceDiscount'];
					$this->productId = (int)$data['ProductId'];
				}
			}
			return $this;
		}

	}

?>