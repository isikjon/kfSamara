<?php

	class storeingredientInfo {

		public $id, $name, $description, $price, $measureType, $defaultCount, $minimumCount, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->measureType = isset($data['measureType']) ? (int)$data['measureType'] : 0;
					$this->defaultCount = isset($data['defaultCount']) ? (int)$data['defaultCount'] : 0;
					$this->minimumCount = isset($data['minimumCount']) ? (int)$data['minimumCount'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->description = $data['Description'];
					$this->price = (int)$data['Price'];
					$this->measureType = (int)$data['MeasureType'];
					$this->defaultCount = (int)$data['DefaultCount'];
					$this->minimumCount = (int)$data['MinimumCount'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $description = null, $price = null, $measureType = null, $defaultCount = null, $minimumCount = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->description = $description;
			$instance->price = $price;
			$instance->measureType = $measureType;
			$instance->defaultCount = $defaultCount;
			$instance->minimumCount = $minimumCount;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>