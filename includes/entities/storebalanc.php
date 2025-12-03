<?php

	class storebalancInfo {

		public $id, $storeId, $ingredientId, $ingredientName, $cardId, $cardName, $quantity, $measureType;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->storeId = isset($data['storeId']) ? (int)$data['storeId'] : 0;
					$this->ingredientId = isset($data['ingredientId']) ? (int)$data['ingredientId'] : 0;
					$this->ingredientName = isset($data['ingredientName']) ? $data['ingredientName'] : null;
					$this->cardId = isset($data['cardId']) ? (int)$data['cardId'] : 0;
					$this->cardName = isset($data['cardName']) ? $data['cardName'] : null;
					$this->quantity = isset($data['quantity']) ? (double)$data['quantity'] : 0;
					$this->measureType = isset($data['measureType']) ? (int)$data['measureType'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->storeId = (int)$data['StoreId'];
					$this->ingredientId = (int)$data['IngredientId'];
					$this->ingredientName = $data['IngredientName'];
					$this->cardId = (int)$data['CardId'];
					$this->cardName = $data['CardName'];
					$this->quantity = (double)$data['Quantity'];
					$this->measureType = (int)$data['MeasureType'];
				}
			}
			return $this;
		}

		public static function create($id, $storeId = null, $ingredientId = null, $ingredientName = null, $cardId = null, $cardName = null, $quantity = null, $measureType = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->storeId = $storeId;
			$instance->ingredientId = $ingredientId;
			$instance->ingredientName = $ingredientName;
			$instance->cardId = $cardId;
			$instance->cardName = $cardName;
			$instance->quantity = $quantity;
			$instance->measureType = $measureType;
			return $instance;
		}

	}

?>