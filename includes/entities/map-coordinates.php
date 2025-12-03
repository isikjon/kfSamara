<?php

	class coordinateInfo {

		public $latitude, $longitude, $address;

		function __construct($data = null) {
			if (!is_null($data)) {
				$this->latitude = isset($data['latitude']) ? (float)$data['latitude'] : 0;
				$this->longitude = isset($data['longitude']) ? (float)$data['longitude'] : 0;
				$this->address = isset($data['address']) ? $data['address'] : null;
			}
			return $this;
		}

	}

	class distanceInfo {

		public $origin, $destination;

		function __construct($data = null) {
			if (!is_null($data)) {
				$this->origin = new coordinateInfo();
				$this->origin->latitude = isset($data['startLat']) ? (float)$data['startLat'] : 0;
				$this->origin->longitude = isset($data['startLng']) ? (float)$data['startLng'] : 0;
				$this->origin->address = isset($data['startAddress']) ? $data['startAddress'] : null;
				$this->destination = new coordinateInfo();
				$this->destination->latitude = isset($data['endLat']) ? (float)$data['endLat'] : 0;
				$this->destination->longitude = isset($data['endLng']) ? (float)$data['endLng'] : 0;
				$this->destination->address = isset($data['endAddress']) ? $data['endAddress'] : null;
			}
			return $this;
		}

	}

	class routeInfo {

		public $distance, $duration, $destination, $origin;

		function __construct($data = null) {
			if (!is_null($data)) {
				$this->distance = isset($data['distance']) ? (int)$data['distance'] : 0;
				$this->duration = isset($data['duration']) ? (int)$data['duration'] : 0;
				$this->destination = new coordinateInfo();
				$destination->address = isset($data['destination_addresses']) ? $data['destination_addresses'] : null;
				$this->origin = new coordinateInfo();
				$origin->address = isset($data['origin_addresses']) ? $data['origin_addresses'] : null;
			}
			return $this;
		}

	}

?>