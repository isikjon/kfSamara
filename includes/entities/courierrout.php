<?php

	class courierroutInfo {

		public $id, $userId, $orderId, $latitude, $longitude, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->latitude = isset($data['latitude']) ? (double)$data['latitude'] : 0;
					$this->longitude = isset($data['longitude']) ? (double)$data['longitude'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->userId = (int)$data['UserId'];
					$this->orderId = (int)$data['OrderId'];
					$this->latitude = (double)$data['Latitude'];
					$this->longitude = (double)$data['Longitude'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $userId = null, $orderId = null, $latitude = null, $longitude = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->userId = $userId;
			$instance->orderId = $orderId;
			$instance->latitude = $latitude;
			$instance->longitude = $longitude;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>