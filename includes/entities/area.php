<?php

	class areaInfo {

		public $id, $name, $description, $address, $latitude, $longitude, $phone, $workTime, $deliveryTime, $pickupTime, $area, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->address = isset($data['address']) ? $data['address'] : null;
					$this->latitude = isset($data['latitude']) ? (double)$data['latitude'] : 0;
					$this->longitude = isset($data['longitude']) ? (double)$data['longitude'] : 0;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->workTime = isset($data['workTime']) ? $data['workTime'] : null;
					$this->deliveryTime = isset($data['deliveryTime']) ? $data['deliveryTime'] : null;
					$this->pickupTime = isset($data['pickupTime']) ? $data['pickupTime'] : null;
					$this->area = isset($data['area']) ? $data['area'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['id'];
					$this->name = $data['Name'];
					$this->description = $data['Description'];
					$this->address = $data['Address'];
					$this->latitude = (double)$data['Latitude'];
					$this->longitude = (double)$data['Longitude'];
					$this->phone = $data['Phone'];
					$this->workTime = $data['WorkTime'];
					$this->deliveryTime = $data['DeliveryTime'];
					$this->pickupTime = $data['PickupTime'];
					$this->area = $data['Area'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $description = null, $address = null, $latitude = null, $longitude = null, $phone = null, $workTime = null, $deliveryTime = null, $pickupTime = null, $area = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->description = $description;
			$instance->address = $address;
			$instance->latitude = $latitude;
			$instance->longitude = $longitude;
			$instance->phone = $phone;
			$instance->workTime = $workTime;
			$instance->deliveryTime = $deliveryTime;
			$instance->pickupTime = $pickupTime;
			$instance->area = $area;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>