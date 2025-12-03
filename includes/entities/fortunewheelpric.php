<?php

	class fortunewheelpricInfo {

		public $id, $price, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->price = (int)$data['Price'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $price = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->price = $price;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>