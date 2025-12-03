<?php

	class courierridInfo {

		public $id, $userId, $orderId, $duration, $durationTraffic, $distance, $forecastTime, $forecastDelay, $forecastDate, $data, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->duration = isset($data['duration']) ? (double)$data['duration'] : 0;
					$this->durationTraffic = isset($data['durationTraffic']) ? (double)$data['durationTraffic'] : 0;
					$this->distance = isset($data['distance']) ? (double)$data['distance'] : 0;
					$this->forecastTime = isset($data['forecastTime']) ? (int)$data['forecastTime'] : 0;
					$this->forecastDelay = isset($data['forecastDelay']) ? (int)$data['forecastDelay'] : 0;
					$this->forecastDate = isset($data['forecastDate']) ? (int)$data['forecastDate'] : 0;
					$this->data = isset($data['data']) ? $data['data'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->userId = (int)$data['UserId'];
					$this->orderId = (int)$data['OrderId'];
					$this->duration = (double)$data['Duration'];
					$this->durationTraffic = (double)$data['DurationTraffic'];
					$this->distance = (double)$data['Distance'];
					$this->forecastTime = (int)$data['ForecastTime'];
					$this->forecastDelay = (int)$data['ForecastDelay'];
					$this->forecastDate = (int)$data['ForecastDate'];
					$this->data = $data['Data'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $userId = null, $orderId = null, $duration = null, $durationTraffic = null, $distance = null, $forecastTime = null, $forecastDelay = null, $forecastDate = null, $data = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->userId = $userId;
			$instance->orderId = $orderId;
			$instance->duration = $duration;
			$instance->durationTraffic = $durationTraffic;
			$instance->distance = $distance;
			$instance->forecastTime = $forecastTime;
			$instance->forecastDelay = $forecastDelay;
			$instance->forecastDate = $forecastDate;
			$instance->data = $data;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>