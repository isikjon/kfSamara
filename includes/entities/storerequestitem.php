<?php

	class storerequestitemInfo {

		public $id, $requestId, $ingredientId, $ingredientName, $extCardId, $extCardName, $provisorId, $provisorName, $quantity, $measureType, $price, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->requestId = isset($data['requestId']) ? (int)$data['requestId'] : 0;
					$this->ingredientId = isset($data['ingredientId']) ? (int)$data['ingredientId'] : 0;
					$this->ingredientName = isset($data['ingredientName']) ? $data['ingredientName'] : null;
					$this->extCardId = isset($data['extCardId']) ? (int)$data['extCardId'] : 0;
					$this->extCardName = isset($data['extCardName']) ? $data['extCardName'] : null;
					$this->provisorId = isset($data['provisorId']) ? (int)$data['provisorId'] : 0;
					$this->provisorName = isset($data['provisorName']) ? $data['provisorName'] : null;
					$this->quantity = isset($data['quantity']) ? (int)$data['quantity'] : 0;
					$this->measureType = isset($data['measureType']) ? (int)$data['measureType'] : 0;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->requestId = (int)$data['RequestId'];
					$this->ingredientId = (int)$data['IngredientId'];
					$this->ingredientName = $data['IngredientName'];
					$this->extCardId = (int)$data['ExtCardId'];
					$this->extCardName = $data['ExtCardName'];
					$this->provisorId = (int)$data['ProvisorId'];
					$this->provisorName = $data['ProvisorName'];
					$this->quantity = (int)$data['Quantity'];
					$this->measureType = (int)$data['MeasureType'];
					$this->price = (int)$data['Price'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $requestId = null, $ingredientId = null, $ingredientName = null, $extCardId = null, $extCardName = null, $provisorId = null, $provisorName = null, $quantity = null, $measureType = null, $price = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->requestId = $requestId;
			$instance->ingredientId = $ingredientId;
			$instance->ingredientName = $ingredientName;
			$instance->extCardId = $extCardId;
			$instance->extCardName = $extCardName;
			$instance->provisorId = $provisorId;
			$instance->provisorName = $provisorName;
			$instance->quantity = $quantity;
			$instance->measureType = $measureType;
			$instance->price = $price;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>