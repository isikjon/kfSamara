<?php

	require_once __ENTITIES		. 'map-coordinates.php';

	class Maps {

		public function distance(distanceInfo $distance) {
			$start = $distance->origin;
			$end = $distance->destination;
			$url = "https://maps.googleapis.com/maps/api/distancematrix/json?origins=$start->latitude,$start->longitude&destinations=$end->latitude,$end->longitude&language=ru&key=" . __MAP_KEY;

			$data = file_get_contents($url);
			$data = json_decode($data);

			$routeInfo = new routeInfo();
			if ($data->rows[0]->elements[0]->status != "ZERO_RESULTS") {
				$routeInfo->origin = new coordinateInfo();
				$routeInfo->origin->address = $data->origin_addresses[0];
				$routeInfo->destination = new coordinateInfo();
				$routeInfo->destination->address = $data->destination_addresses[0];
				$routeInfo->distance = (int)$data->rows[0]->elements[0]->distance->value;
				$routeInfo->duration = (int)$data->rows[0]->elements[0]->duration->value;
			}
			return array($routeInfo);
		}

		public function address(coordinateInfo $coordinates) {
			$url = "https://maps.googleapis.com/maps/api/geocode/json?latlng=$coordinates->latitude,$coordinates->longitude&key=" . __MAP_KEY;
			$data = file_get_contents($url);
			$data = json_decode($data);

			$coordinates->address = $data->results[0]->formatted_address;

			return array($coordinates);
		}

	}

?>