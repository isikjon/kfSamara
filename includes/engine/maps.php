<?php

	require_once __DAL		. 'maps.php';

	class MapsController {

		private $obj;

		public function __construct($db, $controllerName) {
			$this->obj = new Maps();
		}

		public function distance($data) {
			$res = $this->obj->distance(new distanceInfo($data));
			Logs::add(null);
			return $res;
		}

		public function address($data) {
			$res = $this->obj->address(new coordinateInfo($data));
			Logs::add(null);
			return $res;
		}

	}

?>