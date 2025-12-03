<?php

	class storecardInfo {

		public $id, $productId, $productName, $portion, $quantity, $brutto, $netto, $measureType, $defaultCount, $minimumCount, $price, $type, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->productId = isset($data['productId']) ? (int)$data['productId'] : 0;
					$this->productName = isset($data['productName']) ? $data['productName'] : null;
					$this->portion = isset($data['portion']) ? (int)$data['portion'] : 0;
					$this->quantity = isset($data['quantity']) ? (int)$data['quantity'] : 0;
					$this->brutto = isset($data['brutto']) ? (int)$data['brutto'] : 0;
					$this->netto = isset($data['netto']) ? (int)$data['netto'] : 0;
					$this->measureType = isset($data['measureType']) ? (int)$data['measureType'] : 0;
					$this->defaultCount = isset($data['defaultCount']) ? (int)$data['defaultCount'] : 0;
					$this->minimumCount = isset($data['minimumCount']) ? (int)$data['minimumCount'] : 0;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->productId = (int)$data['ProductId'];
					$this->productName = $data['ProductName'];
					$this->portion = (int)$data['Portion'];
					$this->quantity = (int)$data['Quantity'];
					$this->brutto = (int)$data['Brutto'];
					$this->netto = (int)$data['Netto'];
					$this->measureType = (int)$data['MeasureType'];
					$this->defaultCount = (int)$data['DefaultCount'];
					$this->minimumCount = (int)$data['MinimumCount'];
					$this->price = (int)$data['Price'];
					$this->type = (int)$data['Type'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $productId = null, $productName = null, $portion = null, $quantity = null, $brutto = null, $netto = null, $measureType = null, $defaultCount = null, $minimumCount = null, $price = null, $type = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->productId = $productId;
			$instance->productName = $productName;
			$instance->portion = $portion;
			$instance->quantity = $quantity;
			$instance->brutto = $brutto;
			$instance->netto = $netto;
			$instance->measureType = $measureType;
			$instance->defaultCount = $defaultCount;
			$instance->minimumCount = $minimumCount;
			$instance->price = $price;
			$instance->type = $type;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>