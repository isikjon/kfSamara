<?php

	class storecarditemInfo {

		public $id, $cardId, $ingredientId, $ingredientName, $extCardId, $extCardName, $brutto, $netto, $losses, $output, $priceKg, $price, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->cardId = isset($data['cardId']) ? (int)$data['cardId'] : 0;
					$this->ingredientId = isset($data['ingredientId']) ? (int)$data['ingredientId'] : 0;
					$this->ingredientName = isset($data['ingredientName']) ? $data['ingredientName'] : null;
					$this->extCardId = isset($data['extCardId']) ? (int)$data['extCardId'] : 0;
					$this->extCardName = isset($data['extCardName']) ? $data['extCardName'] : null;
					$this->brutto = isset($data['brutto']) ? (int)$data['brutto'] : 0;
					$this->netto = isset($data['netto']) ? (int)$data['netto'] : 0;
					$this->losses = isset($data['losses']) ? (int)$data['losses'] : 0;
					$this->output = isset($data['output']) ? (int)$data['output'] : 0;
					$this->priceKg = isset($data['priceKg']) ? (int)$data['priceKg'] : 0;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->cardId = (int)$data['CardId'];
					$this->ingredientId = (int)$data['IngredientId'];
					$this->ingredientName = $data['IngredientName'];
					$this->extCardId = (int)$data['ExtCardId'];
					$this->extCardName = $data['ExtCardName'];
					$this->brutto = (int)$data['Brutto'];
					$this->netto = (int)$data['Netto'];
					$this->losses = (int)$data['Losses'];
					$this->output = (int)$data['Output'];
					$this->priceKg = (int)$data['PriceKg'];
					$this->price = (int)$data['Price'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $cardId = null, $ingredientId = null, $ingredientName = null, $extCardId = null, $extCardName = null, $brutto = null, $netto = null, $losses = null, $output = null, $priceKg = null, $price = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->cardId = $cardId;
			$instance->ingredientId = $ingredientId;
			$instance->ingredientName = $ingredientName;
			$instance->extCardId = $extCardId;
			$instance->extCardName = $extCardName;
			$instance->brutto = $brutto;
			$instance->netto = $netto;
			$instance->losses = $losses;
			$instance->output = $output;
			$instance->priceKg = $priceKg;
			$instance->price = $price;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>