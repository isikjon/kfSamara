<?php

	class deliveryareaInfo {

		public $id, $name, $description, $area, $price, $priceFree, $minimumAmount, $alwaysPaid, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->area = isset($data['area']) ? $data['area'] : null;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->priceFree = isset($data['priceFree']) ? (int)$data['priceFree'] : 0;
					$this->minimumAmount = isset($data['minimumAmount']) ? (int)$data['minimumAmount'] : 0;
					$this->alwaysPaid = isset($data['alwaysPaid']) ? (int)$data['alwaysPaid'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->description = $data['Description'];
					$this->area = $data['Area'];
					$this->price = (int)$data['Price'];
					$this->priceFree = (int)$data['PriceFree'];
					$this->minimumAmount = (int)$data['MinimumAmount'];
					$this->alwaysPaid = (int)$data['AlwaysPaid'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $description = null, $area = null, $price = null, $priceFree = null, $minimumAmount = null, $alwaysPaid = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->description = $description;
			$instance->area = $area;
			$instance->price = $price;
			$instance->priceFree = $priceFree;
			$instance->minimumAmount = $minimumAmount;
			$instance->alwaysPaid = $alwaysPaid;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>